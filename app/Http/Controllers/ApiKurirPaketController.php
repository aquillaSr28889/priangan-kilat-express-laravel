<?php

namespace App\Http\Controllers;

use App\Models\Kurir;
use App\Models\Paket;
use App\Models\RiwayatPaket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ApiKurirPaketController extends Controller
{
    /**
     * Memastikan akun yang mengakses adalah kurir aktif.
     */
    private function ambilKurir(Request $request): Kurir
    {
        $kurir = $request->user();

        abort_unless(
            $kurir instanceof Kurir && $kurir->aktif,
            403,
            'Akses hanya untuk akun kurir aktif.'
        );

        return $kurir;
    }

    /**
     * Format data paket untuk aplikasi Android.
     */
    private function formatPaket(Paket $paket): array
    {
        return [
            'id' => $paket->id,
            'resi' => $paket->nomor_resi,

            'nama_pengirim' => $paket->nama_pengirim,
            'telepon_pengirim' => $paket->telepon_pengirim,

            'penerima' => $paket->nama_penerima,
            'telepon_penerima' => $paket->telepon_penerima,

            'kota' => $paket->kota_tujuan,
            'zona' => $paket->zona,
            'alamat' => $paket->alamat_tujuan,

            'berat' => $paket->berat,
            'jenis_layanan' => $paket->jenis_layanan,

            'jenis_pembayaran' => $paket->jenis_pembayaran,
            'nominal_cod' => $paket->nominal_cod,

            'ongkir' => $paket->ongkir,
            'biaya_cod' => $paket->biaya_cod,
            'total_bayar' => $paket->total_bayar,

            'status' => $paket->status,
            'percobaan_pengiriman' => $paket->percobaan_pengiriman,
            'catatan_gagal' => $paket->catatan_gagal,
            'catatan' => $paket->catatan,

            'waktu_dibuat' => $paket->created_at,
            'waktu_update' => $paket->updated_at,
        ];
    }

    /**
     * Menampilkan paket aktif yang ditugaskan kepada kurir login.
     * Hanya paket berstatus Dikirim.
     */
    public function index(Request $request)
    {
        $kurir = $this->ambilKurir($request);

        $pakets = Paket::where('kurir_id', $kurir->id)
            ->where('status', 'Dikirim')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Data paket pengantaran berhasil diambil.',
            'data' => collect($pakets->items())
                ->map(fn ($paket) => $this->formatPaket($paket))
                ->values(),

            'pagination' => [
                'current_page' => $pakets->currentPage(),
                'last_page' => $pakets->lastPage(),
                'per_page' => $pakets->perPage(),
                'total' => $pakets->total(),
            ],
        ]);
    }

    /**
     * Menampilkan detail paket milik kurir yang login.
     * Termasuk paket Terkirim dan Gagal Kirim.
     */
    public function show(Request $request, int $id)
    {
        $kurir = $this->ambilKurir($request);

        $paket = Paket::with('riwayat')
            ->where('kurir_id', $kurir->id)
            ->where('id', $id)
            ->first();

        if (!$paket) {
            return response()->json([
                'success' => false,
                'message' => 'Paket tidak ditemukan atau bukan milik kurir ini.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail paket berhasil diambil.',
            'data' => array_merge(
                $this->formatPaket($paket),
                [
                    'riwayat' => $paket->riwayat
                        ->map(function ($item) {
                            return [
                                'status' => $item->status,
                                'lokasi' => $item->lokasi,
                                'catatan' => $item->catatan,
                                'waktu' => $item->created_at,
                            ];
                        })
                        ->values(),
                ]
            ),
        ]);
    }

    /**
     * Memperbarui status pengantaran.
     *
     * Kurir hanya boleh:
     * Dikirim -> Terkirim
     * Dikirim -> Gagal Kirim
     *
     * Pengiriman ulang dan Retur dilakukan oleh Admin.
     */
    public function updateStatus(Request $request, int $id)
    {
        $kurir = $this->ambilKurir($request);

        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'Terkirim',
                    'Gagal Kirim',
                ]),
            ],
            'catatan' => [
                'required_if:status,Gagal Kirim',
                'nullable',
                'string',
                'max:1000',
            ],
        ], [
            'status.required' => 'Status paket wajib diisi.',
            'status.in' => 'Kurir hanya dapat memilih Terkirim atau Gagal Kirim.',
            'catatan.required_if' => 'Catatan gagal kirim wajib diisi.',
            'catatan.max' => 'Catatan maksimal 1000 karakter.',
        ]);

        $hasil = DB::transaction(function () use (
            $kurir,
            $id,
            $validated
        ) {
            $paket = Paket::where('kurir_id', $kurir->id)
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (!$paket) {
                return [
                    'error' => true,
                    'status_code' => 404,
                    'message' => 'Paket tidak ditemukan atau bukan milik kurir ini.',
                ];
            }

            // Kurir hanya dapat memperbarui paket yang sedang dikirim.
            if ($paket->status !== 'Dikirim') {
                return [
                    'error' => true,
                    'status_code' => 422,
                    'message' => 'Paket tidak sedang dalam proses pengantaran.',
                ];
            }

            // Maksimal dua kali gagal kirim.
            if ((int) $paket->percobaan_pengiriman >= 2) {
                return [
                    'error' => true,
                    'status_code' => 422,
                    'message' => 'Batas dua kali gagal kirim telah tercapai. Hubungi Admin untuk proses Retur.',
                ];
            }

            $statusBaru = $validated['status'];
            $catatan = trim($validated['catatan'] ?? '');

            $dataUpdate = [
                'status' => $statusBaru,
            ];

            if ($statusBaru === 'Gagal Kirim') {
                $dataUpdate['percobaan_pengiriman'] =
                    (int) $paket->percobaan_pengiriman + 1;

                $dataUpdate['catatan_gagal'] = $catatan;
            }

            $paket->update($dataUpdate);

            // Riwayat aktivitas dari aplikasi kurir.
            RiwayatPaket::create([
                'paket_id' => $paket->id,
                'status' => $statusBaru,
                'lokasi' => $paket->kota_tujuan
                    ? $paket->kota_tujuan . ', Indonesia'
                    : 'Lokasi pengantaran belum dicatat',
                'catatan' => $statusBaru === 'Gagal Kirim'
                    ? $catatan
                    : ($catatan !== ''
                        ? $catatan
                        : 'Paket berhasil diantarkan.'),
                'user_id' => null,
            ]);

            return [
                'error' => false,
                'paket' => $paket->fresh(),
            ];
        });

        if ($hasil['error']) {
            return response()->json([
                'success' => false,
                'message' => $hasil['message'],
            ], $hasil['status_code']);
        }

        return response()->json([
            'success' => true,
            'message' => 'Status paket berhasil diperbarui.',
            'data' => $this->formatPaket($hasil['paket']),
        ]);
    }

    /**
     * Menampilkan riwayat paket milik kurir yang login.
     */
    public function riwayat(Request $request)
    {
        $kurir = $this->ambilKurir($request);

        $riwayat = RiwayatPaket::whereHas(
            'paket',
            function ($query) use ($kurir) {
                $query->where('kurir_id', $kurir->id);
            }
        )
            ->with('paket:id,nomor_resi,nama_penerima,kota_tujuan')
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Riwayat pengantaran berhasil diambil.',
            'data' => $riwayat->getCollection()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,

                        // ID paket, bukan ID riwayat.
                        'paket_id' => $item->paket?->id,

                        'resi' => $item->paket?->nomor_resi,
                        'penerima' => $item->paket?->nama_penerima,
                        'kota' => $item->paket?->kota_tujuan,
                        'status' => $item->status,
                        'lokasi' => $item->lokasi,
                        'catatan' => $item->catatan,
                        'waktu' => $item->created_at,
                    ];
                })
                ->values(),

            'pagination' => [
                'current_page' => $riwayat->currentPage(),
                'last_page' => $riwayat->lastPage(),
                'per_page' => $riwayat->perPage(),
                'total' => $riwayat->total(),
            ],
        ]);
    }

    /**
     * Menampilkan paket COD yang sudah terkirim
     * dan jumlah COD yang belum disetorkan.
     */
    public function cod(Request $request)
    {
        $kurir = $this->ambilKurir($request);

        $query = Paket::with('setoranCOD')
            ->where('kurir_id', $kurir->id)
            ->where('jenis_pembayaran', 'COD')
            ->where('status', 'Terkirim');

        $totalBelumDisetor = (clone $query)
            ->whereDoesntHave('setoranCOD')
            ->sum('nominal_cod');

        $pakets = $query
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'message' => 'Data COD berhasil diambil.',

            'total_cod_belum_disetor' => (float) $totalBelumDisetor,

            'data' => collect($pakets->items())
                ->map(function ($paket) {
                    return array_merge(
                        $this->formatPaket($paket),
                        [
                            'sudah_disetor' => $paket->setoranCOD !== null,
                            'nominal_setor' => $paket->setoranCOD?->nominal_setor,
                            'tanggal_setor' => $paket->setoranCOD?->tanggal_setor,
                        ]
                    );
                })
                ->values(),

            'pagination' => [
                'current_page' => $pakets->currentPage(),
                'last_page' => $pakets->lastPage(),
                'per_page' => $pakets->perPage(),
                'total' => $pakets->total(),
            ],
        ]);
    }
}
