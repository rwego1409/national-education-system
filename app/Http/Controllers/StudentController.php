<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\School;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Get the query builder for students based on user's school.
     */
    private function getStudentsQuery()
    {
        $user = Auth::user();

        $query = User::whereHas('roles', fn($q) => $q->where('name', 'student'));

        // Apply hierarchical scoping based on user's role and assigned localities
        return $query->byUserHierarchy();
    }

    /**
     * Display a paginated list of students.
     */
    public function index(Request $request)
    {
        $query = $this->getStudentsQuery();

        // Eager load relationships for display and filtering
        $query->with(['scope.school', 'roles']);

        // Apply filters
        if ($request->filled('school_id')) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $request->school_id));
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Special needs / disability filter
        if ($request->filled('disability')) {
            if ($request->disability === 'has_disability') {
                $query->whereNotNull('disability_type');
            } elseif ($request->disability === 'no_disability') {
                $query->whereNull('disability_type');
            }
        }

        // Order by name and paginate with query string
        $students = $query->orderBy('name', 'asc')->paginate(25)->withQueryString();

        // Get filter options
        $schools = School::byUserHierarchy()->orderBy('name')->get();

        return view('students.index', compact('students', 'schools'));
    }

    /**
     * Show form to create a new student.
     */
    public function create()
    {
        $user = Auth::user();
        $schools = $user->hasRole('headteacher') && $user->scope?->school_id
            ? School::where('id', $user->scope->school_id)->get()
            : School::byUserHierarchy()->get();

        return view('students.create', compact('schools'));
    }

    /**
     * Store a newly created student in the database.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'dob' => 'nullable|date',
            'gender' => 'in:M,F',
            'school_id' => 'required|exists:schools,id',
            'disability_type' => 'nullable|string',
        ]);

        // Verify user has access to the school they're assigning (unless super_admin)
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

        $validated['password'] = bcrypt('secret');
        $validated['email_verified_at'] = now();
        $validated['status'] = 'active';

        $student = User::create($validated);
        $student->assignRole('student');

        // Create UserScope for the student
        $student->scope()->create([
            'region_id' => $school->ward?->district?->region_id,
            'district_id' => $school->ward?->district_id,
            'ward_id' => $school->ward_id,
            'school_id' => $school->id,
        ]);

        return redirect()->route('students.show', $student)->with('success', 'Student created successfully.');
    }

    /**
     * Show a specific student's details.
     */
    public function show(User $student)
    {
        $user = Auth::user();

        // Only super_admin or users with access to student's scope can view
        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $student->scope?->region_id,
            resourceDistrictId: $student->scope?->district_id,
            resourceWardId: $student->scope?->ward_id,
            resourceSchoolId: $student->scope?->school_id
        )) {
            abort(403);
        }

        $school = $student->scope?->school_id ? School::find($student->scope->school_id) : null;
        return view('students.show', ['student' => $student, 'school' => $school]);
    }

    /**
     * Show the form to edit a student.
     */
    public function edit(User $student)
    {
        $user = Auth::user();

        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $student->scope?->region_id,
            resourceDistrictId: $student->scope?->district_id,
            resourceWardId: $student->scope?->ward_id,
            resourceSchoolId: $student->scope?->school_id
        )) {
            abort(403);
        }

        $schools = School::byUserHierarchy()->get();
        return view('students.edit', ['student' => $student, 'schools' => $schools]);
    }

    /**
     * Update the student's information.
     */
    public function update(Request $request, User $student)
    {
        $user = Auth::user();

        if (!$user->hasRole('super_admin') && !$user->canAccessResource(
            resourceRegionId: $student->scope?->region_id,
            resourceDistrictId: $student->scope?->district_id,
            resourceWardId: $student->scope?->ward_id,
            resourceSchoolId: $student->scope?->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $student->id,
            'dob' => 'nullable|date',
            'gender' => 'in:M,F',
            'school_id' => 'required|exists:schools,id',
            'disability_type' => 'nullable|string',
            'status' => 'in:active,graduated,transferred,dropped_out,deceased',
        ]);

        $student->update($validated);

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully.');
    }

    /**
     * Delete a student.
     */
    public function destroy(User $student)
    {
        $user = Auth::user();

        if (!$user->hasRole('super_admin')) {
            abort(403);
        }

        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }
}
