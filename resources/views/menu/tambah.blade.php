<!DOCTYPE html>
<html>
<head>
  <title>Tambah Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  @include('menu.header')

  <main>
    <h2>Tambah Menu Baru</h2>

    @if ($errors->any())
      <div class="pesan-error">Semua kolom wajib diisi, kecuali alergen.</div>
    @endif

    <form method="POST" action="/menu">
      @csrf

      <label>Nama Menu</label>
      <input type="text" name="nama_menu" value="{{ old('nama_menu') }}">

      <label>Deskripsi</label>
      <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>

      <label>Harga</label>
      <input type="text" name="harga" value="{{ old('harga') }}">

      <label>Halal</label>
      <div>
        <input type="radio" name="halal" value="Halal"> Halal
        <input type="radio" name="halal" value="Non-Halal"> Non-Halal
      </div>

      <label>Alergen</label>
      <input type="text" name="alergen" value="{{ old('alergen') }}">

      <button type="submit">Simpan</button>
    </form>

    <a href="/menu">&laquo; Kembali ke Daftar Menu</a>
  </main>

  <footer>
    Nama: M. RAFI SHOFIYULLAH <br>
    NIM: 102022500374 <br>
    Modul: Buku Menu
  </footer>

</body>
</html>
