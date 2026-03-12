<?php

namespace App\Http\Controllers;

use App\Models\InfrastructureItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InfrastructureController extends Controller
{
    public function index(Request $request)
    {
        // Apply hierarchical scoping based on user's role and assigned localities
        $query = InfrastructureItem::with(['school', 'ward', 'district', 'region'])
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

        $infrastructure = $query->orderBy('created_at', 'desc')->paginate(25)->withQueryString();

        // Get filter options
        $schools = \App\Models\School::byUserHierarchy()->orderBy('name')->get();
        
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];
        
        $categories = InfrastructureItem::select('category')
            ->distinct()
            ->byUserHierarchy()
            ->orderBy('category')
            ->pluck('category');
            
        $conditions = ['new', 'good', 'fair', 'poor', 'condemned'];
        $statuses = ['active', 'under_repair', 'condemned', 'decommissioned', 'demolished', 'archived'];

        return view('infrastructure.index', compact('infrastructure', 'schools', 'regions', 'districts', 'wards', 'categories', 'conditions', 'statuses'));
    }

    public function create()
    {
        $user = Auth::user();
        $schools = $user->hasRole('headteacher') && $user->scope?->school_id
            ? \App\Models\School::where('id', $user->scope->school_id)->get()
            : \App\Models\School::byUserHierarchy()->get();
        
        return view('infrastructure.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'item_code' => 'required|unique:infrastructure_items,item_code',
            'school_id' => 'nullable|integer',
            'ward_id' => 'nullable|integer',
            'district_id' => 'nullable|integer',
            'region_id' => 'nullable|integer',
            'category' => 'required|string',
            'sub_category' => 'nullable|string',
            'name' => 'nullable|string',
            'condition' => 'required|in:new,good,fair,poor,condemned',
            'status' => 'required|in:active,under_repair,condemned,decommissioned,demolished,archived',
            'quantity' => 'required|integer|min:1',
            'capacity' => 'nullable|integer',
            'year_built' => 'nullable|integer',
            'last_inspection_at' => 'nullable|date',
            'next_maintenance_due' => 'nullable|date',
            'estimated_value' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
            // Related assets validation
            'assets' => 'nullable|array',
            'assets.*.name' => 'required|string|max:255',
            'assets.*.asset_type' => 'required|string',
            'assets.*.quantity' => 'nullable|integer|min:1',
            'assets.*.condition' => 'nullable|in:excellent,good,fair,poor',
            'assets.*.description' => 'nullable|string',
        ]);

        // Headteachers can only add infrastructure to their own school
        if ($user->hasRole('headteacher')) {
            $validated['school_id'] = $user->scope?->school_id;
            $validated['ward_id'] = $user->scope?->ward_id;
            $validated['district_id'] = $user->scope?->district_id;
            $validated['region_id'] = $user->scope?->region_id;
        }

        // Verify user has access to the infrastructure location
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $validated['region_id'] ?? null,
            resourceDistrictId: $validated['district_id'] ?? null,
            resourceWardId: $validated['ward_id'] ?? null,
            resourceSchoolId: $validated['school_id'] ?? null
        )) {
            abort(403);
        }

        $validated['created_by'] = auth()->id();
        $validated['tenant_id'] = tenant('id');

        // Create infrastructure item
        $infrastructure = InfrastructureItem::create($validated);

        // Create related assets if provided
        if (!empty($request->assets)) {
            $assetCounter = 1;
            foreach ($request->assets as $assetData) {
                \App\Models\Asset::create([
                    'asset_tag' => $infrastructure->item_code . '-A' . str_pad($assetCounter, 3, '0', STR_PAD_LEFT),
                    'name' => $assetData['name'],
                    'asset_type' => $assetData['asset_type'],
                    'description' => $assetData['description'] ?? null,
                    'quantity' => $assetData['quantity'] ?? 1,
                    'condition' => $assetData['condition'] ?? 'good',
                    'status' => 'active',
                    'infrastructure_id' => $infrastructure->id,
                    'school_id' => $infrastructure->school_id,
                    'ward_id' => $infrastructure->ward_id,
                    'district_id' => $infrastructure->district_id,
                    'region_id' => $infrastructure->region_id,
                    'tenant_id' => tenant('id'),
                ]);
                $assetCounter++;
            }
        }

        $message = 'Infrastructure item created successfully.';
        if (!empty($request->assets)) {
            $assetCount = count($request->assets);
            $message .= " {$assetCount} related asset(s) also created.";
        }

        return redirect()->route('infrastructure.index')
            ->with('success', $message);
    }

    public function show($id)
    {
        // Only show infrastructure items within user's hierarchy
        $item = InfrastructureItem::with('assets')->byUserHierarchy()->findOrFail($id);
        return view('infrastructure.show', compact('item'));
    }

    public function edit($id)
    {
        $user = Auth::user();
        // Only edit infrastructure items within user's hierarchy
        $item = InfrastructureItem::byUserHierarchy()->findOrFail($id);

        // Verify user can access this infrastructure item (unless super_admin)
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $item->region_id,
            resourceDistrictId: $item->district_id,
            resourceWardId: $item->ward_id,
            resourceSchoolId: $item->school_id
        )) {
            abort(403);
        }

        $schools = $user->hasRole('headteacher') && $user->scope?->school_id
            ? \App\Models\School::where('id', $user->scope->school_id)->get()
            : \App\Models\School::byUserHierarchy()->get();

        return view('infrastructure.edit', compact('item', 'schools'));
    }

    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $item = InfrastructureItem::findOrFail($id);

        // Verify user can access this infrastructure item
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $item->region_id,
            resourceDistrictId: $item->district_id,
            resourceWardId: $item->ward_id,
            resourceSchoolId: $item->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'category' => 'required|string',
            'sub_category' => 'nullable|string',
            'name' => 'nullable|string',
            'condition' => 'required|in:new,good,fair,poor,condemned',
            'status' => 'required|in:active,under_repair,condemned,decommissioned,demolished,archived',
            'quantity' => 'required|integer|min:1',
            'capacity' => 'nullable|integer',
            'year_built' => 'nullable|integer',
            'last_inspection_at' => 'nullable|date',
            'next_maintenance_due' => 'nullable|date',
            'estimated_value' => 'nullable|numeric',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $validated['updated_by'] = auth()->id();

        $item->update($validated);

        return redirect()->route('infrastructure.index')
            ->with('success', 'Infrastructure item updated successfully.');
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $item = InfrastructureItem::findOrFail($id);

        // Verify user can access this infrastructure item
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $item->region_id,
            resourceDistrictId: $item->district_id,
            resourceWardId: $item->ward_id,
            resourceSchoolId: $item->school_id
        )) {
            abort(403);
        }

        $item->delete();

        return back()->with('success', 'Item deleted.');
    }
}
    