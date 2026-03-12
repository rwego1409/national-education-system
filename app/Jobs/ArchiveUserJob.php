<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\ArchivedUser;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Carbon\Carbon;

class ArchiveUserJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $userId,
        public string $status,
    ) {}

    public function handle(): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            return; // User already deleted or archived
        }

        // Create archived record
        ArchivedUser::create([
            'user_id' => $user->id,
            'nida_number' => $user->nida_number,
            'email' => $user->email,
            'name' => $user->name,
            'status' => $this->status,
            'appointment_date' => $user->appointment_date,
            'expected_retirement_date' => $user->expected_retirement_date,
            'graduation_date' => $user->graduation_date,
            'tsc_number' => $user->tsc_number,
            'role' => $user->role,
            'user_data' => $user->toArray(),
            'archived_at' => Carbon::now(),
            'retention_expires_at' => $this->calculateRetentionExpiry($this->status),
        ]);

        // Soft delete the user record
        $user->delete();

        // Log archival
        \App\Models\ActivityLog::create([
            'user_id' => null, // System action
            'action' => 'user_archived',
            'entity_type' => 'User',
            'entity_id' => $user->id,
            'old_values' => null,
            'new_values' => [
                'status' => 'archived',
                'archived_at' => Carbon::now()->toDateTimeString(),
            ],
            'description' => "User {$user->name} ({$this->status}) archived per retention policy",
        ]);
    }

    private function calculateRetentionExpiry(string $status): Carbon
    {
        return match ($status) {
            'retired' => Carbon::now()->addYears(5),
            'deceased' => Carbon::now()->addYears(2),
            'terminated' => Carbon::now()->addYears(3),
            'graduated' => Carbon::now()->addYears(7),
            'dropped' => Carbon::now()->addYears(7),
            default => Carbon::now()->addYears(1),
        };
    }
}
