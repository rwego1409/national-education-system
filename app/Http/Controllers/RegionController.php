<?php

namespace App\Http\Controllers;

use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegionController extends Controller
{
    public function index()
    {
        $regions = Region::withCount(['districts', 'schools'])->paginate(15);
        return view('regions.index', ['regions' => $regions]);
    }

    public function create()
    {
        return view('regions.create');
    }

    public function store(Request $request)
    {
        // Double-check authorization (route middleware also protects)
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:regions',
            'code' => 'required|string|max:10|unique:regions',
            'description' => 'nullable|string',
        ]);

        Region::create($validated);

        return redirect()->route('regions.index')->with('success', 'Region created successfully.');
    }

    public function show(Region $region)
    {
        // Double-check authorization
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $region->load(['districts' => fn($q) => $q->withCount('schools'), 'schools']);
        return view('regions.show', ['region' => $region]);
    }

    public function edit(Region $region)
    {
        // Double-check authorization
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        return view('regions.edit', ['region' => $region]);
    }

    public function update(Request $request, Region $region)
    {
        // Double-check authorization
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:regions,name,' . $region->id,
            'code' => 'required|string|max:10|unique:regions,code,' . $region->id,
            'description' => 'nullable|string',
        ]);

        $region->update($validated);

        return redirect()->route('regions.show', $region)->with('success', 'Region updated successfully.');
    }

    public function destroy(Region $region)
    {
        // Double-check authorization
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $region->delete();
        return redirect()->route('regions.index')->with('success', 'Region deleted successfully.');
    }
}
