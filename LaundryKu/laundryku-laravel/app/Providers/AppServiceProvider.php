<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // ADMIN: AKSES PENUH

        Gate::before(function (User $user, string $ability) {
            if ($user->role === 'admin') {
                return true;
            }

            return null;
        });

        // MODUL LAYANAN & TARIF

        Gate::define('lihat-layanan-tarif', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('buat-layanan-tarif', function (User $user) {
            return in_array($user->role, ['admin', 'customer']);
        });

        Gate::define('ubah-layanan-tarif', function (User $user) {
            return in_array($user->role, ['admin', 'customer']);
        });

        Gate::define('hapus-layanan-tarif', function (User $user) {
            return $user->role === 'admin';
        });

        // MODUL PENGADUAN

        Gate::define('akses-pengaduan', function (User $user) {
            return in_array($user->role, ['admin', 'customer']);
        });

        Gate::define('kelola-pengaduan', function (User $user) {
            return $user->role === 'admin';
        });

        // MODUL DATA PELANGGAN

        Gate::define('kelola-rekap', function (User $user) {
            return $user->role === 'admin';
        });

        // MODUL INVENTARIS

        Gate::define('akses-inventaris', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        Gate::define('kelola-inventaris', function (User $user) {
            return $user->role === 'admin';
        });

        Gate::define('update-status-inventaris', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        // DASHBOARD

        Gate::define('akses-dashboard', function (User $user) {
            return $user->role === 'admin';
        });
    }
}


