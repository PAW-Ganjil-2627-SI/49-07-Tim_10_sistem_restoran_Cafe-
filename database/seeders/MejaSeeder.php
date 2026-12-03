<?php

namespace Database\Seeders;

use App\Models\Meja;
use Illuminate\Database\Seeder;

class MejaSeeder extends Seeder
{
    public function run(): void
    {
        Meja::insert([
            ['nomor_meja' => 'M-01', 'kapasitas' => 2, 'zonasi' => 'Indoor', 'status' => 'Tersedia'],
            ['nomor_meja' => 'M-02', 'kapasitas' => 4, 'zonasi' => 'Indoor', 'status' => 'Terisi'],
            ['nomor_meja' => 'V-01', 'kapasitas' => 8, 'zonasi' => 'VIP',    'status' => 'Reservasi'],
        ]);
    }
}
