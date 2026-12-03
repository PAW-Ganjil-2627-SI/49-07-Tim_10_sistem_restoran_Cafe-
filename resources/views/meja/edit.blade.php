@extends('layouts.app')
@section('judul', 'Edit Meja')

@section('isi')
  <h1>Edit Meja</h1>

  @if ($errors->any())
    <p class="pesan galat">{{ $errors->first() }}</p>
  @endif

  <form action="{{ route('meja.update', $meja) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="field">
      <label for="nomor_meja">Nomor meja</label>
      <input type="text" id="nomor_meja" name="nomor_meja" maxlength="10"
             value="{{ old('nomor_meja', $meja->nomor_meja) }}" required>
    </div>

    <div class="field">
      <label for="kapasitas">Kapasitas</label>
      <select id="kapasitas" name="kapasitas">
        @foreach (\App\Models\Meja::KAPASITAS as $k)
          <option value="{{ $k }}" @selected(old('kapasitas', $meja->kapasitas) == $k)>{{ $k }} orang</option>
        @endforeach
      </select>
    </div>

    <div class="field">
      <label for="zonasi">Zonasi</label>
      <select id="zonasi" name="zonasi">
        @foreach (\App\Models\Meja::ZONASI as $z)
          <option value="{{ $z }}" @selected(old('zonasi', $meja->zonasi) === $z)>{{ $z }}</option>
        @endforeach
      </select>
    </div>

    <div class="field">
      <label for="status">Status</label>
      <select id="status" name="status">
        @foreach (\App\Models\Meja::STATUS as $s)
          <option value="{{ $s }}" @selected(old('status', $meja->status) === $s)>{{ $s }}</option>
        @endforeach
      </select>
    </div>

    <div class="aksi">
      <button type="submit">Simpan perubahan</button>
      <a href="{{ route('meja.index') }}">Kembali</a>
    </div>
  </form>
@endsection

@section('identitas')
  @include('meja.identitas')
@endsection
