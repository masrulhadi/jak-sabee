<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Daftar status booking yang sah (lihat Booking).
     */
    private const STATUSES = [
        Booking::STATUS_PENDING,
        Booking::STATUS_PAID,
        Booking::STATUS_EXPIRED,
        Booking::STATUS_CANCELLED,
    ];

    /**
     * Monitoring transaksi: daftar seluruh booking dengan filter status
     * dan pencarian (kode booking, nama pelanggan, nomor penerbangan).
     */
    public function index(Request $request)
    {
        $status = $request->get('status');
        $search = trim((string) $request->get('search', ''));

        $query = Booking::query()->with([
            'user',
            'flight.originAirport',
            'flight.destinationAirport',
            'payment',
        ]);

        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('flight', fn ($flight) => $flight->where('flight_number', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->latest()->paginate($request->get('per_page', 15))->withQueryString();

        // Ringkasan per status untuk membantu admin memindai transaksi.
        $summary = Booking::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $counts = [];
        foreach (self::STATUSES as $key) {
            $counts[$key] = (int) ($summary[$key] ?? 0);
        }

        return view('admin.transactions.index', compact('bookings', 'counts', 'status', 'search'));
    }
}
