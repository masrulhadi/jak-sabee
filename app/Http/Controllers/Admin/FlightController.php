<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\Airport;
use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::query()->with(['airline', 'originAirport', 'destinationAirport']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where('flight_number', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%");
        }

        $flights = $query->latest()->paginate($request->get('per_page', 15));

        if ($request->wantsJson()) {
            return response()->json($flights);
        }

        return view('admin.flights.index', compact('flights'));
    }

    public function create()
    {
        $airports = Airport::orderBy('city')->get();
        $airlines = Airline::orderBy('name')->get();
        return view('admin.flights.create', compact('airports', 'airlines'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'flight_number' => ['required', 'string', 'unique:flights,flight_number'],
            'airline_id' => ['required', 'exists:airlines,id'],
            'origin_airport_id' => ['required', 'exists:airports,id'],
            'destination_airport_id' => ['required', 'exists:airports,id', 'different:origin_airport_id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        DB::beginTransaction();
        try {
            $flight = Flight::create([
                'flight_number' => $validated['flight_number'],
                'airline_id' => $validated['airline_id'],
                'origin_airport_id' => $validated['origin_airport_id'],
                'destination_airport_id' => $validated['destination_airport_id'],
                'departure_time' => $validated['departure_time'],
                'arrival_time' => $validated['arrival_time'],
                'price' => $validated['price'],
                'total_seats' => $validated['total_seats'],
                'status' => 'scheduled',
            ]);

            $this->generateSeats($flight, (int) $validated['total_seats']);

            DB::commit();

            return redirect()->route('admin.flights.index')
                ->with('success', 'Jadwal penerbangan dan kursi berhasil dibuat.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal membuat jadwal: ' . $e->getMessage());
        }
    }

    public function show(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);
        return view('admin.flights.show', compact('flight'));
    }

    public function edit(Flight $flight)
    {
        $airports = Airport::orderBy('city')->get();
        $airlines = Airline::orderBy('name')->get();
        return view('admin.flights.edit', compact('flight', 'airports', 'airlines'));
    }

    public function update(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'flight_number' => ['required', 'string', 'unique:flights,flight_number,' . $flight->id],
            'airline_id' => ['required', 'exists:airlines,id'],
            'origin_airport_id' => ['required', 'exists:airports,id'],
            'destination_airport_id' => ['required', 'exists:airports,id', 'different:origin_airport_id'],
            'departure_time' => ['required', 'date'],
            'arrival_time' => ['required', 'date', 'after:departure_time'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        DB::beginTransaction();
        try {
            $flight->update([
                'flight_number' => $validated['flight_number'],
                'airline_id' => $validated['airline_id'],
                'origin_airport_id' => $validated['origin_airport_id'],
                'destination_airport_id' => $validated['destination_airport_id'],
                'departure_time' => $validated['departure_time'],
                'arrival_time' => $validated['arrival_time'],
                'price' => $validated['price'],
                'total_seats' => $validated['total_seats'],
            ]);

            // Reset kursi hanya jika jumlah berubah atau kursi belum ada
            if ($flight->seats()->count() !== (int) $validated['total_seats']) {
                $flight->seats()->delete();
                $this->generateSeats($flight, (int) $validated['total_seats']);
            }

            DB::commit();

            return redirect()->route('admin.flights.index')
                ->with('success', 'Jadwal penerbangan berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui jadwal: ' . $e->getMessage());
        }
    }

    public function destroy(Flight $flight)
    {
        if ($flight->bookings()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus jadwal yang sudah memiliki booking.');
        }

        $flight->delete();

        return redirect()->route('admin.flights.index')
            ->with('success', 'Jadwal penerbangan berhasil dihapus.');
    }

    public function manifest(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);

        $seats = $flight->seats()
            ->with('passenger')
            ->orderBy('id')
            ->get()
            ->map(fn ($seat) => [
                'seat_number' => $seat->seat_number,
                'seat_class' => $seat->seat_class,
                'status' => $seat->status,
                'passenger_name' => $seat->passenger?->full_name,
                'nik' => $seat->passenger?->nik,
            ]);

        return view('admin.flights.manifest', compact('flight', 'seats'));
    }

    /**
     * Generate kursi 1A–10F sesuai kapasitas (maks 60).
     */
    private function generateSeats(Flight $flight, int $totalSeats): void
    {
        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];
        $now = now();
        $seats = [];

        for ($row = 1; $row <= 10; $row++) {
            foreach ($columns as $col) {
                $seats[] = [
                    'flight_id' => $flight->id,
                    'seat_number' => $row . $col,
                    'seat_class' => 'economy',
                    'status' => 'available',
                    'locked_until' => null,
                    'locked_by' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        $seats = array_slice($seats, 0, max(1, min(60, $totalSeats)));
        FlightSeat::insert($seats);
    }
}
