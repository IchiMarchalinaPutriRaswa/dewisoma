@extends('layouts.panel')
@section('title', 'Reservasi Wisata')
@section('crumb', 'RESERVASI')
@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">RESERVASI</div>
        <h1>Reservasi Wisata.</h1>
        <p>Kelola pengajuan kunjungan, data pengunjung, dan status reservasi.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('admin.reservations.create') }}">＋ Tambah Reservasi</a>
</div>

<div class="panel">
    <div class="panel-head">
        <div><h3>Daftar Reservasi</h3><p>{{ $items->total() }} data ditemukan</p></div>
        <form class="search-form" method="GET" action="{{ route('admin.reservations.index') }}">
            <select class="table-select" name="status" aria-label="Filter status">
                <option value="">Semua status</option>
                @foreach (\App\Models\Reservation::STATUSES as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>
                @endforeach
            </select>
            <input class="search-input" type="search" name="q" value="{{ request('q') }}" placeholder="⌕ Cari kode, nama, layanan...">
            <button class="btn btn-light btn-small" type="submit">Cari</button>
            @if (request()->hasAny(['q', 'status']))
                <a class="btn btn-outline btn-small" href="{{ route('admin.reservations.index') }}">Reset</a>
            @endif
        </form>
    </div>
    @include('admin.reservations._table', ['rows' => $items, 'actions' => true])
    {{ $items->links() }}
</div>
@endsection
