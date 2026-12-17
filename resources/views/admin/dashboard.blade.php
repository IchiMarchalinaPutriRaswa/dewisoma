@extends('layouts.panel')
@section('title', 'Dashboard Admin')
@section('crumb', 'DASHBOARD')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">DEWISOMA · OVERVIEW</div>
        <h1>Mengelola Potensi, Menghubungkan Desa.</h1>
        <p>Selamat datang, {{ auth()->user()->name }}. Kelola informasi wisata dan reservasi dalam satu ruang.</p>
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
    @include('admin.reservations._table', ['rows' => $recent, 'actions' => false])
</div>

<div class="quick-actions">
    <a class="btn btn-outline" href="{{ route('admin.destinations.create') }}">＋ Tambah Destinasi</a>
    <a class="btn btn-outline" href="{{ route('admin.umkm.create') }}">＋ Tambah UMKM</a>
    <a class="btn btn-outline" href="{{ route('admin.services.create') }}">＋ Tambah Layanan</a>
</div>
<p class="workspace-note">Pendapatan dari reservasi berstatus Lunas: {{ \App\Support\Format::rupiah($revenue) }} · Layanan aktif: {{ $serviceCount }}</p>
@endsection
