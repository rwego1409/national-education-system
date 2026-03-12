<?php

namespace App\Observers;

use App\Models\User;
use App\Services\StatisticsService;

class UserObserver
{
    protected StatisticsService $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    /**
     * Handle the User "created" event.
     */
    public function created(User $user): void
    {
        $this->invalidateCache($user);
    }

    /**
     * Handle the User "updated" event.
     */
    public function updated(User $user): void
    {
        $this->invalidateCache($user);
        
        // If location changed, invalidate old location caches too
        if ($user->isDirty('region_id') || $user->isDirty('district_id') || 
            $user->isDirty('ward_id') || $user->isDirty('current_school_id')) {
            $this->invalidateOldLocation($user);
        }
    }

    /**
     * Handle the User "deleted" event.
     */
    public function deleted(User $user): void
    {
        $this->invalidateCache($user);
    }

    /**
     * Handle the User "restored" event.
     */
    public function restored(User $user): void
    {
        $this->invalidateCache($user);
    }

    /**
     * Invalidate relevant caches based on user's location
     */
    private function invalidateCache(User $user): void
    {
        $this->statsService->clearAllStats();
        
        if ($user->current_school_id) {
            $this->statsService->clearSchoolStats($user->current_school_id);
        }
        if ($user->ward_id) {
            $this->statsService->clearWardStats($user->ward_id);
        }
        if ($user->district_id) {
            $this->statsService->clearDistrictStats($user->district_id);
        }
        if ($user->region_id) {
            $this->statsService->clearRegionStats($user->region_id);
        }
    }

    /**
     * Invalidate caches for old location when user is moved
     */
    private function invalidateOldLocation(User $user): void
    {
        $original = $user->getOriginal();
        
        if (isset($original['current_school_id']) && $original['current_school_id'] != $user->current_school_id) {
            $this->statsService->clearSchoolStats($original['current_school_id']);
        }
        if (isset($original['ward_id']) && $original['ward_id'] != $user->ward_id) {
            $this->statsService->clearWardStats($original['ward_id']);
        }
        if (isset($original['district_id']) && $original['district_id'] != $user->district_id) {
            $this->statsService->clearDistrictStats($original['district_id']);
        }
        if (isset($original['region_id']) && $original['region_id'] != $user->region_id) {
            $this->statsService->clearRegionStats($original['region_id']);
        }
    }
}

