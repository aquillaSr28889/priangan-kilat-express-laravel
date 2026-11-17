<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Kurir;
use App\Models\SetoranCOD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenugasanController extends Controller
{
    /**
     * Menampilkan halaman penugasan dan pencatatan COD.
     */
    public function index()
    {
        // Paket yang belum ditugaskan kepada kurir.
        $pakets = Paket::whereNull('kurir_id')
            ->whereIn('status', [
                'Diterima',
                'Menunggu Penugasan',
                'Transit'
            ])
            ->latest()
            ->get();

        // Kurir aktif beserta jumlah paket yang sedang dikirim.
        $kurirs = Kurir::where('aktif', true)
            ->withCount([
                'pakets as jumlah_paket_aktif' => function ($query) {
                    $query->where('status', 'Dikirim');
                }
            ])
            ->orderBy('nama_kurir')
            ->get();

        // Paket COD terkirim yang belum dicatat setorannya.
        $setoranCODs = Paket::with(['kurir', 'setoranCOD'])
            ->where('jenis_pembayaran', 'COD')
            ->where('status', 'Terkirim')
            ->whereDoesntHave('setoranCOD')
            ->latest()
            ->get();

        return view('admin.penugasan.index', compact(
            'pakets',
            'kurirs',
            'setoranCODs'
        ));
    }

    /**
     * Memproses penugasan paket kepada kurir.
     *
     * Setiap paket dapat ditugaskan kepada kurir yang berbeda.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'paket_ids' => [
                'required',
                'array',
                'min:1'
            ],
            'paket_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:pakets,id'
            ],
            'penugasan' => [
                'required',
                'array'
            ],
            'penugasan.*' => [
                'required',
                'integer',
                'exists:kurirs,id'
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $paketIds = array_map(
                'intval',
                $validated['paket_ids']
            );

            // Memastikan setiap paket yang dipilih memiliki kurir.
            $penugasan = [];

            foreach ($paketIds as $paketId) {

                $kurirId = $validated['penugasan'][$paketId] ?? null;

                if (!$kurirId) {
                    throw ValidationException::withMessages([
                        'penugasan' => 'Pilih kurir untuk setiap paket yang dipilih.'
                    ]);
                }

                $penugasan[$paketId] = (int) $kurirId;
            }

            // Mengunci data paket selama proses penugasan.
            $pakets = Paket::whereIn('id', $paketIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($pakets->count() !== count($paketIds)) {
                throw ValidationException::withMessages([
                    'paket_ids' => 'Ada paket yang tidak ditemukan.'
                ]);
            }

            // Memeriksa status dan penugasan paket.
            foreach ($pakets as $paket) {

                if (
                    $paket->kurir_id !== null ||
                    !in_array($paket->status, [
                        'Diterima',
                        'Menunggu Penugasan',
                        'Transit'
                    ], true)
                ) {
                    throw ValidationException::withMessages([
                        'paket_ids' => 'Ada paket yang sudah ditugaskan atau statusnya tidak memenuhi syarat.'
                    ]);
                }
            }

            // Mengambil dan mengunci seluruh kurir yang dipilih.
            $kurirIds = array_unique(array_values($penugasan));

            $kurirs = Kurir::whereIn('id', $kurirIds)
                ->where('aktif', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($kurirs->count() !== count($kurirIds)) {
                throw ValidationException::withMessages([
                    'penugasan' => 'Ada kurir yang tidak ditemukan atau sudah nonaktif.'
                ]);
            }

            // Mengelompokkan paket berdasarkan kurir.
            $kelompokPenugasan = [];

            foreach ($penugasan as $paketId => $kurirId) {
                $kelompokPenugasan[$kurirId][] = $paketId;
            }

            // Memeriksa kapasitas maksimal setiap kurir.
            foreach ($kelompokPenugasan as $kurirId => $daftarPaket) {

                $jumlahAktif = Paket::where('kurir_id', $kurirId)
                    ->where('status', 'Dikirim')
                    ->count();

                $jumlahSetelahPenugasan = $jumlahAktif
                    + count($daftarPaket);

                if ($jumlahSetelahPenugasan > 20) {

                    $namaKurir = $kurirs[$kurirId]->nama_kurir;

                    throw ValidationException::withMessages([
                        'penugasan' => "Kapasitas kurir {$namaKurir} maksimal 20 paket aktif."
                    ]);
                }
            }

            // Menyimpan penugasan dan mengubah status paket.
            foreach ($penugasan as $paketId => $kurirId) {

                $pakets[$paketId]->update([
                    'kurir_id' => $kurirId,
                    'status' => 'Dikirim',
                ]);
            }
        });

        return redirect()
            ->route('admin.penugasan.index')
            ->with('success', 'Paket berhasil ditugaskan kepada kurir.');
    }

    /**
     * Memproses pencatatan setoran COD.
     */
    public function storeCOD(Request $request)
    {
        $validated = $request->validate([
            'paket_id' => [
                'required',
                'exists:pakets,id'
            ],
            'catatan' => [
                'nullable',
                'string',
                'max:500'
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $paket = Paket::whereKey($validated['paket_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan paket memenuhi syarat setoran COD.
            if (
                $paket->jenis_pembayaran !== 'COD' ||
                $paket->status !== 'Terkirim' ||
                !$paket->kurir_id
            ) {
                throw ValidationException::withMessages([
                    'paket_id' => 'Setoran hanya dapat dicatat untuk paket COD yang sudah terkirim.'
                ]);
            }

            // Mencegah pencatatan setoran ganda.
            if (SetoranCOD::where('paket_id', $paket->id)->exists()) {
                throw ValidationException::withMessages([
                    'paket_id' => 'Setoran COD untuk paket ini sudah pernah dicatat.'
                ]);
            }

            // Menyimpan data setoran.
            SetoranCOD::create([
                'paket_id' => $paket->id,
                'kurir_id' => $paket->kurir_id,
                'dicatat_oleh' => auth()->id(),
                'nominal_setor' => $paket->nominal_cod,
                'tanggal_setor' => now(),
                'catatan' => $validated['catatan'] ?? null,
            ]);
        });

        return redirect()
            ->route('admin.penugasan.index')
            ->with('success', 'Setoran COD berhasil dicatat.');
    }
}
