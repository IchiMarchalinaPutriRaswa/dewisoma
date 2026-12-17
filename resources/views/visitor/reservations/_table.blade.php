<div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Kode</th><th>Layanan</th><th>Tanggal</th><th>Orang</th><th>Total</th><th>Status</th>
            @if ($actions)<th>Aksi</th>@endif
        </tr>
        </thead>
        <tbody>
        @forelse ($rows as $r)
            <tr>
                <td><b>{{ $r->code }}</b></td>
                <td>{{ $r->service?->name ?? '-' }}</td>
                <td>{{ $r->visit_date->translatedFormat('d M Y') }}</td>
                <td>{{ $r->people }}</td>
                <td>{{ $r->total_formatted }}</td>
                <td><span class="status {{ $r->status_class }}">{{ $r->status }}</span></td>
                @if ($actions)
                    <td>
                        @if ($r->status === 'Menunggu')
                            <form class="inline-form" method="POST" action="{{ route('visitor.reservations.destroy', $r) }}" onsubmit="return confirm('Batalkan pengajuan reservasi ini?')">
                                @csrf @method('DELETE')
                                <button class="action-btn delete" type="submit">Batalkan</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ $actions ? 7 : 6 }}" class="table-empty">Belum ada reservasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
