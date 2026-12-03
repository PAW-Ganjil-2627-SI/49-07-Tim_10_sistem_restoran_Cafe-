<!DOCTYPE html>
<html>
<head>
  <title>Login - Buku Menu</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <div class="kotak-login">
    <h2>Login Buku Menu</h2>

    @if (session('error'))
      <div class="pesan-error">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/login">
      @csrf

      <label>User</label>
      <input type="text" name="username" value="{{ old('username') }}">

      <label>Password</label>
      <input type="password" name="password">

      <button type="submit">Login</button>
    </form>
  </div>

</body>
</html>
