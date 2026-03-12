<?php

namespace App\Listeners;

use App\Events\TeacherStatusChanged;
use App\Events\StudentStatusChanged;
use Illuminate\Support\Facades\Cache;

class UpdateUserStatusCache
{
    public function handleTeacherStatusChanged(TeacherStatusChanged $event): void
    {
        $oldStatus = $event->payload['old_status'] ?? null;
        $newStatus = $event->payload['new_status'] ?? null;

        if (!$oldStatus || !$newStatus) return;

        // Decrement old status, increment new status (per region/district/school)
        if ($event->schoolId) {
            Cache::decrement("school:{$event->schoolId}:teacher_count:{$oldStatus}", 1);
            Cache::increment("school:{$event->schoolId}:teacher_count:{$newStatus}", 1);
        }

        if ($event->districtId) {
            Cache::decrement("district:{$event->districtId}:teacher_count:{$oldStatus}", 1);
            Cache::increment("district:{$event->districtId}:teacher_count:{$newStatus}", 1);
        }

        if ($event->regionId) {
            Cache::decrement("region:{$event->regionId}:teacher_count:{$oldStatus}", 1);
            Cache::increment("region:{$event->regionId}:teacher_count:{$newStatus}", 1);
        }

        // Update total teacher count
        if ($event->schoolId) {
            Cache::decrement("school:{$event->schoolId}:total_teachers", 1);
        }

        // Cache retirement alerts separately
        if ($newStatus === 'retired') {
            Cache::increment("region:{$event->regionId}:retired_teachers_count");
        }

        if ($newStatus === 'deceased') {
            // Remove from active counts
            if ($event->schoolId) {
                Cache::decrement("school:{$event->schoolId}:active_teachers", 1);
            }
        }
    }

    public function handleStudentStatusChanged(StudentStatusChanged $event): void
    {
        $oldStatus = $event->payload['old_status'] ?? null;
        $newStatus = $event->payload['new_status'] ?? null;

        if (!$oldStatus || !$newStatus) return;

        if ($event->schoolId) {
            Cache::decrement("school:{$event->schoolId}:student_count:{$oldStatus}", 1);
            Cache::increment("school:{$event->schoolId}:student_count:{$newStatus}", 1);
        }

        if ($event->districtId) {
            Cache::decrement("district:{$event->districtId}:student_count:{$oldStatus}", 1);
            Cache::increment("district:{$event->districtId}:student_count:{$newStatus}", 1);
        }

        if ($newStatus === 'graduated') {
            if ($event->schoolId) {
                Cache::decrement("school:{$event->schoolId}:active_students", 1);
                Cache::increment("school:{$event->schoolId}:graduated_students", 1);
            }
        }
    }
}
