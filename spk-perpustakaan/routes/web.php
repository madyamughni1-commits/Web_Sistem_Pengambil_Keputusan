<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SpkController;

// Rute untuk Pengunjung / User Biasa (Formulir Peminjaman)
Route::get('/', [SpkController::class, 'userForm'])->name('user.peminjaman');
Route::post('/kirim-peminjaman', [SpkController::class, 'storePeminjaman'])->name('user.peminjaman.store');

// Rute khusus Pemilik Perpustakaan (Dashboard SPK & Rekomendasi Restok)
Route::get('/admin/spk', [SpkController::class, 'adminDashboard'])->name('admin.spk.index');
Route::post('/admin/proses-spk', [SpkController::class, 'prosesSpk'])->name('admin.spk.proses');
Route::post('/admin/store-kategori', [SpkController::class, 'storeKategori'])->name('admin.kategori.store');