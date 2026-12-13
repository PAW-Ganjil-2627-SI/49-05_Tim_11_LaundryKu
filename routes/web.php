<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\CuacaController;


//DASHBOARD
Route::get('/', function () {
    return redirect()->route('home');
})->name('root');


//AUTHENTICATION

// Halaman login
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});

// Proses logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


//HALAMAN LAYANAN - PUBLIK
Route::get('/layanan', [PengaduanController::class, 'index'])
    ->name('home');


//INFORMASI CUACA - PUBLIK
Route::get('/cuaca', [CuacaController::class, 'index'])
    ->name('cuaca.index');


//MODUL PENGADUAN
//CUSTOMER DAN ADMIN
Route::middleware(['auth', 'role:customer,admin'])->group(function () {

    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
        ->name('pengaduan.edit');

    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
        ->name('pengaduan.update');

});


//DAFTAR PENGADUAN - ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])
        ->name('pengaduan.daftar');

    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
        ->name('pengaduan.destroy');

});


//MODUL DATA PELANGGAN - ADMIN & PETUGAS PELANGGAN
Route::middleware(['auth', 'role:admin,petugas_pelanggan'])->group(function () {

    Route::get('/pelanggan', [BiodataController::class, 'daftar'])
        ->name('biodata.daftar');

    Route::get('/pelanggan/tambah', [BiodataController::class, 'index'])
        ->name('biodata.index');

    Route::post('/pelanggan', [BiodataController::class, 'store'])
        ->name('biodata.store');

    Route::get('/pelanggan/{biodata}/edit', [BiodataController::class, 'edit'])
        ->name('biodata.edit');

    Route::put('/pelanggan/{biodata}', [BiodataController::class, 'update'])
        ->name('biodata.update');

    Route::delete('/pelanggan/{biodata}', [BiodataController::class, 'destroy'])
        ->name('biodata.destroy');

});


//MODUL INVENTARIS - ADMIN & PETUGAS
Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    Route::get('/inventaris', [InventarisController::class, 'index'])
        ->name('inventaris.index');

    Route::patch('/inventaris/{id}/status', [InventarisController::class, 'updateStatus'])
        ->name('inventaris.updateStatus');

});


//MODUL INVENTARIS ADMIN SAJA
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/inventaris/create', [InventarisController::class, 'create'])
        ->name('inventaris.create');

    Route::post('/inventaris', [InventarisController::class, 'store'])
        ->name('inventaris.store');

    Route::get('/inventaris/{id}/edit', [InventarisController::class, 'edit'])
        ->name('inventaris.edit');

    Route::put('/inventaris/{id}', [InventarisController::class, 'update'])
        ->name('inventaris.update');

    Route::delete('/inventaris/{id}', [InventarisController::class, 'destroy'])
        ->name('inventaris.destroy');

    Route::get('/inventaris/laporan', [InventarisController::class, 'laporan'])
        ->name('inventaris.laporan');

});


//DASHBOARD - ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});

// ENDPOINT API PUBLIK UNTUK TESTING DEPLOYMENT
Route::get('/api/pelanggan', function () {
    return \App\Models\Biodata::all();
});