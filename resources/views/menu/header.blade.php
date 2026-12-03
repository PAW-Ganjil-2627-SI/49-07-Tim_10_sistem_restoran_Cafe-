<header>
  <h1>Buku Menu Restoran</h1>
  <nav>
    <a href="/menu">Daftar Menu</a>
    <a href="/menu/tambah">Tambah Menu</a>
  </nav>

  <div class="user-info">
    Login sebagai: {{ auth()->user()->name }} ({{ auth()->user()->role }})

    <form action="/logout" method="POST" style="display:inline;">
      @csrf
      <button type="submit">Logout</button>
    </form>
  </div>
</header>
