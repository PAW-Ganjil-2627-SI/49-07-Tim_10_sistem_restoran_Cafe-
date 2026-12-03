<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('judul') - Master Meja</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav>
    @auth
      <a href="{{ route('meja.index') }}" class="{{ request()->routeIs('meja.index') ? 'aktif' : '' }}">Daftar Meja</a>
      <a href="{{ route('meja.create') }}" class="{{ request()->routeIs('meja.create') ? 'aktif' : '' }}">Tambah Meja</a>

      <div class="nav-user">
        <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn-logout">Logout</button>
        </form>
      </div>
    @endauth

    @guest
      <span class="nav-judul">Master Meja &amp; Area</span>
    @endguest
  </nav>

  <main>
    @yield('isi')
  </main>

  @yield('dialog')

  <footer>
    Nama: Muhammad Farrel Irhab Kesuma<br>
    NIM: 102022500361<br>
    Modul: Master Meja &amp; Area
  </footer>

  @stack('script')
</body>
</html>
