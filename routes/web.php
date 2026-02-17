<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\AbsensiController;
use Illuminate\Support\Facades\Route;

// 1. Halaman utama (Jika login ke beranda, jika tidak ke login)
Route::get('/', function () {
    return auth()->check() ? redirect()->route('beranda') : redirect()->route('login');
});

// 2. Route untuk Guest (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost']);
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost']);
});

// 3. Route BEBAS (Bisa diakses tanpa login agar tidak muncul halaman biru)
Route::get('/absen-masuk', function () {
    return view('Page-Absen.AbsenMasuk');
})->name('absen.masuk');

Route::post('/absen-masuk', [AbsensiController::class, 'store'])->name('absen.masuk.store');

// 4. Route untuk User yang sudah Login
Route::middleware('auth')->group(function () {
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/absen-pulang', function () {
        return view('Page-Absen.AbsenPulang');
    })->name('absen.pulang');

    Route::post('/absen-pulang', [AbsensiController::class, 'pulangStore'])
        ->name('absen.pulang.store');
        
     Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])
        ->name('absensi.destroy');

});