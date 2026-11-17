<?php

namespace App\Http\Controllers;

use App\Models\Paket;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Memastikan hanya Admin yang dapat mengakses dashboard.
     */
    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() &&
            Auth::user()->role?->nama_role === 'Admin',
            403,
            'Akses hanya untuk Admin.'
        );
    }

    /**
     * Menampilkan dashboard operasional Admin.
     */
    public function dashboard()
    {
        $this->pastikanAdmin();

        // Jumlah paket yang masuk hari ini.
        $paketMasukHariIni = Paket::whereDate(
            'created_at',
            today()
        )->count();

        // Paket yang belum memiliki kurir dan masih menunggu penugasan.
        $menungguPenugasan = Paket::whereNull('kurir_id')
            ->whereIn('status', [
                'Diterima',
                'Menunggu Penugasan',
                'Transit',
            ])
            ->count();

        // Paket yang sedang dibawa kurir.
        $sedangDibawaKurir = Paket::where(
            'status',
            'Dikirim'
        )->count();

        // Paket yang memerlukan verifikasi berat.
        $perluVerifikasi = Paket::where(
            'perlu_verifikasi',
            true
        )->count();

        // Lima aktivitas paket terbaru.
        $paketTerbaru = Paket::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'paketMasukHariIni',
            'menungguPenugasan',
            'sedangDibawaKurir',
            'perluVerifikasi',
            'paketTerbaru'
        ));
    }
}
