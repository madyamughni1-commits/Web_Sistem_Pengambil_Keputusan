<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SpkController;

Route::get('/', fn() => redirect('/login'));

// Autentikasi Login, Register Akun User, & Logout
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Khusus User Peminjam
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/peminjaman', [SpkController::class, 'userForm']);
    Route::post('/kirim-peminjaman', [SpkController::class, 'storePeminjaman']);
});

// Halaman Khusus Pemilik Perpustakaan (Admin)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [SpkController::class, 'adminDashboard']);
    Route::post('/admin/tambah-stok/{id}', [SpkController::class, 'tambahStok']);
});