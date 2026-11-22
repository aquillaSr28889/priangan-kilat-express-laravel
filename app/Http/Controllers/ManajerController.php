<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use App\Models\Tarif;
use App\Models\Kurir;
use App\Models\SetoranCOD;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ManajerController extends Controller
{
    /**
     * Memastikan hanya Manajer yang dapat mengakses halaman.
     */
    private function pastikanManajer(): void
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role?->nama_role === 'Manajer',
            403,
            'Akses hanya untuk Manajer.'
        );
    }

    /**
     * Memperbarui seluruh tarif pengiriman.
     */
    public function updateSemuaTarif(Request $request)
    {
        $this->pastikanManajer();

        $validated = $request->validate([
            'tarif' => ['required', 'array'],
            'tarif.*' => ['required', 'numeric', 'min:1'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['tarif'] as $id => $harga) {
                Tarif::where('id', $id)->update([
                    'tarif_per_kg' => $harga
                ]);
            }
        });

        return back()->with(
            'success',
            'Semua tarif berhasil diperbarui.'
        );
    }

    /**
     * Dashboard Manajer.
     */
    public function dashboard()
    {
        $this->pastikanManajer();

        // Total seluruh paket.
        $totalPaket = Paket::count();

        // Paket yang sedang dalam proses pengiriman.
        $paketDikirim = Paket::whereIn('status', [
            'Transit',
            'Dikirim'
        ])->count();

        // Total nilai transaksi paket.
        $totalPendapatan = Paket::sum('total_bayar');

        // COD yang sudah ditugaskan kepada kurir,
        // sudah terkirim, tetapi belum disetorkan.
        $codBelumDisetor = Paket::where('jenis_pembayaran', 'COD')
            ->where('status', 'Terkirim')
            ->whereNotNull('kurir_id')
            ->whereDoesntHave('setoranCOD')
            ->sum('nominal_cod');

        // Rekap seluruh status pengiriman.
        $statusPengiriman = [
            'Diterima' => Paket::where('status', 'Diterima')->count(),
            'Transit' => Paket::where('status', 'Transit')->count(),
            'Dikirim' => Paket::where('status', 'Dikirim')->count(),
            'Terkirim' => Paket::where('status', 'Terkirim')->count(),
            'Gagal Kirim' => Paket::where('status', 'Gagal Kirim')->count(),
            'Retur' => Paket::where('status', 'Retur')->count(),
        ];

        return view('manajer.dashboard', compact(
            'totalPaket',
            'paketDikirim',
            'totalPendapatan',
            'codBelumDisetor',
            'statusPengiriman'
        ));
    }

    /**
     * Menampilkan pengaturan tarif.
     */
    public function tarif()
    {
        $this->pastikanManajer();

        $tarifs = Tarif::orderBy('zona')->get();

        return view('manajer.tarif.index', compact('tarifs'));
    }

    /**
     * Memperbarui tarif pengiriman.
     */
    public function updateTarif(Request $request, Tarif $tarif)
    {
        $this->pastikanManajer();

        $validated = $request->validate([
            'nama_zona' => ['required', 'string', 'max:255'],
            'tarif_per_kg' => ['required', 'numeric', 'min:1'],
            'aktif' => ['required', 'boolean'],
        ]);

        $tarif->update($validated);

        return back()->with(
            'success',
            'Tarif berhasil diperbarui.'
        );
    }

    /**
     * Menampilkan laporan pengiriman dan pendapatan.
     */
    public function laporan(Request $request)
    {
        $this->pastikanManajer();

        $request->validate([
            'mulai' => ['nullable', 'date'],
            'sampai' => [
                'nullable',
                'date',
                'after_or_equal:mulai'
            ],
        ]);

        $mulai = $request->input('mulai');
        $sampai = $request->input('sampai');

        /*
         * DATA PAKET
         * Filter berdasarkan tanggal paket masuk.
         */
        $query = Paket::query();

        if ($mulai) {
            $query->whereDate('created_at', '>=', $mulai);
        }

        if ($sampai) {
            $query->whereDate('created_at', '<=', $sampai);
        }

        $paket = (clone $query)
            ->latest()
            ->get();

        $totalPaket = $paket->count();

        $totalOngkir = $paket->sum('ongkir');

        /*
         * PENDAPATAN COD
         * Mengambil biaya layanan COD yang tersimpan
         * ketika paket dibuat.
         */
        $pendapatanCOD = $paket
            ->where('jenis_pembayaran', 'COD')
            ->sum('biaya_cod');

        // Pendapatan pengiriman = ongkir + biaya layanan COD.
        $totalPendapatan = $totalOngkir + $pendapatanCOD;

        /*
         * REKAP PENDAPATAN PER ZONA
         */
        $rekapZona = (clone $query)
            ->select(
                'zona',
                DB::raw('COUNT(*) as jumlah_paket'),
                DB::raw('SUM(ongkir) as total_ongkir'),
                DB::raw('SUM(total_bayar) as total_pendapatan')
            )
            ->groupBy('zona')
            ->orderBy('zona')
            ->get();

        /*
         * COD BELUM DISETOR
         * Kriterianya disamakan dengan Dashboard:
         * 1. Pembayaran COD.
         * 2. Status Terkirim.
         * 3. Sudah memiliki kurir.
         * 4. Belum memiliki catatan setoran.
         */
        $queryBelumSetor = Paket::where('jenis_pembayaran', 'COD')
            ->where('status', 'Terkirim')
            ->whereNotNull('kurir_id')
            ->whereDoesntHave('setoranCOD');

        if ($mulai) {
            $queryBelumSetor->whereDate('created_at', '>=', $mulai);
        }

        if ($sampai) {
            $queryBelumSetor->whereDate('created_at', '<=', $sampai);
        }

        $codBelumDisetor = (clone $queryBelumSetor)
            ->sum('nominal_cod');

        /*
         * REKAP NOMINAL COD BELUM DISETOR PER KURIR
         */
        $belumDisetorPerKurir = (clone $queryBelumSetor)
            ->select(
                'kurir_id',
                DB::raw('SUM(nominal_cod) as total_belum_disetor')
            )
            ->groupBy('kurir_id')
            ->pluck('total_belum_disetor', 'kurir_id');

        /*
         * RIWAYAT SETORAN COD
         * Filter berdasarkan tanggal setor.
         */
        $queryCOD = SetoranCOD::with([
            'paket',
            'kurir'
        ]);

        if ($mulai) {
            $queryCOD->whereDate('tanggal_setor', '>=', $mulai);
        }

        if ($sampai) {
            $queryCOD->whereDate('tanggal_setor', '<=', $sampai);
        }

        $setoranCOD = $queryCOD
            ->latest('tanggal_setor')
            ->get();

        /*
         * REKAP NOMINAL COD SUDAH DISETOR PER KURIR
         */
        $sudahDisetorPerKurir = $setoranCOD
            ->groupBy('kurir_id')
            ->map(function ($items) {
                return $items->sum('nominal_setor');
            });

        /*
         * GABUNGKAN KURIR YANG MEMILIKI
         * COD BELUM DISETOR ATAU SUDAH DISETOR.
         */
        $idKurir = $belumDisetorPerKurir->keys()
            ->merge($sudahDisetorPerKurir->keys())
            ->unique()
            ->filter()
            ->values();

        $daftarKurir = Kurir::whereIn('id', $idKurir)->get();

        $rekapCODKurir = $daftarKurir->map(function ($kurir) use (
            $belumDisetorPerKurir,
            $sudahDisetorPerKurir
        ) {
            return (object) [
                'kurir_id' => $kurir->id,
                'nama_kurir' => $kurir->nama_kurir,
                'belum_disetor' => $belumDisetorPerKurir->get($kurir->id, 0),
                'sudah_disetor' => $sudahDisetorPerKurir->get($kurir->id, 0),
            ];
        });

        return view('manajer.laporan.index', compact(
            'paket',
            'rekapZona',
            'totalPaket',
            'totalOngkir',
            'pendapatanCOD',
            'codBelumDisetor',
            'totalPendapatan',
            'setoranCOD',
            'rekapCODKurir',
            'mulai',
            'sampai'
        ));
    }
}
