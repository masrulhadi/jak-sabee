<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use App\Models\Airport;
use App\Models\Booking;
use App\Models\Flight;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Stats
        $totalFlights = Flight::count();
        $totalAirports = Airport::count();
        $totalAirlines = Airline::count();

        // Revenue: bookings dengan status 'paid'
        $totalRevenue = Booking::where('status', 'paid')->sum('total_price');

        // Active bookings (pending)
        $activeBookings = Booking::where('status', 'pending')->count();

        // Transaksi terbaru untuk tabel monitoring (data nyata, bukan contoh).
        $recentBookings = Booking::with([
            'user',
            'flight.originAirport',
            'flight.destinationAirport',
            'payment',
        ])->latest()->limit(8)->get();

        return view('admin.dashboard', compact(
            'totalFlights',
            'totalAirports',
            'totalAirlines',
            'totalRevenue',
            'activeBookings',
            'recentBookings'
        ));
    }
}
