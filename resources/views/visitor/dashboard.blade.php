@extends('layouts.panel')

@section('title', 'Dashboard Pengunjung')
@section('crumb', 'DASHBOARD')

@section('content')

<div class="workspace-heading">
    <div>
        <div class="eyebrow">DEWISOMA · AREA PENGUNJUNG</div>
        <h1>
            Selamat datang, {{ \Illuminate\Support\Str::of(auth()->user()->name)->before(' ') }}.
        </h1>
        <p>
            Pantau reservasi dan rencanakan kunjungan Anda ke Desa Wisata Somongari.
        </p>
    </div>

    <a class="btn btn-primary" href="{{ route('visitor.reservations.create') }}">
        ＋ Buat Reservasi
    </a>
</div>

{{-- RINGKASAN RESERVASI --}}
<div class="stats-grid">
    <div class="stat-card">
        <small>Total Reservasi</small>
        <strong>{{ $total }}</strong>
        <span>Riwayat kunjungan Anda</span>
    </div>

    <div class="stat-card">
        <small>Menunggu Konfirmasi</small>
        <strong>{{ $pending }}</strong>
        <span>Pengajuan sedang diproses</span>
    </div>

    <div class="stat-card">
        <small>Reservasi Disetujui</small>
        <strong>{{ $approved }}</strong>
        <span>Siap untuk kunjungan</span>
    </div>
</div>

{{-- RESERVASI TERBARU --}}
<div class="panel">
    <div class="panel-head">
        <div>
            <h3>Reservasi Terbaru</h3>
            <p>Daftar reservasi yang Anda ajukan.</p>
        </div>

        <a class="btn btn-light btn-small"
           href="{{ route('visitor.reservations.index') }}">
            Lihat Riwayat →
        </a>
    </div>

    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr>
                    <th>KODE</th>
                    <th>LAYANAN</th>
                    <th>TANGGAL</th>
                    <th>ORANG</th>
                    <th>TOTAL</th>
                    <th>STATUS</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($recent as $reservation)
                    <tr>
                        <td>
                            {{ $reservation->code ?? '-' }}
                        </td>

                        <td>
                            {{ $reservation->service?->name ?? '-' }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($reservation->visit_date)->translatedFormat('d M Y') }}
                        </td>

                        <td>
                            {{ $reservation->people }}
                        </td>

                        <td>
                            Rp {{ number_format($reservation->total, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ $reservation->status }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="table-empty">
                            Belum ada reservasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection