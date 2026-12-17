@extends('layouts.app')

@section('title', 'Tambah Supplier')

@section('content')
    <div class="page-head">
        <div>
            <h1>Tambah Supplier</h1>
            <p>Isi data vendor bahan baku baru. Kode dibuat otomatis.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('suppliers.store') }}">
                @csrf
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
