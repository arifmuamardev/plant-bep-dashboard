<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Location::query();

        if ($status === 'trash') {
            $query = $query->onlyTrashed();
        }

        $locations = $query->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalLocations = Location::count();

        return view('management.locations.index', compact('locations', 'search', 'totalLocations', 'status'));
    }

    public function create()
    {
        return view('management.locations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
        ]);

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', __('app.locations.save_success'));
    }

    public function show(Location $location)
    {
        // Load relationships: plants, experiments, and weather logs
        $activePlants = $location->plants()->latest()->get();
        $experiments = $location->experiments()->latest()->get();
        $weatherLogs = $location->weatherLogs()->latest()->limit(10)->get();
        $latestWeather = $weatherLogs->first();

        return view('management.locations.show', compact('location', 'activePlants', 'experiments', 'weatherLogs', 'latestWeather'));
    }

    public function edit(Location $location)
    {
        return view('management.locations.edit', compact('location'));
    }

    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'nullable|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string',
        ]);

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', __('app.locations.update_success'));
    }

    public function destroy(Location $location)
    {
        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', __('app.locations.delete_success'));
    }

    public function restore($id)
    {
        $location = Location::onlyTrashed()->findOrFail($id);
        $location->restore();

        return redirect()->route('locations.index')
            ->with('success', 'Data lokasi berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $location = Location::onlyTrashed()->findOrFail($id);
        $location->forceDelete();

        return redirect()->route('locations.index', ['status' => 'trash'])
            ->with('success', 'Data lokasi berhasil dihapus secara permanen.');
    }
}
