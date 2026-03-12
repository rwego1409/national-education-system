<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StaffPolicy
{
    use HandlesAuthorization;

    /**
     * Determine if the user can view any staff members
     */
    public function viewAny(User $user): bool
    {
        // Only administrative roles can view staff listings
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek']);
    }

    /**
     * Determine whether the user can view the staff member.
     */
    public function view(User $user, User $staff): bool
    {
        // Super admin can view all
        if ($user->hasRole('super_admin')) {
            return true;
        }

        // Check hierarchical access
        return $user->canAccessResource(
            resourceRegionId: $staff->scope?->region_id,
            resourceDistrictId: $staff->scope?->district_id,
            resourceWardId: $staff->scope?->ward_id,
            resourceSchoolId: $staff->scope?->school_id
        );
    }

    /**
     * Determine whether the user can create staff members.
     */
    public function create(User $user): bool
    {
        // Only regional, district, and ward officers can create staff
        return $user->hasRole(['super_admin', 'aem', 'aet', 'aek']);
    }

    /**
     * Determine whether the user can update the staff member.
     */
    public function update(User $user, User $staff): bool
    {
        // Must have view access AND appropriate role
        return $this->view($user, $staff) 
            && $user->hasRole(['super_admin', 'aem', 'aet', 'aek']);
    }

    /**
     * Determine whether the user can delete the staff member.
     */
    public function delete(User $user, User $staff): bool
    {
        // Only super admin can delete staff
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can restore the staff member.
     */
    public function restore(User $user, User $staff): bool
    {
        return $user->hasRole('super_admin');
    }

    /**
     * Determine whether the user can permanently delete the staff member.
     */
    public function forceDelete(User $user, User $staff): bool
    {
        return $user->hasRole('super_admin');
    }
}

