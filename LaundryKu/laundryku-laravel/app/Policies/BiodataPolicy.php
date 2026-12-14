<?php

namespace App\Policies;

use App\Models\Biodata;
use App\Models\User;

class BiodataPolicy
{
    public function update(User $user, Biodata $biodata): bool
    {
        return $user->hasRole('admin');
    }

    public function delete(User $user, Biodata $biodata): bool
    {
        return $user->hasRole('admin');
    }
}
