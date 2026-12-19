<?php

namespace App\Policies;

use App\Models\Pengaduan;
use App\Models\User;

class PengaduanPolicy
{
    public function update(User $user, Pengaduan $pengaduan): bool
    {
        return (
            $user->hasRole('customer') ||
            $user->hasRole('admin')
        ) && $pengaduan->status !== 'Selesai';
    }

    public function delete(User $user, Pengaduan $pengaduan): bool
    {
        return $user->hasRole('admin');
    }
}
