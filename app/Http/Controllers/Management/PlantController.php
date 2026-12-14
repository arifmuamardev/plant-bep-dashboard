<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Plant;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $query = Plant::with('location');

        if ($status === 'trash') {
            $query = $query->onlyTrashed();
        }

        $plants = $query->when($search, function ($query, $search) {
                $query->where('species', 'like', "%{$search}%")
                      ->orWhere('position', 'like', "%{$search}%")
                      ->orWhere('electrode_position', 'like', "%{$search}%")
                      ->orWhere('condition', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalPlants = Plant::count();

        return view('management.plants.index', compact('plants', 'search', 'totalPlants', 'status'));
    }

    public function create()
    {
        $locations = \App\Models\Location::all();
        return view('management.plants.create', compact('locations'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'species' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'condition' => 'required|in:excellent,good,fair,poor',
            'electrode_position' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
        ]);

        Plant::create($validated);

        return redirect()->route('plants.index')
            ->with('success', 'Data tanaman berhasil ditambahkan.');
    }

    public function show(Plant $plant)
    {
        $plant->load(['historyLogs' => function ($q) {
            $q->orderBy('logged_at', 'desc')->orderBy('id', 'desc');
        }, 'location']);
        
        return view('management.plants.show', compact('plant'));
    }

    public function edit(Plant $plant)
    {
        $locations = \App\Models\Location::all();
        return view('management.plants.edit', compact('plant', 'locations'));
    }

    public function update(Request $request, Plant $plant)
    {
        $validated = $request->validate([
            'species' => 'required|string|max:255',
            'age' => 'nullable|integer|min:0',
            'condition' => 'required|in:excellent,good,fair,poor',
            'electrode_position' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'location_id' => 'nullable|exists:locations,id',
        ]);

        $plant->update($validated);

        return redirect()->route('plants.index')
            ->with('success', 'Data tanaman berhasil diperbarui.');
    }

    public function destroy(Plant $plant)
    {
        $plant->delete();

        return redirect()->route('plants.index')
            ->with('success', 'Data tanaman berhasil dihapus.');
    }

    public function restore($id)
    {
        $plant = Plant::onlyTrashed()->findOrFail($id);
        $plant->restore();

        return redirect()->route('plants.index')
            ->with('success', 'Data tanaman berhasil dipulihkan.');
    }

    public function forceDelete($id)
    {
        $plant = Plant::onlyTrashed()->findOrFail($id);
        $plant->forceDelete();

        return redirect()->route('plants.index', ['status' => 'trash'])
            ->with('success', 'Data tanaman berhasil dihapus secara permanen.');
    }
}
