<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\KosController as AdminKosController;
use App\Http\Controllers\KosController;
use Illuminate\Support\Facades\Route;

// Halaman publik (tanpa login)
Route::get('/', [KosController::class, 'index'])->name('kos.index');
Route::get('/kos/{slug}', [KosController::class, 'show'])->name('kos.show');

// Hanya untuk tamu (belum login)
Route::middleware('guest')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

// Hanya untuk admin yang sudah login
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('/kos', [AdminKosController::class, 'index'])->name('kos.index');
    Route::get('/kos/tambah', [AdminKosController::class, 'create'])->name('kos.create');
    Route::post('/kos', [AdminKosController::class, 'store'])->name('kos.store');
    Route::get('/kos/{kos}/edit', [AdminKosController::class, 'edit'])->name('kos.edit');
    Route::put('/kos/{kos}', [AdminKosController::class, 'update'])->name('kos.update');
    Route::delete('/kos/{kos}', [AdminKosController::class, 'destroy'])->name('kos.destroy');
});
