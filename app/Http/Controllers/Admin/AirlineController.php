<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Airline;
use Illuminate\Http\Request;

class AirlineController extends Controller
{
    public function index(Request $request)
    {
        $query = Airline::query();

        // Search filter
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
        }

        // Pagination
        $perPage = $request->get('per_page', 15);
        $airlines = $query->paginate($perPage);

        if ($request->wantsJson()) {
            return response()->json($airlines);
        }

        return view('admin.airlines.index', compact('airlines'));
    }

    public function create()
    {
        return view('admin.airlines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:2', 'unique:airlines,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        Airline::create($validated);

        return redirect()->route('admin.airlines.index')
            ->with('success', 'Airline created successfully.');
    }

    public function show(Airline $airline)
    {
        return view('admin.airlines.show', compact('airline'));
    }

    public function edit(Airline $airline)
    {
        return view('admin.airlines.edit', compact('airline'));
    }

    public function update(Request $request, Airline $airline)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:2'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $airline->update($validated);

        return redirect()->route('admin.airlines.index')
            ->with('success', 'Airline updated successfully.');
    }

    public function destroy(Airline $airline)
    {
        $airline->delete();

        return redirect()->route('admin.airlines.index')
            ->with('success', 'Airline deleted successfully.');
    }
}
