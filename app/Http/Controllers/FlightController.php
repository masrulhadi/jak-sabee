<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Services\BookingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class FlightController extends Controller
{
    public function __construct(private BookingService $bookings)
    {
    }

    /**
     * Beranda: hero + form pencarian (one-way domestik).
     */
    public function index()
    {
        // Cache sebagai array murni (bukan objek Eloquent) agar aman di semua
        // driver cache — koleksi/model yang diserialisasi bisa gagal di-unserialize.
        $airports = Cache::remember('airports.list.v3', 3600, function () {
            return Airport::orderBy('city')
                ->get(['id', 'code', 'city', 'province'])
                ->map(fn (Airport $a) => [
                    'id' => $a->id,
                    'code' => $a->code,
                    'city' => $a->city,
                    'province' => $a->province,
                ])
                ->all();
        });

        return view('flights.home', compact('airports'));
    }

    /**
     * Hasil pencarian penerbangan.
     */
    public function search(Request $request)
    {
        // Tanpa parameter pencarian (mis. klik menu "Jadwal"), kembali ke
        // beranda form alih-alih gagal validasi → redirect-loop.
        if (! $request->filled(['origin', 'destination', 'date'])) {
            return redirect()->route('flights.index');
        }

        $data = $request->validate([
            'origin' => ['required', 'integer', 'exists:airports,id'],
            'destination' => ['required', 'integer', 'exists:airports,id', 'different:origin'],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'passengers' => ['nullable', 'integer', 'min:1', 'max:' . BookingService::MAX_SEATS_PER_BOOKING],
            'sort' => ['nullable', 'in:price,departure'],
        ], [
            'destination.different' => 'Bandara asal dan tujuan tidak boleh sama.',
            'date.after_or_equal' => 'Tanggal keberangkatan tidak boleh di masa lalu.',
        ]);

        $passengers = (int) ($data['passengers'] ?? 1);
        $sort = $data['sort'] ?? 'departure';

        $origin = Airport::findOrFail($data['origin']);
        $destination = Airport::findOrFail($data['destination']);

        // Lepas kursi yang kuncinya sudah habis supaya hitungan akurat.
        $this->bookings->sweepStaleLocks();

        // Hitung kursi yang bisa dipilih dalam SATU query (hindari N+1):
        // kursi tersedia, atau terkunci yang kuncinya sudah lewat.
        $now = now();
        $seatableSql = 'select count(*) from flight_seats '
            . 'where flight_seats.flight_id = flights.id '
            . 'and (flight_seats.status = ? or (flight_seats.status = ? and (flight_seats.locked_until is null or flight_seats.locked_until <= ?)))';

        $flights = Flight::with(['airline', 'originAirport', 'destinationAirport'])
            ->select('flights.*')
            ->selectRaw("({$seatableSql}) as available_seats", [
                FlightSeat::STATUS_AVAILABLE,
                FlightSeat::STATUS_LOCKED,
                $now,
            ])
            ->where('origin_airport_id', $origin->id)
            ->where('destination_airport_id', $destination->id)
            ->whereDate('departure_time', $data['date'])
            ->where('status', '!=', 'cancelled')
            ->orderBy($sort === 'price' ? 'price' : 'departure_time', 'asc')
            ->get()
            // Filter penjualan masih buka (departure_time = waktu lokal bandara)
            // dan kursi cukup untuk jumlah penumpang.
            ->filter(fn (Flight $f) => $f->isSellable() && (int) $f->available_seats >= $passengers)
            ->values();

        return view('flights.search', [
            'flights' => $flights,
            'origin' => $origin,
            'destination' => $destination,
            'data' => $data,
            'passengers' => $passengers,
            'sort' => $sort,
        ]);
    }
}
