<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\AlertRule;
use Illuminate\Http\Request;

class AlertRuleController extends Controller
{
    public function index()
    {
        $rules = AlertRule::orderBy('name')->get();
        return view('management.alert_rules.index', compact('rules'));
    }

    public function create()
    {
        return view('management.alert_rules.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sensor_type' => 'required|in:temperature,humidity,light_lux',
            'operator' => 'required|in:>,<,>=,<=',
            'threshold' => 'required|numeric',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : true;

        AlertRule::create($validated);

        return redirect()->route('management.alert-rules.index')
            ->with('success', 'Aturan peringatan berhasil ditambahkan.');
    }

    public function edit(AlertRule $alertRule)
    {
        return view('management.alert_rules.edit', compact('alertRule'));
    }

    public function update(Request $request, AlertRule $alertRule)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'sensor_type' => 'required|in:temperature,humidity,light_lux',
            'operator' => 'required|in:>,<,>=,<=',
            'threshold' => 'required|numeric',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active') ? (bool) $request->input('is_active') : false;

        $alertRule->update($validated);

        return redirect()->route('management.alert-rules.index')
            ->with('success', 'Aturan peringatan berhasil diperbarui.');
    }

    public function toggleActive($id)
    {
        $rule = AlertRule::findOrFail($id);
        $rule->is_active = !$rule->is_active;
        $rule->save();

        $status = $rule->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return redirect()->route('management.alert-rules.index')
            ->with('success', "Aturan \"{$rule->name}\" berhasil {$status}.");
    }

    public function destroy(AlertRule $alertRule)
    {
        $alertRule->delete();

        return redirect()->route('management.alert-rules.index')
            ->with('success', 'Aturan peringatan berhasil dihapus.');
    }
}
