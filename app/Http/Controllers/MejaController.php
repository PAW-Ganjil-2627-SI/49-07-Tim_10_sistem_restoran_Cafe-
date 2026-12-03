<?php

namespace App\Http\Controllers;

use App\Models\Meja;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MejaController extends Controller
{
    private function pesan(): array
    {
        return [
            'nomor_meja.required' => 'Nomor meja wajib diisi.',
            'nomor_meja.max'      => 'Nomor meja maksimal 10 karakter.',
            'nomor_meja.unique'   => 'Nomor meja sudah dipakai. Gunakan nomor lain.',
            'kapasitas.in'        => 'Kapasitas tidak valid.',
            'zonasi.in'           => 'Zonasi tidak valid.',
            'status.in'           => 'Status tidak valid.',
        ];
    }

    // READ: tampilkan semua meja
    public function index()
    {
        $meja = Meja::orderBy('id')->get();
        return view('meja.index', compact('meja'));
    }

    // CREATE: tampilkan form tambah
    public function create()
    {
        return view('meja.create');
    }

    // CREATE: simpan data baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:10', 'unique:meja,nomor_meja'],
            'kapasitas'  => ['required', Rule::in(Meja::KAPASITAS)],
            'zonasi'     => ['required', Rule::in(Meja::ZONASI)],
            'status'     => ['required', Rule::in(Meja::STATUS)],
        ], $this->pesan());

        Meja::create($data);

        return redirect()->route('meja.index')->with('sukses', 'Meja baru berhasil disimpan.');
    }

    // UPDATE: tampilkan form edit
    public function edit(Meja $meja)
    {
        return view('meja.edit', compact('meja'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Meja $meja)
    {
        $data = $request->validate([
            'nomor_meja' => ['required', 'string', 'max:10',
                             Rule::unique('meja', 'nomor_meja')->ignore($meja->id)],
            'kapasitas'  => ['required', Rule::in(Meja::KAPASITAS)],
            'zonasi'     => ['required', Rule::in(Meja::ZONASI)],
            'status'     => ['required', Rule::in(Meja::STATUS)],
        ], $this->pesan());

        $meja->update($data);

        return redirect()->route('meja.index')->with('sukses', 'Meja berhasil diperbarui.');
    }

    // DELETE: hapus meja
    public function destroy(Meja $meja)
    {
        try {
            $meja->delete();
        } catch (QueryException $e) {
            // Kode 23000 = melanggar foreign key (meja masih dipakai tabel lain)
            $pesan = $e->getCode() == '23000'
                ? 'Meja tidak bisa dihapus karena masih dipakai data lain (misalnya reservasi).'
                : 'Meja gagal dihapus. Coba lagi.';
            return redirect()->route('meja.index')->with('galat', $pesan);
        }

        return redirect()->route('meja.index')->with('sukses', 'Meja berhasil dihapus.');
    }
}
