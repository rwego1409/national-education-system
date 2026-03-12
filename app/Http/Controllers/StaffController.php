<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffController extends Controller
{
    private function getStaffQuery()
    {
        $user = Auth::user();
        
        $query = User::with('roles', 'scope')
            ->whereHas('roles', function ($q) {
                $q->whereIn('name', ['aem', 'aet', 'aek', 'headteacher']);
            });
        
        // Apply hierarchical scoping
        return $query->byUserHierarchy();
    }

    public function index()
    {
        $staff = $this->getStaffQuery()->paginate(15);
        return view('staff.index', compact('staff'));
    }

    public function create()
    {
        $user = Auth::user();
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];
        $schools = School::byUserHierarchy()->get();
        
        return view('staff.create', compact('regions', 'districts', 'wards', 'schools'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8',
            'phone' => 'nullable|string',
            'role' => 'required|in:aem,aet,aek,headteacher',
            'status' => 'required|in:active,inactive',
            'region_id' => 'nullable|exists:regions,id',
            'district_id' => 'nullable|exists:districts,id',
            'ward_id' => 'nullable|exists:wards,id',
            'school_id' => 'nullable|exists:schools,id',
        ]);

        // Verify user has access to assign resources at the specified level
        if (!$user->hasRole('super_admin')) {
            if ($validated['region_id'] && !$user->canAccessResource(resourceRegionId: $validated['region_id'])) {
                abort(403);
            }
            if ($validated['district_id'] && !$user->canAccessResource(resourceRegionId: $validated['region_id'], resourceDistrictId: $validated['district_id'])) {
                abort(403);
            }
            if ($validated['ward_id'] && !$user->canAccessResource(resourceRegionId: $validated['region_id'], resourceDistrictId: $validated['district_id'], resourceWardId: $validated['ward_id'])) {
                abort(403);
            }
            if ($validated['school_id']) {
                $school = School::find($validated['school_id']);
                if (!$user->canAccessResource(
                    resourceRegionId: $school->ward?->district?->region_id,
                    resourceDistrictId: $school->ward?->district_id,
                    resourceWardId: $school->ward_id,
                    resourceSchoolId: $school->id
                )) {
                    abort(403);
                }
            }
        }

        $validated['password'] = bcrypt($validated['password']);
        $validated['email_verified_at'] = now();

        $staffMember = User::create($validated);
        $staffMember->assignRole($validated['role']);

        // Create UserScope for the staff member
        if ($validated['region_id'] || $validated['district_id'] || $validated['ward_id'] || $validated['school_id']) {
            $staffMember->scope()->create([
                'region_id' => $validated['region_id'] ?? null,
                'district_id' => $validated['district_id'] ?? null,
                'ward_id' => $validated['ward_id'] ?? null,
                'school_id' => $validated['school_id'] ?? null,
            ]);
        }

        return redirect()->route('staff.show', $staffMember)->with('success', 'Staff member created successfully.');
    }

    public function show(User $member)
    {
        $user = Auth::user();
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $member->scope?->region_id,
            resourceDistrictId: $member->scope?->district_id,
            resourceWardId: $member->scope?->ward_id,
            resourceSchoolId: $member->scope?->school_id
        )) {
            abort(403);
        }

        $member->load(['scope.region', 'scope.district', 'scope.ward', 'scope.school', 'roles']);
        return view('staff.show', ['member' => $member]);
    }

    public function edit(User $member)
    {
        $user = Auth::user();
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $member->scope?->region_id,
            resourceDistrictId: $member->scope?->district_id,
            resourceWardId: $member->scope?->ward_id,
            resourceSchoolId: $member->scope?->school_id
        )) {
            abort(403);
        }

        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $wards = $locations['wards'];
        $schools = School::byUserHierarchy()->get();
        
        return view('staff.edit', ['member' => $member, 'regions' => $regions, 'districts' => $districts, 'wards' => $wards, 'schools' => $schools]);
    }

    public function update(Request $request, User $member)
    {
        $user = Auth::user();
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $member->scope?->region_id,
            resourceDistrictId: $member->scope?->district_id,
            resourceWardId: $member->scope?->ward_id,
            resourceSchoolId: $member->scope?->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'phone' => 'nullable|string',
            'status' => 'required|in:active,inactive',
        ]);

        $member->update($validated);

        return redirect()->route('staff.show', $member)->with('success', 'Staff member updated successfully.');
    }

    public function destroy(User $member)
    {
        $user = Auth::user();
        
        // Verify access
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $member->delete();
        return redirect()->route('staff.index')->with('success', 'Staff member deleted successfully.');
    }
}
