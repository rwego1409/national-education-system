<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\RetirementAlertNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class RetirementAlertUpcoming extends Command
{
    protected $signature = 'retirement:alert-upcoming';
    protected $description = 'Alert administrators about teachers approaching retirement age';

    public function handle(): int
    {
        $this->info('Checking for upcoming retirements...');

        // Find teachers within 6 months of expected retirement
        $upcomingRetirements = User::where('role', 'teacher')
            ->where('status', 'active')
            ->whereBetween('expected_retirement_date', [
                Carbon::now(),
                Carbon::now()->addMonths(6),
            ])
            ->get();

        if ($upcomingRetirements->isEmpty()) {
            $this->info('No upcoming retirements found');
            return Command::SUCCESS;
        }

        $this->info("Found {$upcomingRetirements->count()} teachers approaching retirement");

        foreach ($upcomingRetirements as $teacher) {
            $daysUntilRetirement = Carbon::now()->diffInDays($teacher->expected_retirement_date);
            $this->line("  - {$teacher->name} ({$teacher->tsc_number}): {$daysUntilRetirement} days");

            // Get notification recipients: Regional/District Education Officers, Headteacher
            $recipients = [];
            
            if ($teacher->region_id) {
                $aem = User::where('region_id', $teacher->region_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aem'))
                    ->first();
                if ($aem) $recipients[] = $aem;
            }

            if ($teacher->district_id) {
                $aet = User::where('district_id', $teacher->district_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'aet'))
                    ->first();
                if ($aet) $recipients[] = $aet;
            }

            if ($teacher->school_id) {
                $ht = User::where('school_id', $teacher->school_id)
                    ->whereHas('roles', fn($q) => $q->where('name', 'headteacher'))
                    ->first();
                if ($ht) $recipients[] = $ht;
            }

            // Send notifications
            if ($recipients) {
                Notification::send(
                    array_unique($recipients, SORT_REGULAR),
                    new RetirementAlertNotification(
                        $teacher,
                        $daysUntilRetirement,
                        $teacher->expected_retirement_date->format('d M Y')
                    )
                );
            }

            // Log alert
            \App\Models\ActivityLog::create([
                'subject_type' => User::class,
                'subject_id' => $teacher->id,
                'event' => 'retirement_alert',
                'changes' => json_encode([
                    'days_until_retirement' => $daysUntilRetirement,
                    'retirement_date' => $teacher->expected_retirement_date->format('Y-m-d'),
                ]),
                'created_at' => now(),
            ]);
        }

        $this->info('Retirement alerts sent successfully');
        return Command::SUCCESS;
    }
}
