<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PaketController;

// Halaman cek resi publik
Route::get('/', function () {
    return view('public.tracking');
})->name('tracking.index');

// Proses pencarian resi
Route::get('/lacak', function () {
    return view('public.tracking');
})->name('tracking.search');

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

// Dashboard Admin
Route::get('/admin/dashboard', function () {
    abort_unless(
        auth()->user()->role?->nama_role === 'Admin',
        403
    );

    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

// Input Paket Admin
Route::get('/admin/paket/create', [PaketController::class, 'create'])
    ->middleware('auth')
    ->name('admin.paket.create');

// Proses penyimpanan paket Admin
Route::post('/admin/paket', [PaketController::class, 'store'])
    ->middleware('auth')
    ->name('admin.paket.store');

// Dashboard Manajer
Route::get('/manajer/dashboard', function () {
    abort_unless(
        auth()->user()->role?->nama_role === 'Manajer',
        403
    );

    return 'Dashboard Manajer PKE';
})->middleware('auth')->name('manajer.dashboard');
