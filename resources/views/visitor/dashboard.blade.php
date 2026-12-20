<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Layanan</th>
                <th>Tanggal</th>
                <th>Orang</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recent as $reservation)
                <tr>
                    <td>{{ $reservation->code ?? '-' }}</td>
                    <td>{{ $reservation->service?->name ?? '-' }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($reservation->visit_date)->format('d M Y') }}
                    </td>
                    <td>{{ $reservation->people }}</td>
                    <td>
                        Rp {{ number_format($reservation->total, 0, ',', '.') }}
                    </td>
                    <td>{{ $reservation->status }}</td>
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