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
        Gate::define('akses-pengaduan', function (User $user) {
            return $user->hasRole('customer')
                || $user->hasRole('admin');
        });

        Gate::define('hapus-pengaduan', function (User $user) {
            return $user->hasRole('admin');
        });
    }
}
