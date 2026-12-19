@extends('layouts.panel')
@section('title', 'Dashboard Admin')
@section('crumb', 'DASHBOARD')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">DEWISOMA · OVERVIEW</div>
        <h1>Mengelola Potensi, Menghubungkan Desa.</h1>
        <p>Selamat datang, {{ auth()->user()->name }}. Kelola wisata, UMKM, dan pengajuan reservasi dalam satu ruang.</p>
    </div>
    <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">↻ Perbarui</a>
</div>

<div class="stats-grid">
    <div class="stat-card"><small>Destinasi Aktif</small><strong>{{ $destinationCount }}</strong><span>Informasi wisata desa</span></div>
    <div class="stat-card"><small>Pelaku Usaha &amp; UMKM</small><strong>{{ $umkmCount }}</strong><span>Potensi ekonomi lokal</span></div>
    <div class="stat-card"><small>Reservasi Menunggu</small><strong>{{ $pendingCount }}</strong><span>Perlu ditindaklanjuti</span></div>
</div>

<div class="panel">
    <div class="panel-head">
        <div><h3>Reservasi Terbaru</h3><p>Ringkasan pengajuan kunjungan dari pengunjung.</p></div>
        <a class="btn btn-light btn-small" href="{{ route('admin.reservations.index') }}">Lihat Semua →</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pengunjung</th><th>Layanan</th><th>Tanggal</th><th>Orang</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($recent as $item)
                <tr>
                    <td><b>{{ $item->code }}</b></td>
                    <td>{{ $item->visitor }}<br><small class="table-secondary">{{ $item->email }}</small></td>
                    <td>{{ $item->service?->name ?? '-' }}</td>
                    <td>{{ $item->visit_date->translatedFormat('d M Y') }}</td>
                    <td>{{ $item->people }}</td>
                    <td>{{ $item->total_formatted }}</td>
                    <td><span class="status {{ $item->status_class }}">{{ $item->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" class="table-empty">Belum ada reservasi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="quick-actions">
    <a class="btn btn-outline" href="{{ route('admin.wisata.create', ['type' => 'destinasi']) }}">＋ Tambah Destinasi</a>
    <a class="btn btn-outline" href="{{ route('admin.umkm.create') }}">＋ Tambah UMKM</a>
    <a class="btn btn-outline" href="{{ route('admin.wisata.create', ['type' => 'layanan']) }}">＋ Tambah Layanan</a>
</div>
<p class="workspace-note">Pendapatan dari reservasi berstatus Lunas: {{ \App\Support\Format::rupiah($revenue) }} · Layanan aktif: {{ $serviceCount }}</p>
@endsection
