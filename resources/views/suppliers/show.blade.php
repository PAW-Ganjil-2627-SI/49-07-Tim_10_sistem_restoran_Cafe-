@extends('layouts.app')

@section('title', $supplier->nama_supplier)

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $supplier->nama_supplier }}</h1>
            <p>{{ $supplier->kode }}</p>
        </div>
        <div class="actions">
            <a href="{{ route('suppliers.index') }}" class="btn btn-ghost">← Kembali</a>
            <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-primary">Edit</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <dl class="detail">
                <dt>Jenis Pasokan</dt>
                <dd><span class="badge badge-{{ $supplier->jenis_pasokan }}">{{ $supplier->jenis_label }}</span></dd>

                <dt>Status</dt>
                <dd><span class="badge badge-{{ $supplier->status }}">{{ $supplier->status_label }}</span></dd>

                <dt>Bahan Utama</dt>
                <dd>{{ $supplier->bahan_utama }}</dd>

                <dt>Nama Toko</dt>
                <dd>{{ $supplier->nama_toko ?: '—' }}</dd>

                <dt>Alamat Toko</dt>
                <dd>{{ $supplier->alamat_toko }}, {{ $supplier->kota }}</dd>

                <dt>Nama Kontak</dt>
                <dd>{{ $supplier->nama_kontak ?: '—' }}</dd>

                <dt>Telepon</dt>
                <dd>{{ $supplier->telepon }}</dd>

                <dt>Email</dt>
                <dd>{{ $supplier->email ?: '—' }}</dd>

                <dt>Catatan</dt>
                <dd>{{ $supplier->catatan ?: '—' }}</dd>

                <dt>Dibuat</dt>
                <dd>{{ $supplier->created_at?->translatedFormat('d F Y H:i') }}</dd>

                <dt>Diperbarui</dt>
                <dd>{{ $supplier->updated_at?->translatedFormat('d F Y H:i') }}</dd>
            </dl>
        </div>
    </div>
@endsection
