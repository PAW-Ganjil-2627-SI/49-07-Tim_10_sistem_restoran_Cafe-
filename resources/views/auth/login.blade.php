@extends('layouts.app')
@section('judul', 'Login')

@section('isi')
  <h1>Login</h1>

  @if ($errors->any())
    <p class="pesan galat">{{ $errors->first() }}</p>
  @endif

  <form action="{{ route('login') }}" method="POST">
    @csrf

    <div class="field">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
    </div>

    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" required>
    </div>

    <div class="aksi">
      <button type="submit">Login</button>
    </div>
  </form>
@endsection
