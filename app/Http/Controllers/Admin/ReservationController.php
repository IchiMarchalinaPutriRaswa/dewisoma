<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index(Request $request)
    {
        $items = Reservation::with('service')
            ->search($request->input('q'))
            ->status($request->input('status'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservations.index', compact('items'));
    }

    public function create()
    {
        return view('admin.reservations.form', [
            'item' => new Reservation(['status' => 'Menunggu', 'people' => 1]),
            'services' => Service::active()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Reservation::create($this->payload($request));

        return redirect()->route('admin.reservations.index')->with('success', 'Reservasi berhasil ditambahkan.');
    }

    public function edit(Reservation $reservation)
    {
        return view('admin.reservations.form', [
            'item' => $reservation,
            'services' => Service::where('status', 'Aktif')->orWhere('id', $reservation->service_id)->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Reservation $reservation)
    {
        $reservation->update($this->payload($request));

        return redirect()->route('admin.reservations.index')->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function destroy(Reservation $reservation)
    {
        $reservation->delete();

        return redirect()->route('admin.reservations.index')->with('success', 'Reservasi berhasil dihapus.');
    }

    /**
     * Validasi input dan hitung total di sisi server (harga layanan × jumlah orang).
     */
    private function payload(Request $request): array
    {
        $data = $request->validate([
            'visitor' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:20'],
            'service_id' => ['required', 'exists:services,id'],
            'visit_date' => ['required', 'date'],
            'people' => ['required', 'integer', 'min:1', 'max:500'],
            'status' => ['required', 'in:'.implode(',', Reservation::STATUSES)],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::findOrFail($data['service_id']);
        $data['total'] = $service->price * (int) $data['people'];
        $data['user_id'] = User::where('email', $data['email'])->value('id');

        return $data;
    }
}
