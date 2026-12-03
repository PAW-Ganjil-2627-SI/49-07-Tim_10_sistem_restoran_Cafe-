<!DOCTYPE html>
<html>
<head>
  <title>Ubah Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  @include('menu.header')

  <main>
    <h2>Ubah Menu</h2>

    @if ($errors->any())
      <div class="pesan-error">Semua kolom wajib diisi, kecuali alergen.</div>
    @endif

    <form method="POST" action="/menu/{{ $menu->id }}">
      @csrf
      @method('PUT')

      <label>Nama Menu</label>
      <input type="text" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}">

      <label>Deskripsi</label>
      <textarea name="deskripsi">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

      <label>Harga</label>
      <input type="text" name="harga" value="{{ old('harga', $menu->harga) }}">

      <label>Halal</label>
      <div>
        <input type="radio" name="halal" value="Halal"
          {{ old('halal', $menu->halal) == 'Halal' ? 'checked' : '' }}> Halal
        <input type="radio" name="halal" value="Non-Halal"
          {{ old('halal', $menu->halal) == 'Non-Halal' ? 'checked' : '' }}> Non-Halal
      </div>

      <label>Alergen</label>
      <input type="text" name="alergen" value="{{ old('alergen', $menu->alergen) }}">

      <button type="submit">Simpan Perubahan</button>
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
