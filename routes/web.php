<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KurirController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\ManajerController;
use App\Http\Controllers\TrackingController;

// ======================================================
// HALAMAN PUBLIK
// ======================================================

// Halaman utama tracking
Route::get('/', [TrackingController::class, 'index'])
    ->name('tracking.index');

// Proses pencarian resi
Route::get('/lacak', [TrackingController::class, 'index'])
    ->name('tracking.search');


// ======================================================
// AUTHENTICATION
// ======================================================

// Halaman login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Proses login
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ======================================================
// DASHBOARD ADMIN
// ======================================================

Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
    ->middleware('auth')
    ->name('admin.dashboard');


// ======================================================
// INPUT DAN DATA PAKET ADMIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Daftar paket
    Route::get('/admin/paket', [PaketController::class, 'index'])
        ->name('admin.paket.index');

    // Halaman input paket
    Route::get('/admin/paket/create', [PaketController::class, 'create'])
        ->name('admin.paket.create');

    // Proses penyimpanan paket
    Route::post('/admin/paket', [PaketController::class, 'store'])
        ->name('admin.paket.store');

    // Mengubah status paket dari Diterima menjadi Transit
    Route::patch(
        '/admin/paket/{paket}/transit',
        [PaketController::class, 'ubahStatusTransit']
    )->name('admin.paket.transit');

});


// ======================================================
// DATA PELANGGAN ADMIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Menampilkan daftar pelanggan
    Route::get('/admin/pelanggan', [PelangganController::class, 'index'])
        ->name('admin.pelanggan.index');

    // Halaman tambah pelanggan
    Route::get('/admin/pelanggan/create', [PelangganController::class, 'create'])
        ->name('admin.pelanggan.create');

    // Menyimpan pelanggan baru
    Route::post('/admin/pelanggan', [PelangganController::class, 'store'])
        ->name('admin.pelanggan.store');

    // Halaman edit pelanggan
    Route::get('/admin/pelanggan/{pelanggan}/edit', [PelangganController::class, 'edit'])
        ->name('admin.pelanggan.edit');

    // Memperbarui data pelanggan
    Route::put('/admin/pelanggan/{pelanggan}', [PelangganController::class, 'update'])
        ->name('admin.pelanggan.update');

    // Menghapus pelanggan
    Route::delete('/admin/pelanggan/{pelanggan}', [PelangganController::class, 'destroy'])
        ->name('admin.pelanggan.destroy');

});


// ======================================================
// DATA KURIR ADMIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Menampilkan daftar kurir
    Route::get('/admin/kurir', [KurirController::class, 'index'])
        ->name('admin.kurir.index');

    // Halaman tambah kurir
    Route::get('/admin/kurir/create', [KurirController::class, 'create'])
        ->name('admin.kurir.create');

    // Menyimpan data kurir
    Route::post('/admin/kurir', [KurirController::class, 'store'])
        ->name('admin.kurir.store');

    // Halaman edit kurir
    Route::get('/admin/kurir/{kurir}/edit', [KurirController::class, 'edit'])
        ->name('admin.kurir.edit');

    // Memperbarui data kurir
    Route::put('/admin/kurir/{kurir}', [KurirController::class, 'update'])
        ->name('admin.kurir.update');

    // Reset password kurir
    Route::post(
        '/admin/kurir/{kurir}/reset-password',
        [KurirController::class, 'resetPassword']
    )->name('admin.kurir.reset-password');

    // Menghapus data kurir
    Route::delete('/admin/kurir/{kurir}', [KurirController::class, 'destroy'])
        ->name('admin.kurir.destroy');

    // Mengaktifkan atau menonaktifkan kurir
    Route::patch('/admin/kurir/{kurir}/status', [KurirController::class, 'toggleStatus'])
        ->name('admin.kurir.status');

});


// ======================================================
// PENUGASAN KURIR ADMIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Menampilkan halaman penugasan
    Route::get('/admin/penugasan', [PenugasanController::class, 'index'])
        ->name('admin.penugasan.index');

    // Memproses penugasan dan penugasan ulang paket
    Route::post('/admin/penugasan', [PenugasanController::class, 'store'])
        ->name('admin.penugasan.store');

    // Mencatat setoran COD
    Route::post('/admin/setoran-cod', [PenugasanController::class, 'storeCOD'])
        ->name('admin.setoran-cod.store');

    // Mengubah paket menjadi Retur setelah dua kali gagal kirim
    Route::post(
        '/admin/penugasan/{paket}/retur',
        [PenugasanController::class, 'retur']
    )->name('admin.penugasan.retur');

});


// ======================================================
// IMPORT CSV ADMIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Halaman import CSV
    Route::get('/admin/import', [ImportController::class, 'index'])
        ->name('admin.import.index');

    // Import data kurir
    Route::post('/admin/import/kurir', [ImportController::class, 'importKurir'])
        ->name('admin.import.kurir');

    // Import data pelanggan
    Route::post('/admin/import/pelanggan', [ImportController::class, 'importPelanggan'])
        ->name('admin.import.pelanggan');

    // Import data paket historis
    Route::post('/admin/import/paket', [ImportController::class, 'importPaket'])
        ->name('admin.import.paket');

});


// ======================================================
// FITUR MANAJER
// ======================================================

Route::middleware('auth')
    ->prefix('manajer')
    ->name('manajer.')
    ->group(function () {

        // Dashboard Manajer
        Route::get('/dashboard', [ManajerController::class, 'dashboard'])
            ->name('dashboard');

        // Pengelolaan Tarif
        Route::get('/tarif', [ManajerController::class, 'tarif'])
            ->name('tarif.index');

        // Memperbarui seluruh tarif
        Route::put('/tarif', [ManajerController::class, 'updateSemuaTarif'])
            ->name('tarif.update-all');

        // Memperbarui tarif tertentu
        Route::put('/tarif/{tarif}', [ManajerController::class, 'updateTarif'])
            ->name('tarif.update');

        // Laporan Pengiriman dan COD
        Route::get('/laporan', [ManajerController::class, 'laporan'])
            ->name('laporan.index');
    });
