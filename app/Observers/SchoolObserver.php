<?php

namespace App\Observers;

use App\Models\School;
use App\Services\StatisticsService;

class SchoolObserver
{
    protected StatisticsService $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    /**
     * Handle the School "created" event.
     */
    public function created(School $school): void
    {
        $this->invalidateCache($school);
    }

    /**
     * Handle the School "updated" event.
     */
    public function updated(School $school): void
    {
        $this->invalidateCache($school);
        
        // If location changed, invalidate old location caches
        if ($school->isDirty('ward_id') || $school->isDirty('district_id') || $school->isDirty('region_id')) {
            $this->invalidateOldLocation($school);
        }
    }

    /**
     * Handle the School "deleted" event.
     */
    public function deleted(School $school): void
    {
        $this->invalidateCache($school);
    }

    /**
     * Handle the School "restored" event.
     */
    public function restored(School $school): void
    {
        $this->invalidateCache($school);
    }

    /**
     * Invalidate relevant caches
     */
    private function invalidateCache(School $school): void
    {
        $this->statsService->clearSchoolStats($school->id);
        
        if ($school->ward_id) {
            $this->statsService->clearWardStats($school->ward_id);
        }
        if ($school->district_id) {
            $this->statsService->clearDistrictStats($school->district_id);
        }
        if ($school->region_id) {
            $this->statsService->clearRegionStats($school->region_id);
        }
    }

    /**
     * Invalidate caches for old location when school is moved
     */
    private function invalidateOldLocation(School $school): void
    {
        $original = $school->getOriginal();
        
        if (isset($original['ward_id']) && $original['ward_id'] != $school->ward_id) {
            $this->statsService->clearWardStats($original['ward_id']);
        }
        if (isset($original['district_id']) && $original['district_id'] != $school->district_id) {
            $this->statsService->clearDistrictStats($original['district_id']);
        }
        if (isset($original['region_id']) && $original['region_id'] != $school->region_id) {
            $this->statsService->clearRegionStats($original['region_id']);
        }
    }
}

