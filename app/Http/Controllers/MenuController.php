<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::all();
        return view('menu.index', compact('menus'));
    }

    public function create()
    {
        return view('menu.tambah');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_menu' => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required',
            'halal'     => 'required',
        ]);

        Menu::create([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'halal'     => $request->halal,
            'alergen'   => $request->alergen,
        ]);

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('menu.edit', compact('menu'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_menu' => 'required',
            'deskripsi' => 'required',
            'harga'     => 'required',
            'halal'     => 'required',
        ]);

        $menu = Menu::findOrFail($id);

        $menu->update([
            'nama_menu' => $request->nama_menu,
            'deskripsi' => $request->deskripsi,
            'harga'     => $request->harga,
            'halal'     => $request->halal,
            'alergen'   => $request->alergen,
        ]);

        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil diubah.');
    }

    public function destroy($id)
    {
        Menu::destroy($id);
        return redirect()->route('menu.index')->with('sukses', 'Menu berhasil dihapus.');
    }
}
