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
        Gate::before(function (User $user, string $ability) {
            if ($user->role === 'admin') {
            return true;
        }

        return null;
        });
        // =====================================
        // GATE MODUL LAYANAN DAN PENGADUAN
        // =====================================

        // Admin dan customer boleh mengakses fitur pengaduan
        Gate::define('akses-pengaduan', function (User $user) {
            return in_array($user->role, ['admin', 'customer']);
        });

        // Hanya admin yang boleh mengelola seluruh pengaduan
        Gate::define('kelola-pengaduan', function (User $user) {
            return $user->role === 'admin';
        });

        // =====================================
        // GATE MODUL DATA PELANGGAN
        // =====================================

        // Hanya admin yang boleh melihat dan mengelola rekap pelanggan
        Gate::define('kelola-rekap', function (User $user) {
            return $user->role === 'admin';
        });

        // =====================================
        // GATE MODUL INVENTARIS
        // =====================================

        // Admin dan petugas boleh melihat inventaris
        Gate::define('akses-inventaris', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        // Hanya admin yang boleh mengelola seluruh data inventaris
        Gate::define('kelola-inventaris', function (User $user) {
            return $user->role === 'admin';
        });

        // Admin dan petugas boleh mengubah status operasional
        Gate::define('update-status-inventaris', function (User $user) {
            return in_array($user->role, ['admin', 'petugas']);
        });

        // Petugas Pelanggan hanya bisa mengakses halaman biodata pelanggan
        Gate::define('kelola-rekap', fn (User $user) => $user->hasRole('admin', 'petugas_pelanggan'));

        // =====================================
        // GATE DASHBOARD
        // =====================================

        // Dashboard hanya untuk admin
        Gate::define('akses-dashboard', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
