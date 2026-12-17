<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Reservation;
use App\Models\Service;
use App\Models\Umkm;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'destinationCount' => Destination::active()->count(),
            'umkmCount' => Umkm::count(),
            'serviceCount' => Service::active()->count(),
            'pendingCount' => Reservation::where('status', 'Menunggu')->count(),
            'revenue' => Reservation::where('status', 'Lunas')->sum('total'),
            'recent' => Reservation::with('service')->latest()->take(5)->get(),
        ]);
    }
}
