<?php

namespace App\Listeners;

use App\Events\MaintenanceRequestCreated;
use Illuminate\Support\Facades\Cache;

class UpdateMaintenanceQueue
{
    public function handle(MaintenanceRequestCreated $event): void
    {
        // Increment pending maintenance count in cache
        if ($event->districtId) {
            Cache::increment("district:{$event->districtId}:maintenance_pending");
        }

        if ($event->regionId) {
            Cache::increment("region:{$event->regionId}:maintenance_pending");
        }

        // For emergency repairs, could also trigger notification here
        if ($event->isEmergency) {
            // TODO: Queue notification job
        }
    }
}
