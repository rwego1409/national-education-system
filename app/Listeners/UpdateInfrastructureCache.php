<?php

namespace App\Listeners;

use App\Events\InfrastructureStatusChanged;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class UpdateInfrastructureCache
{
    public function handle(InfrastructureStatusChanged $event): void
    {
        // Update Redis cache counters
        $oldStatus = $event->payload['old_status'] ?? null;
        $newStatus = $event->payload['new_status'] ?? null;

        if ($oldStatus && $newStatus && $oldStatus !== $newStatus) {
            // School-level cache
            if ($event->schoolId) {
                Cache::decrement("school:{$event->schoolId}:infra_counts:{$oldStatus}", 1);
                Cache::increment("school:{$event->schoolId}:infra_counts:{$newStatus}", 1);
            }

            // District-level cache
            if ($event->districtId) {
                Cache::decrement("district:{$event->districtId}:infra_counts:{$oldStatus}", 1);
                Cache::increment("district:{$event->districtId}:infra_counts:{$newStatus}", 1);
            }

            // Region-level cache
            if ($event->regionId) {
                Cache::decrement("region:{$event->regionId}:infra_counts:{$oldStatus}", 1);
                Cache::increment("region:{$event->regionId}:infra_counts:{$newStatus}", 1);
            }
        }

        // Update condition cache separately if changed
        if (($event->payload['old_condition'] ?? null) && ($event->payload['new_condition'] ?? null)) {
            $oldCondition = $event->payload['old_condition'];
            $newCondition = $event->payload['new_condition'];

            if ($event->schoolId) {
                Cache::decrement("school:{$event->schoolId}:infra_condition:{$oldCondition}", 1);
                Cache::increment("school:{$event->schoolId}:infra_condition:{$newCondition}", 1);
            }
        }
    }
}
