<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('judul') - Sistem Restoran Cafe</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <nav>
    <a href="{{ auth()->check() ? route('beranda') : route('login') }}" class="nav-judul">Restoran Cafe</a>

    @auth
      <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'aktif' : '' }}">Beranda</a>
      <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'aktif' : '' }}">Buku Menu</a>
      <a href="{{ route('meja.index') }}" class="{{ request()->routeIs('meja.*') ? 'aktif' : '' }}">Meja &amp; Area</a>

      <div class="nav-user">
        <span>{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
        <form action="{{ route('logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn-logout">Logout</button>
        </form>
      </div>
    @endauth
  </nav>

  <main>
    @yield('isi')
  </main>

  @yield('dialog')

  <footer>
    @hasSection('identitas')
      @yield('identitas')
    @else
      Tugas Besar Tim 10 – Sistem Restoran Cafe<br>
      Modul Buku Menu: M. Rafi Shofiyullah (102022500374)<br>
      Modul Master Meja &amp; Area: Muhammad Farrel Irhab Kesuma (102022500361)
    @endif
  </footer>

  @stack('script')
</body>
</html>
