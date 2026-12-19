<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\BiodataController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\LayananTarifController;


// ROOT
Route::get('/', function () {
    return redirect()->route('home');
})->name('root');


// AUTHENTICATION

// LOGIN
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// HALAMAN LAYANAN - PUBLIK

Route::get('/layanan', [PengaduanController::class, 'index'])
    ->name('home');


// INFORMASI CUACA - PUBLIK

Route::get('/cuaca', [CuacaController::class, 'index'])
    ->name('cuaca.index');


// MODUL PENGADUAN
// ADMIN DAN CUSTOMER

Route::middleware(['auth', 'role:customer,admin'])->group(function () {

    Route::post('/pengaduan', [PengaduanController::class, 'store'])
        ->name('pengaduan.store');

    Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
        ->name('pengaduan.edit');

    Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
        ->name('pengaduan.update');

});


// DAFTAR PENGADUAN
// ADMIN SAJA

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])
        ->name('pengaduan.daftar');

    Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
        ->name('pengaduan.destroy');

});


// MODUL DATA PELANGGAN
// ADMIN SAJA

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/pelanggan', [BiodataController::class, 'daftar'])
        ->name('biodata.daftar');

    Route::get('/pelanggan/tambah', [BiodataController::class, 'index'])
        ->name('biodata.index');

    Route::post('/pelanggan', [BiodataController::class, 'store'])
        ->name('biodata.store');

    Route::get('/pelanggan/{no}/edit', [BiodataController::class, 'edit'])
        ->name('biodata.edit');

    Route::put('/pelanggan/{no}', [BiodataController::class, 'update'])
        ->name('biodata.update');

    Route::delete('/pelanggan/{no}', [BiodataController::class, 'destroy'])
        ->name('biodata.destroy');

});


// MODUL INVENTARIS
// ADMIN DAN PETUGAS

Route::middleware(['auth', 'role:admin,petugas'])->group(function () {

    Route::get('/inventaris', [InventarisController::class, 'index'])
        ->name('inventaris.index');

    Route::patch('/inventaris/{id}/status', [InventarisController::class, 'updateStatus'])
        ->name('inventaris.updateStatus');

});


// MODUL INVENTARIS
// ADMIN SAJA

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


// MODUL LAYANAN & TARIF
// ADMIN DAN CUSTOMER
// BISA TAMBAH DAN EDIT

Route::middleware(['auth', 'role:admin,customer'])->group(function () {

    // FORM TAMBAH
    Route::get('/layanan-tarif/create', [LayananTarifController::class, 'create'])
        ->name('layanan_tarif.create');

    // SIMPAN DATA
    Route::post('/layanan-tarif', [LayananTarifController::class, 'store'])
        ->name('layanan_tarif.store');

    // FORM EDIT
    Route::get('/layanan-tarif/{id}/edit', [LayananTarifController::class, 'edit'])
        ->whereNumber('id')
        ->name('layanan_tarif.edit');

    // UPDATE DATA
    Route::put('/layanan-tarif/{id}', [LayananTarifController::class, 'update'])
        ->whereNumber('id')
        ->name('layanan_tarif.update');

});


// MODUL LAYANAN & TARIF
// ADMIN SAJA
// BISA MELIHAT DAN MENGHAPUS

Route::middleware(['auth', 'role:admin'])->group(function () {

    // DAFTAR LAYANAN
    Route::get('/layanan-tarif', [LayananTarifController::class, 'index'])
        ->name('layanan_tarif.index');

    // HAPUS DATA
    Route::delete('/layanan-tarif/{id}', [LayananTarifController::class, 'destroy'])
        ->whereNumber('id')
        ->name('layanan_tarif.destroy');

});


// DASHBOARD
// ADMIN SAJA

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

});

Route::get('/api/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API LaundryKu berhasil diakses',
        'data' => DB::table('users')->get()
    ]);
});