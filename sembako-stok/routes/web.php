<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SembakoController;

// Halaman Promosi & Katalog (Publik)
Route::get('/', [SembakoController::class, 'katalog'])->name('katalog');

// Autentikasi Admin
Route::get('/login', [SembakoController::class, 'showLogin'])->name('login');
Route::post('/login', [SembakoController::class, 'login'])->name('login.post');
Route::post('/logout', [SembakoController::class, 'logout'])->name('logout');

// Halaman Admin Inventaris (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/admin', [SembakoController::class, 'admin'])->name('admin');
    Route::post('/admin/barang', [SembakoController::class, 'storeBarang'])->name('barang.store');
    Route::get('/admin/barang/{id}/edit', [SembakoController::class, 'editBarang'])->name('barang.edit');
    Route::put('/admin/barang/{id}', [SembakoController::class, 'updateBarang'])->name('barang.update');
    Route::delete('/admin/barang/{id}', [SembakoController::class, 'destroyBarang'])->name('barang.destroy');
    Route::post('/admin/transaksi', [SembakoController::class, 'storeTransaksi'])->name('transaksi.store');
});