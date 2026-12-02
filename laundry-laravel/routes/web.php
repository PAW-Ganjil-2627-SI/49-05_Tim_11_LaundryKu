<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WilayahLaundryController;

// Wilayah buat POSTMAN
Route::get('/wilayah-layanan', [WilayahLaundryController::class, 'index'])->name('wilayah.index');

// Publik: Boleh dibuka tanpa login
Route::get('/daftar-biodata', [BiodataController::class, 'daftar'])->name('biodata.daftar');

// Gate: Halaman form tambah data hanya untuk admin
Route::get('/', [BiodataController::class, 'index'])
    ->middleware('auth')
    ->can('kelola-rekap')
    ->name('home');

Route::post('/biodata', [BiodataController::class, 'store'])
    ->middleware('auth')
    ->can('kelola-rekap')
    ->name('biodata.store');

// Hanya untuk yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
});

// Hanya untuk yang SUDAH login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dibatasi peran & Policy
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('/biodata/{biodata}/edit', [BiodataController::class, 'edit'])
            ->name('biodata.edit')
            ->can('update', 'biodata');

        Route::put('/biodata/{biodata}', [BiodataController::class, 'update'])
            ->name('biodata.update')
            ->can('update', 'biodata');
    });

    Route::delete('/biodata/{biodata}', [BiodataController::class, 'destroy'])
        ->name('biodata.destroy')
        ->middleware('role:admin')
        ->can('delete', 'biodata');
});