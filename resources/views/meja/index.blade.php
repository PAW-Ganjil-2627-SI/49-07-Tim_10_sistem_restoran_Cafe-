@extends('layouts.app')
@section('judul', 'Daftar Meja')

@section('isi')
  <h1>Daftar Meja &amp; Area</h1>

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
                      data-nomor="{{ $m->nomor_meja }}">Hapus</button>
              @endif
            </td>
          </tr>
        @empty
          <tr><td colspan="5" class="kosong">Belum ada meja. Tambahkan meja pertama lewat menu Tambah Meja.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
@endsection

@section('dialog')
  @if (auth()->user()->isAdmin())
  <dialog id="dialog-hapus">
    <h2>Hapus meja?</h2>
    <p>Meja <strong id="nama-meja"></strong> akan dihapus permanen dan tidak bisa dikembalikan.</p>
    <form id="form-hapus" method="POST">
      @csrf
      @method('DELETE')
      <button type="button" class="btn-batal" id="batal">Batal</button>
      <button type="submit" class="btn-danger">Ya, hapus</button>
    </form>
  </dialog>
  @endif
@endsection

@push('script')
  @if (auth()->user()->isAdmin())
  <script>
    const dialog = document.getElementById("dialog-hapus");
    document.querySelectorAll(".btn-hapus").forEach(function (tombol) {
      tombol.addEventListener("click", function () {
        document.getElementById("form-hapus").action = tombol.dataset.action;
        document.getElementById("nama-meja").textContent = tombol.dataset.nomor;
        dialog.showModal();
      });
    });
    document.getElementById("batal").addEventListener("click", function () { dialog.close(); });
    dialog.addEventListener("click", function (e) { if (e.target === dialog) dialog.close(); });
  </script>
  @endif
@endpush
