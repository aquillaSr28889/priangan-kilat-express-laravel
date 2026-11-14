
<?php

use Illuminate\Support\Facades\Route;

// halaman cek resi publik
Route::get('/', function () {
    return view('public.tracking');
})->name('tracking.index');

Route::get('/lacak', function () {
    return view('public.tracking');
})->name('tracking.search');
