@extends('layouts.panel')
@section('title', 'Dashboard Pengunjung')
@section('crumb', 'DASHBOARD')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">DEWISOMA · AREA PENGUNJUNG</div>
        <h1>Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}.</h1>
        <p>Pantau reservasi dan rencanakan kunjungan Anda ke Desa Wisata Somongari.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('visitor.reservations.create') }}">＋ Buat Reservasi</a>
</div>

<div class="stats-grid">
    <div class="stat-card"><small>Total Reservasi</small><strong>{{ $total }}</strong><span>Riwayat kunjungan Anda</span></div>
    <div class="stat-card"><small>Menunggu Konfirmasi</small><strong>{{ $pending }}</strong><span>Pengajuan sedang diproses</span></div>
    <div class="stat-card"><small>Reservasi Disetujui</small><strong>{{ $approved }}</strong><span>Siap untuk kunjungan</span></div>
</div>

<div class="panel">
    <div class="panel-head">
        <div><h3>Reservasi Terbaru</h3><p>Daftar reservasi yang Anda ajukan.</p></div>
        <a class="btn btn-light btn-small" href="{{ route('visitor.reservations.index') }}">Lihat Riwayat →</a>
    </div>
    @include('visitor.reservations._table', ['rows' => $recent, 'actions' => false])
</div>
@endsection
