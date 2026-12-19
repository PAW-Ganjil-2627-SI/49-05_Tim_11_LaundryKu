<?php

namespace App\Policies;

use App\Models\User;
use App\Models\LayananTarif;

class LayananTarifPolicy
{
    // Admin dapat melihat seluruh daftar layanan
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Admin dan customer dapat melihat detail layanan
    public function view(User $user, LayananTarif $layananTarif): bool
    {
        return in_array($user->role, ['admin', 'customer']);
    }

    // Admin dan customer dapat membuat layanan
    public function create(User $user): bool
    {
        return in_array($user->role, ['admin', 'customer']);
    }

    // Admin dan customer dapat mengubah layanan
    public function update(User $user, LayananTarif $layananTarif): bool
    {
        return in_array($user->role, ['admin', 'customer']);
    }

    // Hanya admin yang dapat menghapus layanan
    public function delete(User $user, LayananTarif $layananTarif): bool
    {
        return $user->role === 'admin';
    }
}
