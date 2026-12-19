<?php

namespace App\Policies;

use App\Models\Inventaris;
use App\Models\User;

class InventarisPolicy
{
    public function create(User $user): bool
    {
        return (
            $user->hasRole('admin') ||
            $user->hasRole('petugas')
        );
    }

    public function update(User $user, Inventaris $inventaris): bool
    {
        return (
            $user->hasRole('admin') ||
            $user->hasRole('petugas')
        ) && strcasecmp(trim($inventaris->status_operasional), 'Afkir') !== 0;
    }

    public function updateSemuaKolom(User $user, Inventaris $inventaris): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Inventaris $inventaris): bool
    {
        return $user->hasRole('admin');
    }
}
