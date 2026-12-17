@extends('layouts.app')

@section('title', 'Data Supplier')

@section('content')
    <div class="page-head">
        <div>
            <h1>Supplier Bahan Baku</h1>
            <p>Master data vendor bahan segar &amp; kering.</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="btn btn-amber">+ Tambah Supplier</a>
    </div>

    <div class="card">
        <form method="GET" action="{{ route('suppliers.index') }}" class="toolbar">
            <input type="text" name="q" class="grow" placeholder="Cari nama, kode, toko, kota, bahan…" value="{{ $filters['q'] ?? '' }}">
            <select name="jenis_pasokan">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\Supplier::JENIS_PASOKAN as $val => $label)
                    <option value="{{ $val }}" @selected(($filters['jenis_pasokan'] ?? '') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Supplier::STATUS as $val => $label)
                    <option value="{{ $val }}" @selected(($filters['status'] ?? '') === $val)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-primary">Cari</button>
            @if (array_filter($filters))
                <a href="{{ route('suppliers.index') }}" class="btn btn-ghost">Reset</a>
            @endif
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Supplier</th>
                        <th>Kontak</th>
                        <th>Alamat Toko</th>
                        <th>Jenis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($suppliers as $s)
                    <tr>
                        <td>{{ $s->kode }}</td>
                        <td>
                            <a href="{{ route('suppliers.show', $s) }}"><strong>{{ $s->nama_supplier }}</strong></a>
                            <div class="sub">{{ $s->bahan_utama }}</div>
                        </td>
                        <td>
                            {{ $s->nama_kontak ?: '—' }}
                            <div class="sub">{{ $s->telepon }}</div>
                        </td>
                        <td>
                            {{ $s->nama_toko ?: '—' }}
                            <div class="sub">{{ $s->alamat_toko }}, {{ $s->kota }}</div>
                        </td>
                        <td><span class="badge badge-{{ $s->jenis_pasokan }}">{{ $s->jenis_label }}</span></td>
                        <td><span class="badge badge-{{ $s->status }}">{{ $s->status_label }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('suppliers.edit', $s) }}" class="btn btn-sm btn-ghost">Edit</a>
                                <form method="POST" action="{{ route('suppliers.destroy', $s) }}"
                                      onsubmit="return confirm('Hapus supplier {{ e($s->nama_supplier) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="empty">Tidak ada supplier yang cocok.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-bar">
            <div>
                @if ($suppliers->total() > 0)
                    Menampilkan {{ $suppliers->firstItem() }}–{{ $suppliers->lastItem() }} dari {{ $suppliers->total() }} supplier
                @else
                    0 supplier
                @endif
            </div>
            @if ($suppliers->hasPages())
                <div class="pager">
                    @if ($suppliers->onFirstPage())
                        <span class="disabled">‹ Sebelumnya</span>
                    @else
                        <a href="{{ $suppliers->previousPageUrl() }}">‹ Sebelumnya</a>
                    @endif

                    <span class="current">{{ $suppliers->currentPage() }} / {{ $suppliers->lastPage() }}</span>

                    @if ($suppliers->hasMorePages())
                        <a href="{{ $suppliers->nextPageUrl() }}">Berikutnya ›</a>
                    @else
                        <span class="disabled">Berikutnya ›</span>
                    @endif
                </div>
            @endif
        </div>
    </div>
@endsection
