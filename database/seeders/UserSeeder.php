<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->whereIn('email', ['admin@menu.test', 'petugas@menu.test'])->delete();

        DB::table('users')->updateOrInsert(
            ['email' => 'admin'],
            [
                'name'       => 'Admin',
                'password'   => Hash::make('admin123'),
                'role'       => 'admin',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'petugas'],
            [
                'name'       => 'Petugas',
                'password'   => Hash::make('petugas123'),
                'role'       => 'staff',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}
