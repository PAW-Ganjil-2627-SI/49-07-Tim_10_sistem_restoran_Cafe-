<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use App\Models\Menu;

class BerandaController extends Controller
{
    public function index()
    {
        return view('beranda', [
            'jumlahMenu'         => Menu::count(),
            'jumlahMeja'         => Meja::count(),
            'jumlahMejaTersedia' => Meja::where('status', 'Tersedia')->count(),
        ]);
    }
}
