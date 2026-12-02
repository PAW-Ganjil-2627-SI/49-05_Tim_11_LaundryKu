<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CuacaController;

Route::get('/', [PengaduanController::class, 'index'])
    ->name('home');

Route::get('/tes-koneksi', function () {
    try {
        DB::connection()->getPdo();
        return 'DB berhasil connect!';
    } catch (\Exception $e) {
        return 'DB gagal connect: ' . $e->getMessage();
    }
})->withoutMiddleware('web');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.proses');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('can:akses-pengaduan')->group(function () {

        Route::get('/daftar-aduan', [PengaduanController::class, 'daftar'])
            ->name('pengaduan.daftar');

        Route::get('/pengaduan', [PengaduanController::class, 'index'])
            ->name('pengaduan.index');

        Route::post('/pengaduan', [PengaduanController::class, 'store'])
            ->name('pengaduan.store');
        
        Route::get('/pengaduan/{pengaduan}/edit', [PengaduanController::class, 'edit'])
            ->name('pengaduan.edit')
            ->can('update', 'pengaduan');
        
        Route::put('/pengaduan/{pengaduan}', [PengaduanController::class, 'update'])
            ->name('pengaduan.update')
            ->can('update', 'pengaduan');
        
        Route::delete('/pengaduan/{pengaduan}', [PengaduanController::class, 'destroy'])
            ->name('pengaduan.destroy')
            ->can('delete', 'pengaduan');


    });

});

Route::get('/info-cuaca', [CuacaController::class, 'index'])
    ->name('cuaca.index');

