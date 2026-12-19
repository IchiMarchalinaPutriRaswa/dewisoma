<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReservationController extends Controller
{
    /** Menampilkan daftar reservasi dengan pencarian dan filter status. */
    public function index(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $requestedStatus = $request->query('status');
        $selectedStatus = is_string($requestedStatus)
            && in_array($requestedStatus, Reservation::STATUSES, true)
                ? $requestedStatus
                : null;

        $items = Reservation::with('service')
            ->search($filters['q'] ?? null)
            ->status($selectedStatus)
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('items', 'selectedStatus'));
    }

    /** Admin hanya boleh mengubah status, bukan data pengajuan reservasi. */
    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Reservation::STATUSES)],
        ]);

        $reservation->update([
            'status' => $data['status'],
        ]);

        return redirect()
            ->route('admin.reservations.index', ['status' => $data['status']])
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }
}
