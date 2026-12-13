<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        // Akun Customer
        User::updateOrCreate(
            ['username' => 'customerrusdi'],
            [
                'password' => 'custlaundry',
                'role' => 'customer',
            ]
        );

        // Akun Admin Inventaris
        User::updateOrCreate(
            ['username' => 'admininventaris'],
            [
                'password' => 'admin123',
                'role' => 'admin',
            ]
        );

        // Akun Petugas Inventaris
        User::updateOrCreate(
            ['username' => 'petugasinventaris'],
            [
                'password' => 'petugas123',
                'role' => 'petugas',
            ]
        );

        User::updateOrCreate(
            ['username' => 'petugas_pelanggan'],
            [
                'password' => 'petugas123',
                'role'     => 'petugas_pelanggan',
            ]
        );
    }
}
