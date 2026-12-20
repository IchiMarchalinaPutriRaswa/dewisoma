<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    /**
     * Menampilkan daftar reservasi milik pengunjung.
     */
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

    /**
     * Menampilkan formulir pembuatan reservasi.
     */
    public function create(Request $request)
    {
        $services = Service::active()
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'unit']);

        $requestedId = (int) old(
            'service_id',
            $request->query('service')
        );

        $selected = $services->contains('id', $requestedId)
            ? $requestedId
            : ($services->first()->id ?? null);

        return view('visitor.reservations.create', compact(
            'services',
            'selected'
        ));
    }

    /**
     * Menyimpan pengajuan reservasi baru.
     */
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

        return redirect()
            ->route('visitor.reservations.index')
            ->with(
                'success',
                'Pengajuan reservasi berhasil dikirim. Admin akan memprosesnya.'
            );
    }

    /**
     * Menampilkan formulir edit reservasi.
     * Hanya reservasi milik pengunjung dengan status Menunggu.
     */
    public function edit(Request $request, Reservation $reservation)
    {
        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id,
            403
        );

        if ($reservation->status !== 'Menunggu') {
            return redirect()
                ->route('visitor.reservations.index')
                ->with('error', 'Reservasi ini tidak dapat diedit.');
        }

        $services = Service::active()
            ->orderBy('name')
            ->get(['id', 'name', 'price', 'unit']);

        return view('visitor.reservations.edit', compact(
            'reservation',
            'services'
        ));
    }

    /**
     * Memperbarui data reservasi.
     * Total biaya dihitung ulang berdasarkan layanan dan jumlah orang.
     */
    public function update(Request $request, Reservation $reservation)
    {
        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id,
            403
        );

        if ($reservation->status !== 'Menunggu') {
            return redirect()
                ->route('visitor.reservations.index')
                ->with('error', 'Reservasi ini sudah diproses dan tidak dapat diubah.');
        }

        $data = $request->validate([
            'visitor' => ['required', 'string', 'max:150'],
            'service_id' => ['required', 'exists:services,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'people' => ['required', 'integer', 'min:1', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $service = Service::active()->findOrFail($data['service_id']);

        $reservation->update([
            'visitor' => $data['visitor'],
            'service_id' => $service->id,
            'visit_date' => $data['visit_date'],
            'people' => (int) $data['people'],
            'phone' => $data['phone'],
            'note' => $data['note'] ?? null,
            'total' => $service->price * (int) $data['people'],
        ]);

        return redirect()
            ->route('visitor.reservations.index')
            ->with('success', 'Reservasi berhasil diperbarui.');
    }

    /**
     * Membatalkan reservasi tanpa menghapus data dari database.
     * Hanya reservasi milik pengunjung dengan status Menunggu.
     */
    public function destroy(Request $request, Reservation $reservation)
    {
        abort_unless(
            (int) $reservation->user_id === (int) $request->user()->id,
            403
        );

        if ($reservation->status !== 'Menunggu') {
            return redirect()
                ->route('visitor.reservations.index')
                ->with(
                    'error',
                    'Reservasi ini sudah diproses dan tidak dapat dibatalkan.'
                );
        }

        $reservation->update([
            'status' => 'Dibatalkan',
        ]);

        return redirect()
            ->route('visitor.reservations.index')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }
}