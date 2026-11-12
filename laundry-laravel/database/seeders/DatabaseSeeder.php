<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );
        
        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'password' => 'kasir123',
                'role' => 'kasir',
            ]
        );
    }
}