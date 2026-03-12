<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\District;
use App\Models\Ward;
use App\Models\Region;
use App\Models\User;
use App\Models\InfrastructureItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolController extends Controller
{
    private function getSchoolsQuery()
    {
        $query = School::query();

        // Apply hierarchical scoping based on user's role and assigned localities
        return $query->byUserHierarchy();
    }

    public function index()
    {
        $schools = $this->getSchoolsQuery()
            ->with(['ward:id,name,district_id', 'district:id,name', 'region:id,name']) // Eager load relationships
            ->select('schools.*') // Ensure we select all columns from schools
            ->paginate(25);
        
        return view('schools.index', ['schools' => $schools]);
    }

    public function create()
    {
        $user = Auth::user();
        $districts = District::byUserHierarchy()->get();
        $wards = Ward::byUserHierarchy()->get();
        
        return view('schools.create', compact('districts', 'wards'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:schools',
            'district_id' => 'required|exists:districts,id',
            'ward_id' => 'required|exists:wards,id',
            'type' => 'in:primary,secondary',
            'status' => 'in:operational,closed',
            'classroom_count' => 'nullable|integer|min:1',
        ]);

        // Verify user has access to the ward/district they're assigning (unless super_admin)
        if (!$user->hasRole('super_admin')) {
            $ward = Ward::find($validated['ward_id']);
            if (!$user->canAccessResource(
                resourceRegionId: $ward->region_id ?? $ward->district?->region_id,
                resourceDistrictId: $ward->district_id,
                resourceWardId: $ward->id
            )) {
                abort(403);
            }
        }

        $school = School::create($validated);

        return redirect()->route('schools.show', $school)->with('success', 'School created successfully.');
    }

    public function show(School $school)
    {
        // Verify access
        $user = Auth::user();
        $school->load(['ward.district.region']);
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        // Use StatisticsService for cached stats (inject via method)
        $statsService = app(\App\Services\StatisticsService::class);
        $stats = $statsService->getSchoolStats($school->id);
        
        // Add staff count using optimized query
        $stats['total_staff'] = User::whereHas('roles', fn($q) => $q->whereIn('name', ['teacher', 'headteacher']))
            ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
            ->where('status', 'active')
            ->count();

        // Get recent teachers with eager loading
        $teachers = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'))
            ->whereHas('scope', fn($q) => $q->where('school_id', $school->id))
            ->with('roles:id,name')
            ->select('users.id', 'users.name', 'users.email', 'users.gender', 'users.phone', 'users.status')
            ->where('status', 'active')
            ->latest()
            ->limit(10)
            ->get();

        // Get infrastructure with single query
        $infrastructure = InfrastructureItem::where('school_id', $school->id)
            ->select('id', 'item_code', 'name', 'category', 'sub_category', 'condition', 'status', 'quantity', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Use optimized conditional aggregation for infrastructure conditions
        $infraConditionsQuery = InfrastructureItem::where('school_id', $school->id)
            ->selectRaw('
                SUM(CASE WHEN `condition` = "new" THEN 1 ELSE 0 END) as new,
                SUM(CASE WHEN `condition` = "good" THEN 1 ELSE 0 END) as good,
                SUM(CASE WHEN `condition` = "fair" THEN 1 ELSE 0 END) as fair,
                SUM(CASE WHEN `condition` = "poor" THEN 1 ELSE 0 END) as poor,
                SUM(CASE WHEN `condition` = "critical" THEN 1 ELSE 0 END) as critical
            ')
            ->first();
        
        $infraConditions = [
            'new' => $infraConditionsQuery->new ?? 0,
            'good' => $infraConditionsQuery->good ?? 0,
            'fair' => $infraConditionsQuery->fair ?? 0,
            'poor' => $infraConditionsQuery->poor ?? 0,
            'critical' => $infraConditionsQuery->critical ?? 0,
        ];

        // Get assets with optimized query
        $assets = \App\Models\Asset::where('school_id', $school->id)
            ->select('id', 'asset_code', 'name', 'category', 'sub_category', 'condition', 'status', 'quantity', 'unit_value', 'total_value', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
        
        // Infrastructure total count
        $stats['total_infrastructure'] = InfrastructureItem::where('school_id', $school->id)->count();
        
        // Asset statistics using single aggregation query
        $assetStats = \App\Models\Asset::where('school_id', $school->id)
            ->selectRaw('COUNT(*) as total_assets, SUM(total_value) as assets_value')
            ->first();
        
        $stats['total_assets'] = $assetStats->total_assets ?? 0;
        $stats['assets_value'] = $assetStats->assets_value ?? 0;

        return view('schools.show', compact('school', 'stats', 'teachers', 'infrastructure', 'infraConditions', 'assets'));
    }

    public function edit(School $school)
    {
        // Verify access
        $user = Auth::user();
        $school->load(['ward.district.region']);
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $districts = District::byUserHierarchy()->get();
        $wards = Ward::byUserHierarchy()->get();
        
        return view('schools.edit', compact('school', 'districts', 'wards'));
    }

    public function update(Request $request, School $school)
    {
        // Verify access
        $user = Auth::user();
        $school->load(['ward.district.region']);
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|unique:schools,code,' . $school->id,
            'district_id' => 'required|exists:districts,id',
            'ward_id' => 'required|exists:wards,id',
            'type' => 'in:primary,secondary',
            'status' => 'in:operational,closed',
            'classroom_count' => 'nullable|integer|min:1',
        ]);

        $school->update($validated);

        return redirect()->route('schools.show', $school)->with('success', 'School updated successfully.');
    }

    public function destroy(School $school)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $school->delete();
        return redirect()->route('schools.index')->with('success', 'School deleted successfully.');
    }
}
