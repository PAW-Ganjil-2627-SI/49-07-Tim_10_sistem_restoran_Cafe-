@extends('layouts.app')
@section('judul', 'Tambah Menu')

@section('isi')
  <h1>Tambah Menu Baru</h1>

  @if ($errors->any())
    <p class="pesan galat">Semua kolom wajib diisi, kecuali alergen.</p>
  @endif

  <form method="POST" action="{{ route('menu.store') }}">
    @csrf
    @include('menu.form', ['menu' => null])

    <div class="aksi">
      <button type="submit">Simpan</button>
      <a href="{{ route('menu.index') }}">Kembali ke Daftar Menu</a>
    </div>
  </form>
@endsection

@section('identitas')
  @include('menu.identitas')
@endsection
