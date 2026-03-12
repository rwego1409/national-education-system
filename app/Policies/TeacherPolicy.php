<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TeacherPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any teachers
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']);
    }

    /**
     * Determine whether the user can view the teacher.
     */
    public function view(User $user, User $teacher): bool
    {
        // Super admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Check hierarchical access
        return $user->canAccessResource(
            resourceRegionId: $teacher->scope?->region_id,
            resourceDistrictId: $teacher->scope?->district_id,
            resourceWardId: $teacher->scope?->ward_id,
            resourceSchoolId: $teacher->scope?->school_id
        );
    }

    /**
     * Determine whether the user can create teachers.
     */
    public function create(User $user): bool
    {
        // Regional, District, Ward officers and headteachers can create teachers
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']);
    }

    /**
     * Determine whether the user can update the teacher.
     */
    public function update(User $user, User $teacher): bool
    {
        // Must have view access AND appropriate role
        return $this->view($user, $teacher) 
            && $user->hasRole(['super_admin', 'aem', 'aet', 'aek', 'headteacher']);
    }

    /**
     * Determine whether the user can delete the teacher.
     */
    public function delete(User $user, User $teacher): bool
    {
        // Only super admin can delete teachers
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can restore the teacher.
     */
    public function restore(User $user, User $teacher): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can permanently delete the teacher.
     */
    public function forceDelete(User $user, User $teacher): bool
    {
        return $user->hasRole('super_admin');
    }
}

