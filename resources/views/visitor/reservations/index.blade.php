@extends('layouts.panel')

@section('title', 'Reservasi Saya')
@section('crumb', 'RESERVASI')

@section('content')
<div class="workspace-heading">
    <div>
        <div class="eyebrow">RIWAYAT PENGUNJUNG</div>
        <h1>Reservasi Saya.</h1>
        <p>Lihat status dan detail pengajuan kunjungan Anda.</p>
    </div>

    <a class="btn btn-primary" href="{{ route('visitor.reservations.create') }}">
        ＋ Reservasi Baru
    </a>
</div>

<div class="panel">
    <div class="panel-head">
        <div>
            <h3>Daftar Reservasi</h3>
            <p>{{ $items->total() }} reservasi tercatat.</p>
        </div>

        <form class="search-form" method="GET"
              action="{{ route('visitor.reservations.index') }}">
            <input
                class="search-input"
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari reservasi..."
            >

            <button class="btn btn-light btn-small" type="submit">
                Cari
            </button>

            @if (request('q'))
                <a class="btn btn-outline btn-small"
                   href="{{ route('visitor.reservations.index') }}">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Orang</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($items as $item)
                    <tr>
                        <td><b>{{ $item->code }}</b></td>
                        <td>{{ $item->service?->name ?? '-' }}</td>
                        <td>{{ $item->visit_date->translatedFormat('d M Y') }}</td>
                        <td>{{ $item->people }}</td>
                        <td>{{ $item->total_formatted }}</td>

                        <td>
                            <span class="status {{ $item->status_class }}">
                                {{ $item->status }}
                            </span>
                        </td>

                        <td>
                            @if ($item->status === 'Menunggu')
                                <div style="display:flex; gap:6px; align-items:center;">

                                    <a
                                        class="btn btn-light btn-small"
                                        href="{{ route('visitor.reservations.edit', $item) }}"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        class="inline-form"
                                        method="POST"
                                        action="{{ route('visitor.reservations.destroy', $item) }}"
                                        onsubmit="return confirm('Apakah Anda yakin ingin membatalkan reservasi ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="action-btn delete"
                                            type="submit"
                                        >
                                            Batalkan
                                        </button>
                                    </form>

                                </div>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="table-empty">
                            Belum ada reservasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $items->links() }}
</div>
@endsection