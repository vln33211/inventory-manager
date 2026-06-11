<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamanController;

// 1. Landing Page Utama Projek
Route::get('/', function () {
    return view('landing');
});

use App\Http\Controllers\UserDashboardController;

Route::get('/dashboard', [UserDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 2. Kumpulan Halaman Terproteksi Autentikasi Login
Route::middleware(['auth'])->group(function () {
    
    // Route umum (bisa diakses User dan Admin)
    Route::get('/katalog-barang', [BarangController::class, 'index'])->name('katalog');
    Route::get('/riwayat-peminjaman', [PeminjamanController::class, 'riwayat'])->name('riwayat');
    Route::post('/peminjaman/store', [PeminjamanController::class, 'store'])->name('peminjaman.store');

    // Route Khusus Admin
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        
        Route::post('/peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
        
        Route::get('/admin/barang/create', [BarangController::class, 'create'])->name('barang.create');
        Route::post('/admin/barang', [BarangController::class, 'store'])->name('barang.store');
        Route::delete('/admin/barang/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');
        Route::get('/admin/barang/{id}/edit', [BarangController::class, 'edit'])->name('barang.edit');
        Route::put('/admin/barang/{id}', [BarangController::class, 'update'])->name('barang.update');
    });
});

require __DIR__.'/auth.php';