<?php

namespace App\Policies;

use App\Models\User;
use App\Models\InfrastructureItem;
use Illuminate\Support\Facades\DB;

class InfrastructurePolicy
{
    /**
     * Determine whether the user can view the infrastructure item
     */
    public function view(User $user, InfrastructureItem $item): bool
    {
        $scope = DB::table('user_scopes')->where('user_id', $user->id)->first();

        if (!$scope) return false;

        // super-admin bypass
        if ($user->hasRole('super-admin')) {
            return true;
        }

        // region-scoped
        if ($scope->region_id && $scope->region_id == $item->region_id) return true;
        if ($scope->district_id && $scope->district_id == $item->district_id) return true;
        if ($scope->school_id && $scope->school_id == $item->school_id) return true;

        return false;
    }

    /**
     * Determine whether the user can update the infrastructure item
     */
    public function update(User $user, InfrastructureItem $item): bool
    {
        // require same view access + role must be able to edit
        if (!$this->view($user, $item)) {
            return false;
        }

        // headteacher, weo, deo, reo, super-admin can edit
        $canEdit = ['headteacher', 'weo', 'deo', 'reo', 'super-admin'];
        if ($user->hasRole($canEdit)) {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can change status (condemn, decommission, etc.)
     */
    public function changeStatus(User $user, InfrastructureItem $item): bool
    {
        // only deo, reo, super-admin can change status
        if (!$this->view($user, $item)) {
            return false;
        }

        return $user->hasRole(['deo', 'reo', 'super-admin']);
    }

    /**
     * Determine whether the user can approve maintenance
     */
    public function approveMaintenance(User $user, InfrastructureItem $item): bool
    {
        // weo, deo, reo, super-admin can approve
        if (!$this->view($user, $item)) {
            return false;
        }

        return $user->hasRole(['weo', 'deo', 'reo', 'super-admin']);
    }
}
