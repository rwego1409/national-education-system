<?php

namespace App\Observers;

use App\Models\InfrastructureItem;
use App\Services\StatisticsService;

class InfrastructureObserver
{
    protected StatisticsService $statsService;

    public function __construct(StatisticsService $statsService)
    {
        $this->statsService = $statsService;
    }

    /**
     * Handle the InfrastructureItem "created" event.
     */
    public function created(InfrastructureItem $item): void
    {
        $this->invalidateCache($item);
    }

    /**
     * Handle the InfrastructureItem "updated" event.
     */
    public function updated(InfrastructureItem $item): void
    {
        $this->invalidateCache($item);
        
        // If location or status changed, invalidate old caches
        if ($item->isDirty(['school_id', 'ward_id', 'district_id', 'region_id', 'status', 'condition'])) {
            $this->invalidateOldLocation($item);
        }
    }

    /**
     * Handle the InfrastructureItem "deleted" event.
     */
    public function deleted(InfrastructureItem $item): void
    {
        $this->invalidateCache($item);
    }

    /**
     * Handle the InfrastructureItem "restored" event.
     */
    public function restored(InfrastructureItem $item): void
    {
        $this->invalidateCache($item);
    }

    /**
     * Invalidate relevant caches
     */
    private function invalidateCache(InfrastructureItem $item): void
    {
        if ($item->school_id) {
            $this->statsService->clearSchoolStats($item->school_id);
        }
        if ($item->ward_id) {
            $this->statsService->clearWardStats($item->ward_id);
        }
        if ($item->district_id) {
            $this->statsService->clearDistrictStats($item->district_id);
        }
        if ($item->region_id) {
            $this->statsService->clearRegionStats($item->region_id);
        }
    }

    /**
     * Invalidate caches for old location
     */
    private function invalidateOldLocation(InfrastructureItem $item): void
    {
        $original = $item->getOriginal();
        
        if (isset($original['school_id']) && $original['school_id'] != $item->school_id) {
            $this->statsService->clearSchoolStats($original['school_id']);
        }
        if (isset($original['ward_id']) && $original['ward_id'] != $item->ward_id) {
            $this->statsService->clearWardStats($original['ward_id']);
        }
        if (isset($original['district_id']) && $original['district_id'] != $item->district_id) {
            $this->statsService->clearDistrictStats($original['district_id']);
        }
        if (isset($original['region_id']) && $original['region_id'] != $item->region_id) {
            $this->statsService->clearRegionStats($original['region_id']);
        }
    }
}

