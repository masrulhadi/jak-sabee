<?php

namespace App\Http\Controllers;

use App\Models\Airport;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Services\BookingService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class FlightController extends Controller
{
    public function __construct(private BookingService $bookings) {}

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
            'passengers' => ['nullable', 'integer', 'min:1', 'max:'.BookingService::MAX_SEATS_PER_BOOKING],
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
            .'where flight_seats.flight_id = flights.id '
            .'and (flight_seats.status = ? or (flight_seats.status = ? and (flight_seats.locked_until is null or flight_seats.locked_until <= ?)))';

        $baseQuery = Flight::with(['airline', 'originAirport', 'destinationAirport'])
            ->select('flights.*')
            ->selectRaw("({$seatableSql}) as available_seats", [
                FlightSeat::STATUS_AVAILABLE,
                FlightSeat::STATUS_LOCKED,
                $now,
            ])
            ->where('origin_airport_id', $origin->id)
            ->where('destination_airport_id', $destination->id)
            ->sellable();

        $flights = (clone $baseQuery)
            ->whereDate('departure_time', $data['date'])
            ->orderBy($sort === 'price' ? 'price' : 'departure_time', 'asc')
            ->get()
            // Filter penjualan masih buka (departure_time = waktu lokal bandara)
            // dan kursi cukup untuk jumlah penumpang.
            ->filter(fn (Flight $f) => $f->isSellable() && $f->available_seats >= $passengers)
            ->values();

        // Cari tahu kenapa hasil kosong, supaya pesan dan saran yang tampil
        // sesuai penyebabnya (bukan selalu "30 menit terakhir").
        $emptyReason = null;
        $alternativeDates = collect();
        $popularRoutes = collect();

        if ($flights->isEmpty()) {
            $routeQuery = Flight::where('origin_airport_id', $origin->id)
                ->where('destination_airport_id', $destination->id);

            if (! (clone $routeQuery)->exists()) {
                // Rute ini belum ada di data demo sama sekali.
                $emptyReason = 'route';
                $popularRoutes = $this->popularRoutes();
            } elseif ((clone $routeQuery)->whereDate('departure_time', $data['date'])->doesntExist()) {
                // Rute ada, tetapi tidak ada jadwal pada tanggal yang dipilih.
                $emptyReason = 'date';
            } elseif ((clone $routeQuery)
                ->where('status', Flight::STATUS_SCHEDULED)
                ->whereDate('departure_time', $data['date'])
                ->doesntExist()) {
                // Jadwal ada, tetapi statusnya bukan scheduled (mis. dibatalkan).
                $emptyReason = 'not_scheduled';
            } else {
                // Jadwal masih scheduled, jadi penyebabnya batas waktu penjualan
                // atau kursi yang tersisa kurang untuk jumlah penumpang.
                $candidates = (clone $baseQuery)
                    ->whereDate('departure_time', $data['date'])
                    ->get();

                $emptyReason = $candidates->contains(fn (Flight $f) => $f->isSellable())
                    ? 'seats'
                    : 'cutoff';
            }

            if (in_array($emptyReason, ['date', 'seats', 'not_scheduled'], true)) {
                $alternativeDates = $this->alternativeDates(
                    $baseQuery,
                    Carbon::parse($data['date']),
                    $passengers
                );
            }
        }

        return view('flights.search', [
            'flights' => $flights,
            'origin' => $origin,
            'destination' => $destination,
            'data' => $data,
            'passengers' => $passengers,
            'sort' => $sort,
            'emptyReason' => $emptyReason,
            'alternativeDates' => $alternativeDates,
            'popularRoutes' => $popularRoutes,
        ]);
    }

    /**
     * Tanggal terdekat yang masih punya kursi cukup untuk rute yang sama.
     *
     * @param  Builder<Flight>  $baseQuery
     * @return Collection<int, array{date: string, price: int}>
     */
    private function alternativeDates(Builder $baseQuery, Carbon $selectedDate, int $passengers): Collection
    {
        return (clone $baseQuery)
            ->whereDate('departure_time', '>=', $selectedDate->copy()->subDays(3)->toDateString())
            ->whereDate('departure_time', '<=', $selectedDate->copy()->addDays(7)->toDateString())
            ->whereDate('departure_time', '!=', $selectedDate->toDateString())
            ->orderBy('departure_time')
            ->get()
            ->filter(fn (Flight $f) => $f->isSellable() && $f->available_seats >= $passengers)
            ->groupBy(fn (Flight $f) => Carbon::parse($f->departure_time)->toDateString())
            ->map(fn (Collection $group, string $date) => [
                'date' => $date,
                'price' => (int) $group->min('price'),
            ])
            ->take(4)
            ->values();
    }

    /**
     * Rute yang punya jadwal terdekat, dipakai sebagai saran saat rute
     * yang dicari belum tersedia di data demo.
     *
     * @return Collection<int, Flight>
     */
    private function popularRoutes(): Collection
    {
        return Flight::with(['originAirport', 'destinationAirport'])
            ->select('origin_airport_id', 'destination_airport_id')
            ->selectRaw('MIN(departure_time) as next_departure')
            ->where('status', Flight::STATUS_SCHEDULED)
            ->whereDate('departure_time', '>=', now()->addDay()->toDateString())
            ->whereDate('departure_time', '<=', now()->addDays(7)->toDateString())
            ->groupBy('origin_airport_id', 'destination_airport_id')
            ->orderBy('next_departure')
            ->limit(8)
            ->get();
    }
}
