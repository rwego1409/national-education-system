<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClassController extends Controller
{
    private function getClassesQuery()
    {
        $user = Auth::user();
        $schoolId = $user->scope?->school_id;
        
        $query = SchoolClass::with('school');
        
        // Headteachers see classes only in their school
        if ($user->hasRole('headteacher') && $schoolId) {
            $query->where('school_id', $schoolId);
        }
        
        return $query;
    }

    public function index()
    {
        $classes = $this->getClassesQuery()->paginate(15);
        return view('classes.index', compact('classes'));
    }

    public function create()
    {
        $user = Auth::user();
        $schoolId = $user->scope?->school_id;
        
        $schools = $user->hasRole('headteacher') && $schoolId
            ? School::where('id', $schoolId)->get()
            : School::byUserHierarchy()->get();
        
        return view('classes.create', compact('schools'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'level' => 'required|string|max:100',
            'school_id' => 'required|exists:schools,id',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        // Verify user has access to the school
        if (!$user->hasRole('super_admin')) {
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

        SchoolClass::create($validated);

        return redirect()->route('classes.index')->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class)
    {
        $user = Auth::user();
        $school = $class->school;
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $class->load(['school.ward.district.region']);
        return view('classes.show', compact('class'));
    }

    public function edit(SchoolClass $class)
    {
        $user = Auth::user();
        $school = $class->school;
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $schoolId = $user->scope?->school_id;
        $schools = $user->hasRole('headteacher') && $schoolId
            ? School::where('id', $schoolId)->get()
            : School::byUserHierarchy()->get();
        
        return view('classes.edit', compact('class', 'schools'));
    }

    public function update(Request $request, SchoolClass $class)
    {
        $user = Auth::user();
        $school = $class->school;
        
        // Verify access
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
            'level' => 'required|string|max:100',
            'school_id' => 'required|exists:schools,id',
            'capacity' => 'nullable|integer|min:1',
            'description' => 'nullable|string',
        ]);

        $class->update($validated);

        return redirect()->route('classes.show', $class)->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $user = Auth::user();
        $school = $class->school;
        
        // Verify access
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $school->ward?->district?->region_id,
            resourceDistrictId: $school->ward?->district_id,
            resourceWardId: $school->ward_id,
            resourceSchoolId: $school->id
        )) {
            abort(403);
        }

        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted successfully.');
    }
}
