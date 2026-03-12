<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any students
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher', 'teacher']);
    }

    /**
     * Determine whether the user can view the student.
     */
    public function view(User $user, User $student): bool
    {
        // Super admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Check hierarchical access
        return $user->canAccessResource(
            resourceRegionId: $student->scope?->region_id,
            resourceDistrictId: $student->scope?->district_id,
            resourceWardId: $student->scope?->ward_id,
            resourceSchoolId: $student->scope?->school_id
        );
    }

    /**
     * Determine whether the user can create students.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']);
    }

    /**
     * Determine whether the user can update the student.
     */
    public function update(User $user, User $student): bool
    {
        // Must have view access AND appropriate role
        return $this->view($user, $student) 
            && $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']);
    }

    /**
     * Determine whether the user can delete the student.
     */
    public function delete(User $user, User $student): bool
    {
        // Only super admin can delete
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can restore the student.
     */
    public function restore(User $user, User $student): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can permanently delete the student.
     */
    public function forceDelete(User $user, User $student): bool
    {
        return $user->hasRole('super_admin');
    }
}

