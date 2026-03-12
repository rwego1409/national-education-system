<?php

namespace App\Http\Controllers;

use App\Models\District;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DistrictController extends Controller
{
    private function getDistrictsQuery()
    {
        $user = Auth::user();
        $query = District::query();

        if ($user->hasRole('aem') && $user->scope?->region_id) {
            $query->where('region_id', $user->scope->region_id);
        }

        return $query;
    }

    public function index()
    {
        $districts = $this->getDistrictsQuery()
            ->withCount(['schools', 'wards'])
            ->paginate(15);
        return view('districts.index', ['districts' => $districts]);
    }

    public function create()
    {
        $user = Auth::user();
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        
        return view('districts.create', compact('regions'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:districts',
            'region_id' => 'required|exists:regions,id',
            'description' => 'nullable|string',
        ]);

        // Verify user has access to the region they're assigning
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(resourceRegionId: $validated['region_id'])) {
            abort(403);
        }

        District::create($validated);

        return redirect()->route('districts.index')->with('success', 'District created successfully.');
    }

    public function show(District $district)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(resourceRegionId: $district->region_id, resourceDistrictId: $district->id)) {
            abort(403);
        }

        $district->load(['schools' => fn($q) => $q->withCount('users'), 'wards', 'region']);
        return view('districts.show', compact('district'));
    }

    public function edit(District $district)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(resourceRegionId: $district->region_id, resourceDistrictId: $district->id)) {
            abort(403);
        }

        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        return view('districts.edit', compact('district', 'regions'));
    }

    public function update(Request $request, District $district)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(resourceRegionId: $district->region_id, resourceDistrictId: $district->id)) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:districts,code,' . $district->id,
            'region_id' => 'required|exists:regions,id',
            'description' => 'nullable|string',
        ]);

        $district->update($validated);

        return redirect()->route('districts.show', $district)->with('success', 'District updated successfully.');
    }

    public function destroy(District $district)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $district->delete();
        return redirect()->route('districts.index')->with('success', 'District deleted successfully.');
    }
}
