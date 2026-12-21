@extends('layouts.panel')
@section('title', 'Pelaku Usaha & UMKM')
@section('crumb', 'UMKM')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">DATA MASTER</div>
        <h1>Pelaku Usaha &amp; UMKM.</h1>
        <p>Kelola informasi pelaku usaha, kelompok, dan produk lokal Somongari.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.umkm.create') }}">＋ Tambah UMKM</a>
</div>

<div class="panel umkm-panel">
    <div class="panel-head">
        <div><h3>Daftar UMKM</h3><p>{{ $items->total() }} data ditemukan</p></div>
        <form class="search-form" method="GET" action="{{ route('admin.umkm.index') }}">
            <input class="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="⌕ Cari usaha / produk...">
            @if ($selectedCategory)
                <input type="hidden" name="category" value="{{ $selectedCategory }}">
            @endif
            <button class="btn btn-light btn-small" type="submit">Cari</button>
        </form>
    </div>

    <div class="admin-filter-row">
        <span class="admin-filter-label">Kategori:</span>
        <nav class="chips" aria-label="Filter kategori UMKM">
            <a class="chip {{ $selectedCategory === null ? 'active' : '' }}"
               href="{{ route('admin.umkm.index', request()->only('q')) }}">Semua</a>
            @foreach ($categories as $label => $value)
                <a class="chip {{ $selectedCategory === $value ? 'active' : '' }}"
                   href="{{ route('admin.umkm.index', array_merge(request()->only('q'), ['category' => $value])) }}">{{ $label }}</a>
            @endforeach
        </nav>
        @if (request()->filled('q') || $selectedCategory)
            <a class="btn btn-outline btn-small" href="{{ route('admin.umkm.index') }}">Reset</a>
        @endif
    </div>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Foto</th><th>Nama Usaha / Produk</th><th>Kategori</th><th>Pemilik / Kelompok</th><th>Kontak</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td><img class="thumb" src="{{ asset($item->image ?: 'images/placeholder.png') }}" data-fallback="{{ asset('images/placeholder.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="{{ $item->name }}" loading="lazy"></td>
                    <td><b>{{ $item->name }}</b></td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->owner }}</td>
                    <td>{{ $item->contact ?: 'Belum tersedia' }}</td>
                    <td><span class="status {{ $item->status === 'Aktif' ? '' : 'cancel' }}">{{ $item->status }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="action-btn" href="{{ route('admin.umkm.edit', $item) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('admin.umkm.destroy', $item) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="action-btn delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="table-empty">Belum ada data pada kategori ini. Klik Tambah untuk membuat data baru.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links() }}
</div>
@endsection
