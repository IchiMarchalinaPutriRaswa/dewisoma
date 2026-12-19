@extends('layouts.panel')
@section('title', 'Reservasi Wisata')
@section('crumb', 'RESERVASI')
@section('content')
<div class="workspace-heading">
    <div><div class="eyebrow">PENGELOLAAN RESERVASI</div><h1>Reservasi Wisata.</h1><p>Periksa pengajuan kunjungan dan perbarui status reservasi pengunjung.</p></div>
</div>
<div class="panel">
    <div class="panel-head">
        <div><h3>Daftar Reservasi</h3><p>{{ $items->total() }} data reservasi ditemukan</p></div>
        <form class="search-form" method="GET" action="{{ route('admin.reservations.index') }}">
            <select class="table-select" name="status" aria-label="Filter status reservasi">
                <option value="">Semua status</option>
                @foreach (\App\Models\Reservation::STATUSES as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <input class="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari kode, nama, layanan..." aria-label="Cari reservasi">
            <button class="btn btn-light btn-small" type="submit">Cari</button>
            @if (request()->filled('q') || $selectedStatus)
                <a class="btn btn-outline btn-small" href="{{ route('admin.reservations.index') }}">Reset</a>
            @endif
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Kode</th><th>Pengunjung</th><th>Layanan</th><th>Tanggal</th><th>Orang</th><th>Total</th><th>Status</th><th>Ubah Status</th></tr></thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td><b>{{ $item->code }}</b></td>
                    <td>{{ $item->visitor }}<br><small class="table-secondary">{{ $item->email }}</small></td>
                    <td>{{ $item->service?->name ?? '-' }}</td>
                    <td>{{ $item->visit_date->translatedFormat('d M Y') }}</td>
                    <td>{{ $item->people }}</td>
                    <td>{{ $item->total_formatted }}</td>
                    <td><span class="status {{ $item->status_class }}">{{ $item->status }}</span></td>
                    <td>
                        <form class="status-update-form" method="POST" action="{{ route('admin.reservations.update-status', $item) }}">
                            @csrf @method('PATCH')
                            <select class="status-select" name="status" aria-label="Status reservasi {{ $item->code }}">
                                @foreach (\App\Models\Reservation::STATUSES as $status)
                                    <option value="{{ $status }}" @selected($item->status === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                            <button class="action-btn save-status" type="submit">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="table-empty">Belum ada reservasi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $items->links('vendor.pagination.dewisoma') }}
</div>
@endsection
