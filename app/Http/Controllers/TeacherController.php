<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use App\Models\District;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeacherController extends Controller
{
    private function getTeachersQuery()
    {
        $query = User::whereHas('roles', fn($q) => $q->where('name', 'teacher'));

        // Apply hierarchical scoping based on user's role and assigned localities
        return $query->byUserHierarchy();
    }

    public function index()
    {
        $teachers = $this->getTeachersQuery()->paginate(25);
        return view('teachers.index', ['teachers' => $teachers]);
    }

    public function create()
    {
        $user = Auth::user();
        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $schools = School::byUserHierarchy()->get();

        return view('teachers.create', compact('regions', 'districts', 'schools'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'tsc_number' => 'required|string|unique:users',
            'dob' => 'nullable|date',
            'gender' => 'in:M,F',
            'phone' => 'nullable|string',
            'school_id' => 'nullable|exists:schools,id',
            'specialization' => 'nullable|string',
        ]);

        // If school_id is provided, verify user has access to it
        if ($validated['school_id'] && !$user->hasRole('super_admin')) {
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

        $validated['password'] = bcrypt('secret');
        $validated['email_verified_at'] = now();
        $validated['status'] = 'active';

        $teacher = User::create($validated);
        $teacher->assignRole('teacher');

        // Create UserScope for the teacher if school_id is provided
        if ($validated['school_id']) {
            $school = School::find($validated['school_id']);
            $teacher->scope()->create([
                'region_id' => $school->ward?->district?->region_id,
                'district_id' => $school->ward?->district_id,
                'ward_id' => $school->ward_id,
                'school_id' => $school->id,
            ]);
        }

        return redirect()->route('teachers.show', $teacher)->with('success', 'Teacher created successfully.');
    }

    public function show(User $teacher)
    {
        // Verify access using helper method
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $teacher->scope?->region_id,
            resourceDistrictId: $teacher->scope?->district_id,
            resourceWardId: $teacher->scope?->ward_id,
            resourceSchoolId: $teacher->scope?->school_id
        )) {
            abort(403);
        }

        $school = $teacher->scope?->school_id ? School::find($teacher->scope->school_id) : null;
        return view('teachers.show', ['teacher' => $teacher, 'school' => $school]);
    }

    public function edit(User $teacher)
    {
        // Verify access using helper method
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $teacher->scope?->region_id,
            resourceDistrictId: $teacher->scope?->district_id,
            resourceWardId: $teacher->scope?->ward_id,
            resourceSchoolId: $teacher->scope?->school_id
        )) {
            abort(403);
        }

        // Get hierarchical location filters
        $locations = \App\Traits\HierarchicalScope::getLocationFilters();
        $regions = $locations['regions'];
        $districts = $locations['districts'];
        $schools = School::byUserHierarchy()->get();

        return view('teachers.edit', ['teacher' => $teacher, 'regions' => $regions, 'districts' => $districts, 'schools' => $schools]);
    }

    public function update(Request $request, User $teacher)
    {
        // Verify access using helper method
        $user = Auth::user();
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $teacher->scope?->region_id,
            resourceDistrictId: $teacher->scope?->district_id,
            resourceWardId: $teacher->scope?->ward_id,
            resourceSchoolId: $teacher->scope?->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $teacher->id,
            'dob' => 'nullable|date',
            'gender' => 'in:M,F',
            'phone' => 'nullable|string',
            'school_id' => 'nullable|exists:schools,id',
            'specialization' => 'nullable|string',
            'status' => 'in:active,inactive,retired,deceased,fired',
        ]);

        $teacher->update($validated);

        return redirect()->route('teachers.show', $teacher)->with('success', 'Teacher updated successfully.');
    }

    public function destroy(User $teacher)
    {
        // Verify access
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}
