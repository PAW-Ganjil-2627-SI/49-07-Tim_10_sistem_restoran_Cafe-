<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun dari modul Master Meja & Area
        User::updateOrCreate(
            ['email' => 'admin@meja.test'],
            ['name' => 'Admin', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );
        User::updateOrCreate(
            ['email' => 'staff@meja.test'],
            ['name' => 'Petugas', 'password' => Hash::make('staff123'), 'role' => 'staff']
        );

        // Akun dari modul Buku Menu (login dengan username)
        User::updateOrCreate(
            ['email' => 'admin'],
            ['name' => 'Admin Menu', 'password' => Hash::make('admin123'), 'role' => 'admin']
        );
        User::updateOrCreate(
            ['email' => 'petugas'],
            ['name' => 'Petugas Menu', 'password' => Hash::make('petugas123'), 'role' => 'staff']
        );
    }
}
