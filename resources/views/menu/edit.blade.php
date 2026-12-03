@extends('layouts.app')
@section('judul', 'Ubah Menu')

@section('isi')
  <h1>Ubah Menu</h1>

  @if ($errors->any())
    <p class="pesan galat">Semua kolom wajib diisi, kecuali alergen.</p>
  @endif

  <form method="POST" action="{{ route('menu.update', $menu->id) }}">
    @csrf
    @method('PUT')
    @include('menu.form', ['menu' => $menu])

    <div class="aksi">
      <button type="submit">Simpan Perubahan</button>
      <a href="{{ route('menu.index') }}">Kembali ke Daftar Menu</a>
    </div>
  </form>
@endsection

@section('identitas')
  @include('menu.identitas')
@endsection
