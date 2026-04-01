<?php

use App\Http\Controllers\Web\AuthController;
use App\Http\Controllers\Web\AdminModerationController;
use App\Http\Controllers\Web\GaleriController;
use Illuminate\Support\Facades\Route;

// Arahkan user ke halaman yang pas sesuai status login.
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('galeri.index')
        : redirect()->route('login');
});

// Route ini cuma boleh diakses kalau belum login.
Route::middleware('guest')->group(function () {
    // Form login + proses login.
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    // Form register + proses daftar akun.
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Route utama aplikasi untuk user yang sudah login.
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Fitur galeri user.
    Route::get('/galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/foto/create', [GaleriController::class, 'create'])->name('galeri.create');
    Route::post('/galeri/foto', [GaleriController::class, 'store'])->name('galeri.store');

    // Interaksi sosial di foto.
    Route::post('/galeri/foto/{foto}/komentar', [GaleriController::class, 'komentar'])->name('galeri.komentar');
    Route::delete('/galeri/komentar/{komentarFoto}', [GaleriController::class, 'hapusKomentar'])->name('galeri.komentar.hapus');
    Route::post('/galeri/foto/{foto}/like', [GaleriController::class, 'toggleLike'])->name('galeri.like');
});

// Route khusus admin untuk moderasi konten user lain.
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/moderasi', [AdminModerationController::class, 'index'])->name('admin.moderasi');
    Route::delete('/foto/{foto}', [AdminModerationController::class, 'destroyFoto'])->name('admin.foto.hapus');
    Route::delete('/komentar/{komentarFoto}', [AdminModerationController::class, 'destroyKomentar'])->name('admin.komentar.hapus');
});
