@extends('layouts.app')
@section('judul', 'Daftar Meja')

@section('isi')
  <div class="judul-baris">
    <h1>Daftar Meja &amp; Area</h1>
    <a href="{{ route('meja.create') }}" class="btn-tambah">+ Tambah Meja</a>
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
          <th>No. Meja</th>
          <th>Kapasitas</th>
          <th>Zonasi</th>
          <th>Status</th>
          <th class="aksi-col">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($meja as $m)
          <tr>
            <td><strong>{{ $m->nomor_meja }}</strong></td>
            <td>{{ $m->kapasitas }} orang</td>
            <td>{{ $m->zonasi }}</td>
            <td><span class="badge {{ strtolower($m->status) }}">{{ $m->status }}</span></td>
            <td class="aksi-col">
              <a href="{{ route('meja.edit', $m) }}" class="btn-edit">Edit</a>
              @if (auth()->user()->isAdmin())
              <button type="button" class="btn-hapus"
                      data-action="{{ route('meja.destroy', $m) }}"
                      data-nama="{{ $m->nomor_meja }}">Hapus</button>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="kosong">Belum ada meja. Tambahkan meja pertama lewat tombol Tambah Meja.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@section('dialog')
  @if (auth()->user()->isAdmin())
    @include('partials.dialog-hapus', ['jenis' => 'meja'])
  @endif
@endsection

@section('identitas')
  @include('meja.identitas')
@endsection
