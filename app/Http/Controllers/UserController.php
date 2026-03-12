<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    private function getUsersQuery()
    {
        $user = Auth::user();
        
        // Super admin sees all users, others see users within their hierarchy
        if ($user->hasRole('super_admin')) {
            return User::with('roles', 'scope');
        }
        
        return User::with('roles', 'scope')->byUserHierarchy();
    }

    public function index(Request $request)
    {
        $query = $this->getUsersQuery();

        // Eager load relationships
        $query->with(['scope.school', 'roles']);

        // Apply filters
        if ($request->filled('role')) {
            $query->whereHas('roles', fn($q) => $q->where('name', $request->role));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('school_id')) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $request->school_id));
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        $users = $query->orderBy('name', 'asc')->paginate(25)->withQueryString();

        // Get filter options
        $schools = \App\Models\School::byUserHierarchy()->orderBy('name')->get();
        $roles = \Spatie\Permission\Models\Role::all();

        return view('users.index', compact('users', 'schools', 'roles'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone' => 'nullable|string',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:M,F',
            'status' => 'required|in:active,inactive,pending',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['email_verified_at'] = now();
        
        $user = User::create($validated);

        return redirect()->route('users.show', $user)->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $authUser = Auth::user();
        
        // Verify access
        if (!$authUser->hasRole('super_admin') && !$authUser->canAccessResource(
            resourceRegionId: $user->scope?->region_id,
            resourceDistrictId: $user->scope?->district_id,
            resourceWardId: $user->scope?->ward_id,
            resourceSchoolId: $user->scope?->school_id
        )) {
            abort(403);
        }

        $user->load(['roles', 'scope.region', 'scope.district', 'scope.ward', 'scope.school']);
        return view('users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $authUser = Auth::user();
        
        // Verify access
        if (!$authUser->hasRole('super_admin') && !$authUser->canAccessResource(
            resourceRegionId: $user->scope?->region_id,
            resourceDistrictId: $user->scope?->district_id,
            resourceWardId: $user->scope?->ward_id,
            resourceSchoolId: $user->scope?->school_id
        )) {
            abort(403);
        }

        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        
        // Verify access
        if (!$authUser->hasRole('super_admin') && !$authUser->canAccessResource(
            resourceRegionId: $user->scope?->region_id,
            resourceDistrictId: $user->scope?->district_id,
            resourceWardId: $user->scope?->ward_id,
            resourceSchoolId: $user->scope?->school_id
        )) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'dob' => 'nullable|date',
            'gender' => 'nullable|in:M,F',
            'status' => 'required|in:active,inactive,pending',
        ]);

        $user->update($validated);

        return redirect()->route('users.show', $user)->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $authUser = Auth::user();
        
        // Verify access
        if (!$authUser->hasRole('super_admin') && !$authUser->canAccessResource(
            resourceRegionId: $user->scope?->region_id,
            resourceDistrictId: $user->scope?->district_id,
            resourceWardId: $user->scope?->ward_id,
            resourceSchoolId: $user->scope?->school_id
        )) {
            abort(403);
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
