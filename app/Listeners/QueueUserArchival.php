<?php

namespace App\Listeners;

use App\Events\TeacherStatusChanged;
use App\Events\StudentStatusChanged;
use App\Jobs\ArchiveUserJob;
use App\Models\User;
use Carbon\Carbon;

class QueueUserArchival
{
    /**
     * Schedule user archival based on retention policy
     * - Retired: archive after 5 years
     * - Deceased: archive after 2 years
     * - Terminated: archive after 3 years
     */
    public function handleTeacherStatusChanged(TeacherStatusChanged $event): void
    {
        $userId = $event->teacherId;
        $newStatus = $event->payload['new_status'] ?? null;

        if (!$newStatus || !in_array($newStatus, ['retired', 'deceased', 'terminated'])) {
            return;
        }

        // Determine retention period based on status
        $retentionYears = match ($newStatus) {
            'retired' => 5,
            'deceased' => 2,
            'terminated' => 3,
            default => 0,
        };

        if ($retentionYears === 0) return;

        $archiveAt = Carbon::now()->addYears($retentionYears);

        // Dispatch archival job for this date
        ArchiveUserJob::dispatch($userId, $newStatus)
            ->delay($archiveAt);
    }

    public function handleStudentStatusChanged(StudentStatusChanged $event): void
    {
        $userId = $event->studentId;
        $newStatus = $event->payload['new_status'] ?? null;

        // Students: archive graduated/dropped records after 7 years
        if ($newStatus === 'graduated' || $newStatus === 'dropped') {
            $archiveAt = Carbon::now()->addYears(7);
            ArchiveUserJob::dispatch($userId, $newStatus)
                ->delay($archiveAt);
        }
    }
}
