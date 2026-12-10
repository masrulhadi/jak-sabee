<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flight;
use App\Models\FlightSeat;
use App\Models\Airport;
use App\Models\Airline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;

class FlightController extends Controller
{
    public function index(Request $request)
    {
        $query = Flight::query()->with(['airline', 'originAirport', 'destinationAirport']);

        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('flight_number', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            });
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
            'arrival_time' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:60'],
        ]);

        $this->validateArrivalAfterDeparture($request, $validated);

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
                ->with('success', 'Jadwal penerbangan berhasil ditambahkan.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan jadwal: ' . $e->getMessage());
        }
    }

    public function show(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport', 'seats.passenger']);

        $seatMap = $flight->seats->groupBy(fn ($s) => $s->row())
            ->sortKeys()
            ->map(fn ($row) => $row->keyBy(fn ($s) => $s->column()));

        return view('admin.flights.show', compact('flight', 'seatMap'));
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
            'arrival_time' => ['required', 'date'],
            'price' => ['required', 'numeric', 'min:0'],
            'total_seats' => ['required', 'integer', 'min:1', 'max:60'],
            // Fase 1: delay opsional. Kosongkan untuk menghapus delay.
            'etd' => ['nullable', 'date'],
            'eta' => ['nullable', 'date', 'after:etd'],
            'delay_code' => ['nullable', 'integer', 'in:' . implode(',', array_keys(Flight::DELAY_CODES))],
        ], [
            'eta.after' => 'Perkiraan tiba (ETA) harus setelah perkiraan berangkat (ETD).',
            'delay_code.in' => 'Kode alasan delay tidak dikenal.',
        ]);

        $this->validateArrivalAfterDeparture($request, $validated);
        $this->validateDelay($validated);

        $hasPaidBookings = $flight->bookings()->where('status', 'paid')->exists();

        DB::beginTransaction();
        try {
            $flight->update([
                'flight_number' => $validated['flight_number'],
                'airline_id' => $validated['airline_id'],
                'origin_airport_id' => $validated['origin_airport_id'],
                'destination_airport_id' => $validated['destination_airport_id'],
                'departure_time' => $validated['departure_time'],
                'arrival_time' => $validated['arrival_time'],
                'etd' => $validated['etd'] ?? null,
                'eta' => $validated['eta'] ?? null,
                'delay_code' => $validated['delay_code'] ?? null,
                'price' => $validated['price'],
                'total_seats' => $validated['total_seats'],
            ]);

            // Jangan pernah menghapus kursi yang sudah terjual/lunas.
            if (! $hasPaidBookings && $flight->seats()->count() !== (int) $validated['total_seats']) {
                $flight->seats()->delete();
                $this->generateSeats($flight, (int) $validated['total_seats']);
            }

            DB::commit();

            $message = 'Jadwal penerbangan berhasil diperbarui.';
            if ($hasPaidBookings) {
                $message .= ' Jumlah kursi tidak diubah karena sudah ada tiket terjual.';
            }

            return redirect()->route('admin.flights.index')->with('success', $message);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memperbarui jadwal: ' . $e->getMessage());
        }
    }

    public function destroy(Flight $flight)
    {
        if ($flight->bookings()->where('status', 'paid')->exists()) {
            return back()->with('error', 'Penerbangan tidak bisa dihapus karena sudah memiliki tiket terjual.');
        }

        DB::beginTransaction();
        try {
            $flight->seats()->delete();
            $flight->delete();
            DB::commit();

            return redirect()->route('admin.flights.index')
                ->with('success', 'Jadwal penerbangan dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus jadwal: ' . $e->getMessage());
        }
    }

    /**
     * Manifest penumpang: daftar penumpang per kursi untuk penerbangan ini.
     */
    public function manifest(Flight $flight)
    {
        $flight->load(['airline', 'originAirport', 'destinationAirport']);

        $passengers = $flight->bookings()
            ->with(['user', 'passengers.flightSeat', 'payment'])
            ->orderBy('created_at')
            ->get();

        return view('admin.flights.manifest', compact('flight', 'passengers'));
    }

    /**
     * Ubah status penerbangan (backend-only, dipakai admin/API).
     * Transisi divalidasi di model, bukan di sini.
     */
    public function updateStatus(Request $request, Flight $flight)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:' . implode(',', Flight::STATUSES)],
        ]);

        try {
            $flight->transitionTo($validated['status']);
        } catch (\InvalidArgumentException $e) {
            if ($request->wantsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()->with('error', $e->getMessage());
        }

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Status diperbarui.',
                'status' => $flight->fresh()->status,
            ]);
        }

        return back()->with('success', 'Status penerbangan diperbarui menjadi ' . $validated['status'] . '.');
    }

    /**
     * Validasi arrival secara NYATA (menggunakan zona bandara), bukan
     * perbandingan string. Penerbangan lintas zona/tengah malam tetap valid.
     */
    private function validateArrivalAfterDeparture(Request $request, array $validated): void
    {
        $origin = Airport::find($validated['origin_airport_id']);
        $destination = Airport::find($validated['destination_airport_id']);

        if (! $origin || ! $destination) {
            return;
        }

        $depUtc = \Carbon\Carbon::parse($validated['departure_time'], $origin->zone())->setTimezone('UTC');
        $arrUtc = \Carbon\Carbon::parse($validated['arrival_time'], $destination->zone())->setTimezone('UTC');

        if ($arrUtc->lessThanOrEqualTo($depUtc)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'arrival_time' => 'Waktu tiba harus setelah waktu berangkat (memperhitungkan zona waktu bandara).',
            ]);
        }
    }

    /**
     * Validasi aturan delay (Fase 1):
     * - ETD boleh kosong. Bila ada dan mundur dari jadwal, kode alasan WAJIB.
     * - Kode alasan tanpa ETD tidak bermakna, jadi ditolak.
     * - ETA harus setelah ETD (atau jadwal bila ETD kosong).
     *
     * Perbandingan memakai jam dinding lokal bandara (sama seperti jadwal).
     */
    private function validateDelay(array $validated): void
    {
        $etd = $validated['etd'] ?? null;
        $eta = $validated['eta'] ?? null;
        $code = $validated['delay_code'] ?? null;
        $departure = $validated['departure_time'];

        if ($code !== null && $etd === null) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'delay_code' => 'Kode alasan delay hanya boleh diisi bila ETD diperbarui.',
            ]);
        }

        // ETD mundur dari jadwal -> kode alasan wajib.
        if ($etd !== null && \Carbon\Carbon::parse($etd)->greaterThan(\Carbon\Carbon::parse($departure))) {
            if ($code === null) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'delay_code' => 'Kode alasan delay wajib diisi bila ETD lebih lambat dari jadwal keberangkatan.',
                ]);
            }
        }

        // ETA harus setelah ETD (atau setelah jadwal bila ETD dipakai).
        if ($eta !== null) {
            $base = \Carbon\Carbon::parse($etd ?? $departure);

            if (\Carbon\Carbon::parse($eta)->lessThanOrEqualTo($base)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'eta' => 'Perkiraan tiba (ETA) harus setelah perkiraan berangkat (ETD).',
                ]);
            }
        }
    }

    /**
     * Buat kursi otomatis sejumlah $total (maks 60, format 1A..10F).
     */
    private function generateSeats(Flight $flight, int $total): void
    {
        $total = max(1, min(60, $total));
        $columns = ['A', 'B', 'C', 'D', 'E', 'F'];
        $now = now();

        $candidates = [];
        for ($row = 1; $row <= 10; $row++) {
            foreach ($columns as $col) {
                $candidates[] = $row . $col;
            }
        }

        $seats = [];
        foreach (array_slice($candidates, 0, $total) as $ie) {
            $seats[] = [
                'flight_id' => $flight->id,
                'seat_number' => $ie,
                'seat_class' => 'economy',
                'status' => FlightSeat::STATUS_AVAILABLE,
                'locked_until' => null,
                'locked_by' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        FlightSeat::insert($seats);
    }
}
