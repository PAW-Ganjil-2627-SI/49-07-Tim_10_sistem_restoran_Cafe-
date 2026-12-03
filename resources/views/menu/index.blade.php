<!DOCTYPE html>
<html>
<head>
  <title>Buku Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  @include('menu.header')

  <main>
    <h2>Daftar Menu</h2>
    <p>Ini adalah daftar menu makanan dan minuman</p>

    @if (session('sukses'))
      <div class="pesan-sukses">{{ session('sukses') }}</div>
    @endif

    <table border="1">
      <tr>
        <th>No</th>
        <th>Nama Menu</th>
        <th>Deskripsi</th>
        <th>Harga</th>
        <th>Halal</th>
        <th>Alergen</th>
        <th>Aksi</th>
      </tr>

      @foreach ($menus as $index => $menu)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $menu->nama_menu }}</td>
        <td>{{ $menu->deskripsi }}</td>
        <td>{{ $menu->harga }}</td>
        <td>{{ $menu->halal }}</td>
        <td>{{ $menu->alergen }}</td>
        <td>
          <a class="btn-ubah" href="/menu/{{ $menu->id }}/edit">Ubah</a>

          @if (auth()->user()->role == 'admin')
            <form action="/menu/{{ $menu->id }}" method="POST" style="display:inline;"
                  onsubmit="return confirm('Yakin mau hapus menu ini?');">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-hapus">Hapus</button>
            </form>
          @endif
        </td>
      </tr>
      @endforeach

    </table>
  </main>

  <footer>
    Nama: M. RAFI SHOFIYULLAH <br>
    NIM: 102022500374 <br>
    Modul: Buku Menu
  </footer>

</body>
</html>
