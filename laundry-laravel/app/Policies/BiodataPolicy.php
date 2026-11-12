<?php

namespace App\Policies;

use App\Models\Biodata;
use App\Models\User;

class BiodataPolicy
{
    // Boleh mengubah data INI?
    public function update(User $user, Biodata $biodata): bool
    {
        return $user->hasRole('admin', 'kasir') && $biodata->catatan_khusus !== 'Selesai';
    }

    // Boleh menghapus data INI?
    public function delete(User $user, Biodata $biodata): bool
    {
        return $user->hasRole('admin');
    }
}