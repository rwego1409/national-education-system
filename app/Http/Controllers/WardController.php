<?php

namespace App\Http\Controllers;

use App\Models\Ward;
use App\Models\District;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WardController extends Controller
{
    private function getWardsQuery()
    {
        $user = Auth::user();
        $query = Ward::query();

        if ($user->hasRole('aet') && $user->scope?->district_id) {
            $query->where('district_id', $user->scope->district_id);
        }

        return $query;
    }

    public function index()
    {
        $wards = $this->getWardsQuery()
            ->with(['district.region'])
            ->withCount('schools')
            ->paginate(15);
        return view('wards.index', compact('wards'));
    }

    public function create()
    {
        $user = Auth::user();
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $districts = $locations['districts'];
        
        return view('wards.create', compact('districts'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:wards',
            'district_id' => 'required|exists:districts,id',
            'description' => 'nullable|string',
        ]);

        // Verify user has access to the district they're assigning
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: District::find($validated['district_id'])?->region_id,
            resourceDistrictId: $validated['district_id']
        )) {
            abort(403);
        }

        Ward::create($validated);

        return redirect()->route('wards.index')->with('success', 'Ward created successfully.');
    }

    public function show(Ward $ward)
    {
        // Verify access
        $user = Auth::user();
        $district = $ward->district;
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $district->region_id,
            resourceDistrictId: $district->id,
            resourceWardId: $ward->id
        )) {
            abort(403);
        }

        $ward->load(['schools', 'district.region']);
        return view('wards.show', compact('ward'));
    }

    public function edit(Ward $ward)
    {
        // Verify access
        $user = Auth::user();
        $district = $ward->district;
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $district->region_id,
            resourceDistrictId: $district->id,
            resourceWardId: $ward->id
        )) {
            abort(403);
        }

        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $districts = $locations['districts'];
        return view('wards.edit', compact('ward', 'districts'));
    }

    public function update(Request $request, Ward $ward)
    {
        // Verify access
        $user = Auth::user();
        $district = $ward->district;
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $district->region_id,
            resourceDistrictId: $district->id,
            resourceWardId: $ward->id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:wards,code,' . $ward->id,
            'district_id' => 'required|exists:districts,id',
            'description' => 'nullable|string',
        ]);

        $ward->update($validated);

        return redirect()->route('wards.show', $ward)->with('success', 'Ward updated successfully.');
    }

    public function destroy(Ward $ward)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $ward->delete();
        return redirect()->route('wards.index')->with('success', 'Ward deleted successfully.');
    }
}
