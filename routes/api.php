<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthKurirController;
use App\Http\Controllers\ApiKurirPaketController;

// Endpoint tes koneksi API
Route::get('/tes', function () {
    return response()->json([
        'success' => true,
        'message' => 'REST API Priangan Kilat Express berhasil terhubung!',
        'app' => 'PKE',
    ]);
});

// API Kurir
Route::prefix('kurir')->group(function () {

    // Login Kurir (tanpa token)
    Route::post('/login', [AuthKurirController::class, 'login']);

    // Endpoint yang membutuhkan token Sanctum
    Route::middleware('auth:sanctum')->group(function () {

        // =====================================
        // AUTENTIKASI KURIR
        // =====================================

        // Ganti Password
        Route::post(
            '/ganti-password',
            [AuthKurirController::class, 'gantiPassword']
        );

        // Logout
        Route::post(
            '/logout',
            [AuthKurirController::class, 'logout']
        );

        // =====================================
        // DATA PAKET KURIR
        // =====================================

        // Daftar paket milik kurir
        Route::get(
            '/paket',
            [ApiKurirPaketController::class, 'index']
        );

        // Detail paket
        Route::get(
            '/paket/{id}',
            [ApiKurirPaketController::class, 'show']
        );

        // Perbarui status paket
        Route::patch(
            '/paket/{id}/status',
            [ApiKurirPaketController::class, 'updateStatus']
        );

        // =====================================
        // RIWAYAT PENGANTARAN
        // =====================================

        Route::get(
            '/riwayat',
            [ApiKurirPaketController::class, 'riwayat']
        );

        // =====================================
        // DATA COD
        // =====================================

        Route::get(
            '/cod',
            [ApiKurirPaketController::class, 'cod']
        );

    });

});
