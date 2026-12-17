@extends('layouts.app')

@section('title', 'Edit Supplier')

@section('content')
    <div class="page-head">
        <div>
            <h1>Edit Supplier</h1>
            <p>{{ $supplier->kode }} — {{ $supplier->nama_supplier }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('suppliers.update', $supplier) }}">
                @csrf
                @method('PUT')
                @include('suppliers._form')
            </form>
        </div>
    </div>
@endsection
