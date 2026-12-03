<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\SpkController;
use App\Http\Controllers\AuthController;

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin']);
Route::get('/register', [AuthController::class, 'showLogin']);
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // Halaman User / Peminjam
    Route::get('/peminjaman', [SpkController::class, 'userForm'])->name('peminjaman.form');
    Route::post('/kirim-peminjaman', [SpkController::class, 'storePeminjaman'])->name('peminjaman.simpan');

    // Halaman Pemilik Perpustakaan (Admin)
    Route::get('/admin/spk', function () {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('peminjaman.form');
        }
        return app(SpkController::class)->adminDashboard();
    })->name('spk.index');

    Route::post('/admin/proses-spk', [SpkController::class, 'prosesSpk'])->name('spk.proses');
    Route::post('/admin/kategori', [SpkController::class, 'storeKategori'])->name('kategori.store');
});
