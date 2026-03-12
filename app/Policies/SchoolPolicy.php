<?php

namespace App\Policies;

use App\Models\User;
use App\Models\School;
use Illuminate\Auth\Access\HandlesAuthorization;
use Illuminate\Support\Facades\DB;

class SchoolPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view the school.
     */
    public function view(User $user, School $school): bool
    {
        $scope = DB::table('user_scopes')->where('user_id', $user->id)->first();

        if (!$scope) return false;

        // super-admin bypass if using roles (optional)
        if (method_exists($user, 'hasRole') && $user->hasRole('super-admin')) {
            return true;
        }

        // region-scoped
        if ($scope->region_id && $scope->region_id == $school->region_id) return true;
        if ($scope->district_id && $scope->district_id == $school->district_id) return true;
        if ($scope->ward_id && $scope->ward_id == $school->ward_id) return true;
        if ($scope->school_id && $scope->school_id == $school->id) return true;

        return false;
    }

    /**
     * Determine whether the user can update the school.
     */
    public function update(User $user, School $school): bool
    {
        // require same checks as view but restrict to roles that can edit
        if (method_exists($user, 'hasRole') && ($user->hasRole('headteacher') || $user->hasRole('weo') || $user->hasRole('deo') || $user->hasRole('reo') || $user->hasRole('super-admin'))) {
            return $this->view($user, $school);
        }
        return false;
    }
}
