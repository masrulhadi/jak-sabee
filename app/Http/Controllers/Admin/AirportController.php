<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airport;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AirportController extends Controller
{
    /** Zona waktu yang boleh dipilih admin (WIB / WITA / WIT). */
    private const ZONES = [
        Airport::TZ_WIB,
        Airport::TZ_WITA,
        Airport::TZ_WIT,
    ];

    public function index(Request $request)
    {
        $query = Airport::query();

        // Search filter
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $airports = $query->paginate($perPage);

        if ($request->wantsJson()) {
            return response()->json($airports);
        }

        return view('admin.airports.index', compact('airports'));
    }

    public function create()
    {
        return view('admin.airports.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:3', 'unique:airports,code'],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', Rule::in(self::ZONES)],
        ], [
            'timezone.in' => 'Zona waktu harus salah satu dari: WIB, WITA, atau WIT.',
        ]);

        // Bandara baru tanpa zona waktu default WIB (perilaku lama dipertahankan),
        // tetapi admin sekarang bisa memilih WITA/WIT agar durasi tetap akurat.
        $validated['timezone'] = $validated['timezone'] ?? Airport::TZ_WIB;

        Airport::create($validated);

        return redirect()->route('admin.airports.index')
            ->with('success', 'Airports created successfully.');
    }

    public function show(Airport $airport)
    {
        return view('admin.airports.show', compact('airport'));
    }

    public function edit(Airport $airport)
    {
        return view('admin.airports.edit', compact('airport'));
    }

    public function update(Request $request, Airport $airport)
    {
        $validated = $request->validate([
            // Kode boleh sama dengan dirinya sendiri; harus unik terhadap lainnya.
            'code' => ['required', 'string', 'size:3', Rule::unique('airports', 'code')->ignore($airport->id)],
            'name' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:255'],
            'timezone' => ['nullable', 'string', Rule::in(self::ZONES)],
        ], [
            'timezone.in' => 'Zona waktu harus salah satu dari: WIB, WITA, atau WIT.',
        ]);

        if (array_key_exists('timezone', $validated)) {
            $validated['timezone'] = $validated['timezone'] ?: $airport->timezone;
        }

        $airport->update($validated);

        return redirect()->route('admin.airports.index')
            ->with('success', 'Airports updated successfully.');
    }

    public function destroy(Airport $airport)
    {
        // Bandara yang masih dipakai jadwal penerbangan tidak boleh dihapus:
        // foreign key memakai RESTRICT, jadi tanpa cek ini akan error 500.
        $inUse = $airport->departingFlights()->exists()
            || $airport->arrivingFlights()->exists();

        if ($inUse) {
            return back()->with('error', 'Bandara tidak bisa dihapus karena masih dipakai oleh jadwal penerbangan.');
        }

        $airport->delete();

        return redirect()->route('admin.airports.index')
            ->with('success', 'Airports deleted successfully.');
    }
}
