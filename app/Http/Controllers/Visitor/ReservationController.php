<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $items = $request->user()->reservations()
            ->with('service')
            ->search($request->input('q'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('visitor.reservations.index', compact('items'));
    }

    public function create(Request $request)
    {
        $services = Service::active()->orderBy('name')->get(['id', 'name', 'price', 'unit']);
        $requestedId = (int) old('service_id', $request->query('service'));
        $selected = $services->contains('id', $requestedId)
            ? $requestedId
            : ($services->first()->id ?? null);

        return view('visitor.reservations.create', compact('services', 'selected'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'visitor' => ['required', 'string', 'max:150'],
            'service_id' => ['required', 'exists:services,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'people' => ['required', 'integer', 'min:1', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::active()->findOrFail($data['service_id']);

        Reservation::create($data + [
            'user_id' => $request->user()->id,
            'email' => $request->user()->email,
            'total' => $service->price * (int) $data['people'],
            'status' => 'Menunggu',
        ]);

        return redirect()->route('visitor.reservations.index')
            ->with('success', 'Pengajuan reservasi berhasil dikirim. Admin akan memprosesnya.');
    }

    /** Pengunjung hanya boleh membatalkan reservasi miliknya yang masih Menunggu. */
    public function destroy(Request $request, Reservation $reservation)
    {
        abort_unless($reservation->user_id === $request->user()->id, 403);

        if ($reservation->status !== 'Menunggu') {
            return back()->with('error', 'Reservasi ini sudah diproses dan tidak dapat dibatalkan.');
        }

        $reservation->update(['status' => 'Dibatalkan']);

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
