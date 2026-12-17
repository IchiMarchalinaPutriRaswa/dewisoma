<div class="table-wrap">
    <table>
        <thead>
        <tr>
            <th>Kode</th><th>Pengunjung</th><th>Layanan</th><th>Tanggal</th><th>Orang</th><th>Total</th><th>Status</th>
            @if ($actions)<th>Aksi</th>@endif
        </tr>
        </thead>
        <tbody>
        @forelse ($rows as $r)
            <tr>
                <td><b>{{ $r->code }}</b></td>
                <td>{{ $r->visitor }}<br><small style="color:var(--muted)">{{ $r->email }}</small></td>
                <td>{{ $r->service?->name ?? '-' }}</td>
                <td>{{ $r->visit_date->translatedFormat('d M Y') }}</td>
                <td>{{ $r->people }}</td>
                <td>{{ $r->total_formatted }}</td>
                <td><span class="status {{ $r->status_class }}">{{ $r->status }}</span></td>
                @if ($actions)
                    <td>
                        <div class="actions">
                            <a class="action-btn" href="{{ route('admin.reservations.edit', $r) }}">Edit</a>
                            <form class="inline-form" method="POST" action="{{ route('admin.reservations.destroy', $r) }}" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf @method('DELETE')
                                <button class="action-btn delete" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="{{ $actions ? 8 : 7 }}" class="table-empty">Belum ada reservasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
