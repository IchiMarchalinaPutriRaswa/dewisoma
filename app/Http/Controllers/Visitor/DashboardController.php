<?php

namespace App\Http\Controllers\Visitor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $reservations = $request->user()->reservations();

        return view('visitor.dashboard', [
            'total' => (clone $reservations)->count(),
            'pending' => (clone $reservations)->where('status', 'Menunggu')->count(),
            'approved' => (clone $reservations)->whereIn('status', ['Dikonfirmasi', 'Lunas'])->count(),
            'recent' => (clone $reservations)->with('service')->latest()->take(5)->get(),
        ]);
    }
}
