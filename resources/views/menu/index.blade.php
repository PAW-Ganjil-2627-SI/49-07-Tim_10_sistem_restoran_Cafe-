@extends('layouts.app')
@section('judul', 'Buku Menu')

@section('isi')
  <div class="judul-baris">
    <div>
      <h1>Daftar Menu</h1>
      <p class="subjudul">Ini adalah daftar menu makanan dan minuman</p>
    </div>
    <a href="{{ route('menu.create') }}" class="btn-tambah">+ Tambah Menu</a>
  </div>

  @if (session('sukses'))
    <p class="pesan sukses">{{ session('sukses') }}</p>
  @endif
  @if (session('galat'))
    <p class="pesan galat">{{ session('galat') }}</p>
  @endif

  <div class="tabel-wrap">
    <table>
      <thead>
        <tr>
          <th>No</th>
          <th>Nama Menu</th>
          <th>Deskripsi</th>
          <th>Harga</th>
          <th>Halal</th>
          <th>Alergen</th>
          <th class="aksi-col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($menus as $index => $menu)
          <tr>
            <td>{{ $index + 1 }}</td>
            <td><strong>{{ $menu->nama_menu }}</strong></td>
            <td>{{ $menu->deskripsi }}</td>
            <td>{{ $menu->harga }}</td>
            <td>{{ $menu->halal }}</td>
            <td>{{ $menu->alergen ?: '-' }}</td>
            <td class="aksi-col">
              <a href="{{ route('menu.edit', $menu->id) }}" class="btn-edit">Ubah</a>
              @if (auth()->user()->isAdmin())
                <button type="button" class="btn-hapus"
                        data-action="{{ route('menu.destroy', $menu->id) }}"
                        data-nama="{{ $menu->nama_menu }}">Hapus</button>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="7" class="kosong">Belum ada menu. Tambahkan menu pertama lewat tombol Tambah Menu.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@section('dialog')
  @if (auth()->user()->isAdmin())
    @include('partials.dialog-hapus', ['jenis' => 'menu'])
  @endif
@endsection

@section('identitas')
  @include('menu.identitas')
@endsection
