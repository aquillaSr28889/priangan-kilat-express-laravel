<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Kurir;
use App\Models\SetoranCOD;
use App\Services\RiwayatPaketService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class PenugasanController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses fitur ini.
     */
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role?->nama_role === 'Admin',
            403,
            'Akses ditolak. Halaman ini hanya untuk Admin.'
        );
    }

    /**
     * Menampilkan halaman penugasan dan setoran COD.
     */
    public function index()
    {
        $this->pastikanAdmin();

        // Penugasan awal: hanya paket Transit yang belum memiliki kurir.
        $pakets = Paket::whereNull('kurir_id')
            ->where('status', 'Transit')
            ->latest()
            ->get();

        // Menampilkan semua paket Gagal Kirim,
        // termasuk paket yang sudah gagal dua kali untuk diproses Retur.
        $paketGagalKirim = Paket::with('kurir')
            ->where('status', 'Gagal Kirim')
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
            'paketGagalKirim',
            'kurirs',
            'setoranCODs'
        ));
    }

    /**
     * Penugasan awal dan penugasan ulang paket.
     */
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'paket_ids' => ['required', 'array', 'min:1'],
            'paket_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:pakets,id'
            ],
            'penugasan' => ['required', 'array'],
            'penugasan.*' => [
                'required',
                'integer',
                'exists:kurirs,id'
            ],
        ]);

        DB::transaction(function () use ($validated) {

            $paketIds = array_map('intval', $validated['paket_ids']);

            $penugasan = [];

            foreach ($paketIds as $paketId) {
                $kurirId = $validated['penugasan'][$paketId] ?? null;

                if (!$kurirId) {
                    throw ValidationException::withMessages([
                        'penugasan' => 'Pilih kurir untuk setiap paket.'
                    ]);
                }

                $penugasan[$paketId] = (int) $kurirId;
            }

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

            // Memastikan paket memenuhi syarat penugasan.
            foreach ($pakets as $paket) {

                // Penugasan awal hanya untuk paket Transit
                // yang belum memiliki kurir.
                $penugasanAwal =
                    $paket->status === 'Transit' &&
                    $paket->kurir_id === null;

                // Penugasan ulang hanya untuk paket Gagal Kirim
                // dengan jumlah percobaan kurang dari dua.
                $penugasanUlang =
                    $paket->status === 'Gagal Kirim' &&
                    (int) $paket->percobaan_pengiriman < 2;

                if (!$penugasanAwal && !$penugasanUlang) {
                    throw ValidationException::withMessages([
                        'paket_ids' =>
                            "Paket {$paket->nomor_resi} tidak memenuhi syarat penugasan."
                    ]);
                }
            }

            $kurirIds = array_unique(array_values($penugasan));

            // Hanya kurir aktif yang dapat menerima penugasan.
            $kurirs = Kurir::whereIn('id', $kurirIds)
                ->where('aktif', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($kurirs->count() !== count($kurirIds)) {
                throw ValidationException::withMessages([
                    'penugasan' =>
                        'Ada kurir yang tidak ditemukan atau sudah nonaktif.'
                ]);
            }

            // Mengelompokkan paket berdasarkan kurir.
            $kelompokPenugasan = [];

            foreach ($penugasan as $paketId => $kurirId) {
                $kelompokPenugasan[$kurirId][] = $paketId;
            }

            // Memeriksa kapasitas maksimal 20 paket aktif.
            foreach ($kelompokPenugasan as $kurirId => $daftarPaket) {

                $jumlahAktif = Paket::where('kurir_id', $kurirId)
                    ->where('status', 'Dikirim')
                    ->count();

                $jumlahSetelahPenugasan =
                    $jumlahAktif + count($daftarPaket);

                if ($jumlahSetelahPenugasan > 20) {
                    $namaKurir = $kurirs[$kurirId]->nama_kurir;

                    throw ValidationException::withMessages([
                        'penugasan' =>
                            "Kapasitas kurir {$namaKurir} maksimal 20 paket aktif."
                    ]);
                }
            }

            // Menyimpan penugasan dan riwayat perubahan status.
            $riwayatService = app(RiwayatPaketService::class);

            foreach ($penugasan as $paketId => $kurirId) {

                $paket = $pakets[$paketId];

                $penugasanUlang = $paket->status === 'Gagal Kirim';

                $paket->update([
                    'kurir_id' => $kurirId,
                    'status' => 'Dikirim',
                ]);

                $namaKurir = $kurirs[$kurirId]->nama_kurir;

                $catatan = $penugasanUlang
                    ? "Paket ditugaskan ulang oleh Admin kepada kurir {$namaKurir} setelah gagal kirim. Percobaan sebelumnya tetap dihitung."
                    : "Paket ditugaskan oleh Admin kepada kurir {$namaKurir}.";

                $riwayatService->catatPerubahan(
                    $paket,
                    'Dikirim',
                    $catatan,
                    Auth::id()
                );
            }
        });

        return redirect()
            ->route('admin.penugasan.index')
            ->with('success', 'Paket berhasil ditugaskan kepada kurir.');
    }

    /**
     * Memproses paket menjadi Retur setelah gagal kirim kedua.
     */
    public function retur(Request $request, Paket $paket)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($paket, $validated) {

            $paket = Paket::whereKey($paket->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $paket->status !== 'Gagal Kirim' ||
                (int) $paket->percobaan_pengiriman < 2
            ) {
                throw ValidationException::withMessages([
                    'paket' =>
                        'Paket hanya dapat diproses Retur setelah mengalami gagal kirim sebanyak dua kali.'
                ]);
            }

            $paket->update([
                'status' => 'Retur',
            ]);

            $catatan = $validated['catatan']
                ?? 'Paket diproses Retur oleh Admin setelah dua kali gagal kirim.';

            app(RiwayatPaketService::class)->catatPerubahan(
                $paket,
                'Retur',
                $catatan,
                Auth::id()
            );
        });

        return redirect()
            ->route('admin.penugasan.index')
            ->with('success', 'Paket berhasil diproses menjadi Retur.');
    }

    /**
     * Memproses pencatatan setoran COD.
     */
    public function storeCOD(Request $request)
    {
        $this->pastikanAdmin();

        $validated = $request->validate([
            'paket_id' => ['required', 'exists:pakets,id'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {

            $paket = Paket::whereKey($validated['paket_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $paket->jenis_pembayaran !== 'COD' ||
                $paket->status !== 'Terkirim' ||
                !$paket->kurir_id
            ) {
                throw ValidationException::withMessages([
                    'paket_id' =>
                        'Setoran hanya dapat dicatat untuk paket COD yang sudah terkirim.'
                ]);
            }

            if (SetoranCOD::where('paket_id', $paket->id)->exists()) {
                throw ValidationException::withMessages([
                    'paket_id' =>
                        'Setoran COD untuk paket ini sudah pernah dicatat.'
                ]);
            }

            SetoranCOD::create([
                'paket_id' => $paket->id,
                'kurir_id' => $paket->kurir_id,
                'dicatat_oleh' => Auth::id(),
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
