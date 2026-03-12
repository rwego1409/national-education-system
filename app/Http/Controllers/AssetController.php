<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\School;
use App\Models\User;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssetController extends Controller
{
    /**
     * Display a listing of assets.
     */
    public function index(Request $request)
    {
        $query = Asset::with(['school', 'ward', 'district', 'region', 'assignedTo'])
            ->byUserHierarchy();

        // Apply filters
        if ($request->filled('school_id')) {
            $query->where('school_id', $request->school_id);
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('region_id')) {
            $query->where('region_id', $request->region_id);
        }
        if ($request->filled('district_id')) {
            $query->where('district_id', $request->district_id);
        }
        if ($request->filled('ward_id')) {
            $query->where('ward_id', $request->ward_id);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();

        // Get filter options using hierarchical scope
        $schools = School::byUserHierarchy()->orderBy('name')->get();
        $categories = Asset::select('category')->distinct()->byUserHierarchy()->orderBy('category')->pluck('category');
        $conditions = ['new', 'excellent', 'good', 'fair', 'poor', 'broken'];
        $statuses = ['in_use', 'available', 'under_repair', 'condemned', 'lost', 'disposed'];
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];

        return view('assets.index', compact('assets', 'schools', 'categories', 'conditions', 'statuses', 'regions', 'districts', 'wards'));
    }

    /**
     * Show the form for creating a new asset.
     */
    public function create()
    {
        $schools = School::byUserHierarchy()->orderBy('name')->get();
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];
        $users = User::whereHas('scope', function ($q) {
            $user = Auth::user();
            if (!$user->hasRole('super_admin')) {
                $scope = $user->scope;
                if ($scope) {
                    if ($scope->school_id) {
                        $q->where('school_id', $scope->school_id);
                    } elseif ($scope->ward_id) {
                        $q->where('ward_id', $scope->ward_id);
                    } elseif ($scope->district_id) {
                        $q->where('district_id', $scope->district_id);
                    } elseif ($scope->region_id) {
                        $q->where('region_id', $scope->region_id);
                    }
                }
            }
        })->orderBy('name')->get();

        // Get infrastructure items for the user's scope
        $infrastructure = \App\Models\InfrastructureItem::byUserHierarchy()
            ->with('school')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('assets.create', compact('schools', 'regions', 'districts', 'wards', 'users', 'infrastructure'));
    }

    /**
     * Store a newly created asset in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_code' => 'required|string|unique:assets,asset_code',
            'school_id' => 'required|exists:schools,id',
            'infrastructure_id' => 'nullable|exists:infrastructure_items,id',
            'category' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'condition' => 'required|in:new,excellent,good,fair,poor,broken',
            'status' => 'required|in:in_use,available,under_repair,condemned,lost,disposed',
            'quantity' => 'required|integer|min:1',
            'unit_value' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'assigned_to_user_id' => 'nullable|exists:users,id',
            'location_description' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'supplier' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        // Get school's hierarchical data
        $school = School::with(['ward.district.region'])->findOrFail($validated['school_id']);
        
        // Verify user can access this school
        if (!Auth::user()->hasRole('super_admin') && !Auth::user()->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $validated['ward_id'] = $school->ward_id;
        $validated['district_id'] = $school->ward?->district_id;
        $validated['region_id'] = $school->ward?->district?->region_id;
        $validated['created_by'] = Auth::id();

        Asset::create($validated);

        return redirect()->route('assets.index')->with('success', 'Asset created successfully.');
    }

    /**
     * Display the specified asset.
     */
    public function show(Asset $asset)
    {
        // Verify access
        $asset->load(['school.ward.district.region', 'infrastructure', 'assignedTo', 'creator', 'updater']);
        
        if (!Auth::user()->hasRole('super_admin') && !Auth::user()->canAccessResource(
            resourceRegionId: $asset->region_id,
            resourceDistrictId: $asset->district_id,
            resourceWardId: $asset->ward_id,
            resourceSchoolId: $asset->school_id
        )) {
            abort(403);
        }

        return view('assets.show', compact('asset'));
    }

    /**
     * Show the form for editing the specified asset.
     */
    public function edit(Asset $asset)
    {
        // Verify access
        $asset->load(['school.ward.district.region']);
        
        if (!Auth::user()->hasRole('super_admin') && !Auth::user()->canAccessResource(
            resourceRegionId: $asset->region_id,
            resourceDistrictId: $asset->district_id,
            resourceWardId: $asset->ward_id,
            resourceSchoolId: $asset->school_id
        )) {
            abort(403);
        }

        $schools = School::byUserHierarchy()->orderBy('name')->get();
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];
        $users = User::whereHas('scope', function ($q) use ($asset) {
            $q->where('school_id', $asset->school_id);
        })->orderBy('name')->get();

        // Get infrastructure items for the user's scope
        $infrastructure = \App\Models\InfrastructureItem::byUserHierarchy()
            ->with('school')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return view('assets.edit', compact('asset', 'schools', 'regions', 'districts', 'wards', 'users', 'infrastructure'));
    }

    /**
     * Update the specified asset in storage.
     */
    public function update(Request $request, Asset $asset)
    {
        // Verify access
        if (!Auth::user()->hasRole('super_admin') && !Auth::user()->canAccessResource(
            resourceRegionId: $asset->region_id,
            resourceDistrictId: $asset->district_id,
            resourceWardId: $asset->ward_id,
            resourceSchoolId: $asset->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'asset_code' => 'required|string|unique:assets,asset_code,' . $asset->id,
            'school_id' => 'required|exists:schools,id',
            'category' => 'required|string|max:255',
            'sub_category' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'brand' => 'nullable|string|max:255',
            'model' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'condition' => 'required|in:new,excellent,good,fair,poor,broken',
            'status' => 'required|in:in_use,available,under_repair,condemned,lost,disposed',
            'quantity' => 'required|integer|min:1',
            'unit_value' => 'nullable|numeric|min:0',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'assigned_to_user_id' => 'nullable|exists:users,id',
            'location_description' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'supplier' => 'nullable|string|max:255',
            'invoice_number' => 'nullable|string|max:255',
        ]);

        // Get school's hierarchical data if school changed
        if ($validated['school_id'] != $asset->school_id) {
            $school = School::with(['ward.district.region'])->findOrFail($validated['school_id']);
            $validated['ward_id'] = $school->ward_id;
            $validated['district_id'] = $school->ward?->district_id;
            $validated['region_id'] = $school->ward?->district?->region_id;
        }

        $validated['updated_by'] = Auth::id();

        $asset->update($validated);

        return redirect()->route('assets.index')->with('success', 'Asset updated successfully.');
    }

    /**
     * Remove the specified asset from storage.
     */
    public function destroy(Asset $asset)
    {
        // Verify access
        if (!Auth::user()->hasRole('super_admin') && !Auth::user()->canAccessResource(
            resourceRegionId: $asset->region_id,
            resourceDistrictId: $asset->district_id,
            resourceWardId: $asset->ward_id,
            resourceSchoolId: $asset->school_id
        )) {
            abort(403);
        }

        $asset->delete();

        return redirect()->route('assets.index')->with('success', 'Asset deleted successfully.');
    }
}

