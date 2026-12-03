<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_menu' => 'Nasi Goreng Spesial', 'deskripsi' => 'Nasi goreng dengan telur, ayam, dan kerupuk.', 'harga' => '25000', 'halal' => 'Halal',     'alergen' => 'Telur'],
            ['nama_menu' => 'Es Kopi Susu',        'deskripsi' => 'Kopi espresso dengan susu segar dan gula aren.', 'harga' => '18000', 'halal' => 'Halal',     'alergen' => 'Susu'],
            ['nama_menu' => 'Kentang Goreng',      'deskripsi' => 'Kentang goreng renyah dengan saus sambal.',      'harga' => '15000', 'halal' => 'Halal',     'alergen' => null],
        ];

        foreach ($data as $menu) {
            Menu::updateOrCreate(['nama_menu' => $menu['nama_menu']], $menu);
        }
    }
}
