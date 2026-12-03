@extends('layouts.app')
@section('judul', 'Beranda')

@section('isi')
  <h1>Selamat datang, {{ auth()->user()->name }}</h1>
  <p class="subjudul">Pilih modul yang ingin dikelola.</p>

  @if (session('galat'))
    <p class="pesan galat">{{ session('galat') }}</p>
  @endif

  <div class="kartu-grid">
    <a href="{{ route('menu.index') }}" class="kartu">
      <span class="kartu-label">Modul</span>
      <span class="kartu-judul">Buku Menu</span>
      <span class="kartu-angka">{{ $jumlahMenu }} menu</span>
      <span class="kartu-ket">Kelola daftar makanan &amp; minuman, harga, status halal, dan alergen.</span>
    </a>

    <a href="{{ route('meja.index') }}" class="kartu">
      <span class="kartu-label">Modul</span>
      <span class="kartu-judul">Meja &amp; Area</span>
      <span class="kartu-angka">{{ $jumlahMeja }} meja · {{ $jumlahMejaTersedia }} tersedia</span>
      <span class="kartu-ket">Kelola nomor meja, kapasitas, zonasi, dan status meja.</span>
    </a>
  </div>
@endsection
