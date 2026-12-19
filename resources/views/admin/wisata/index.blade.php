@extends('layouts.panel')
@section('title', 'Wisata')
@section('crumb', 'WISATA')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">PENGELOLAAN WISATA</div>
        <h1>Destinasi &amp; Layanan Wisata.</h1>
        <p>Kelola tempat wisata dan layanan yang dapat dipesan pengunjung melalui satu halaman.</p>
    </div>
    <div class="actions">
        <a class="btn btn-outline" href="{{ route('admin.wisata.create', ['type' => 'destinasi']) }}">＋ Tambah Destinasi</a>
        <a class="btn btn-primary" href="{{ route('admin.wisata.create', ['type' => 'layanan']) }}">＋ Tambah Layanan</a>
    </div>
</div>

<div class="panel">
    <div class="panel-head">
        <div>
            <h3>Data Wisata</h3>
            <p>Pencarian berlaku untuk data destinasi dan layanan.</p>
        </div>
        <form class="search-form" method="GET" action="{{ route('admin.wisata.index') }}">
            <input class="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari destinasi atau layanan...">
            @if ($selectedDestinationCategory)
                <input type="hidden" name="destination_category" value="{{ $selectedDestinationCategory }}">
            @endif
            @if ($selectedServiceCategory)
                <input type="hidden" name="service_category" value="{{ $selectedServiceCategory }}">
            @endif
            <button class="btn btn-light btn-small" type="submit">Cari</button>
        </form>
    </div>

    <div class="admin-filter-row">
        <span class="admin-filter-label">Kategori destinasi:</span>
        <nav class="chips" aria-label="Filter kategori destinasi">
            <a class="chip {{ $selectedDestinationCategory === null ? 'active' : '' }}"
               href="{{ route('admin.wisata.index', array_merge(request()->only('q', 'service_category'), ['destination_category' => null])) }}">Semua</a>
            @foreach ($destinationCategories as $label => $value)
                <a class="chip {{ $selectedDestinationCategory === $value ? 'active' : '' }}"
                   href="{{ route('admin.wisata.index', array_merge(request()->only('q', 'service_category'), ['destination_category' => $value])) }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <div class="panel-head compact-panel-head">
        <div><h3>Daftar Destinasi</h3><p>{{ $destinations->total() }} data ditemukan</p></div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Foto</th><th>Nama Destinasi</th><th>Kategori</th><th>Lokasi</th><th>Layanan Terkait</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($destinations as $item)
                <tr>
                    <td><img class="thumb" src="{{ asset($item->image ?: 'images/placeholder.png') }}" data-fallback="{{ asset('images/placeholder.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="{{ $item->name }}" loading="lazy"></td>
                    <td><b>{{ $item->name }}</b></td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->location }}</td>
                    <td>{{ $item->services->pluck('name')->join(', ') ?: 'Belum dihubungkan' }}</td>
                    <td><span class="status {{ $item->status === 'Aktif' ? '' : 'cancel' }}">{{ $item->status }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="action-btn" href="{{ route('admin.wisata.edit', ['type' => 'destinasi', 'id' => $item->id]) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('admin.wisata.destroy', ['type' => 'destinasi', 'id' => $item->id]) }}" onsubmit="return confirm('Yakin ingin menghapus destinasi ini?')">
                                @csrf @method('DELETE')
                                <button class="action-btn delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="table-empty">Belum ada destinasi. Klik Tambah Destinasi untuk membuat data baru.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $destinations->links('vendor.pagination.dewisoma') }}

    <div class="admin-filter-row service-admin-filter">
        <span class="admin-filter-label">Kategori layanan:</span>
        <nav class="chips" aria-label="Filter kategori layanan">
            <a class="chip {{ $selectedServiceCategory === null ? 'active' : '' }}"
               href="{{ route('admin.wisata.index', array_merge(request()->only('q', 'destination_category'), ['service_category' => null])) }}">Semua</a>
            @foreach ($serviceCategories as $label => $value)
                <a class="chip {{ $selectedServiceCategory === $value ? 'active' : '' }}"
                   href="{{ route('admin.wisata.index', array_merge(request()->only('q', 'destination_category'), ['service_category' => $value])) }}">{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <div class="panel-head compact-panel-head">
        <div><h3>Daftar Layanan Wisata</h3><p>{{ $services->total() }} data ditemukan</p></div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Foto</th><th>Nama Layanan</th><th>Kategori</th><th>Destinasi Terkait</th><th>Tarif</th><th>Reservasi</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($services as $item)
                <tr>
                    <td><img class="thumb" src="{{ asset($item->image ?: 'images/placeholder.png') }}" data-fallback="{{ asset('images/placeholder.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" alt="{{ $item->name }}" loading="lazy"></td>
                    <td><b>{{ $item->name }}</b></td>
                    <td>{{ $item->category }}</td>
                    <td>{{ $item->destinations->pluck('name')->join(', ') ?: 'Belum dihubungkan' }}</td>
                    <td>{{ $item->price_formatted }}/{{ $item->unit }}</td>
                    <td>{{ $item->reservations_count }}</td>
                    <td><span class="status {{ $item->status === 'Aktif' ? '' : 'cancel' }}">{{ $item->status }}</span></td>
                    <td>
                        <div class="actions">
                            <a class="action-btn" href="{{ route('admin.wisata.edit', ['type' => 'layanan', 'id' => $item->id]) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('admin.wisata.destroy', ['type' => 'layanan', 'id' => $item->id]) }}" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf @method('DELETE')
                                <button class="action-btn delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="table-empty">Belum ada layanan wisata. Klik Tambah Layanan untuk membuat data baru.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $services->links('vendor.pagination.dewisoma') }}
</div>
@endsection
