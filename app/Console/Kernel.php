<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Run nightly archival expiry cleanup
        // Soft-delete archived records where retention_expires_at has passed
        $schedule->command('archive:cleanup')
            ->dailyAt('02:00')
            ->onFailure(function () {
                // Log failure to monitoring system
                \Log::error('Archive cleanup job failed');
            });

        // Run retirement age alerts (monthly)
        // Check for teachers approaching retirement age
        $schedule->command('retirement:alert-upcoming')
            ->monthlyOn(1, '08:00')
            ->onFailure(function () {
                \Log::error('Retirement alert job failed');
            });

        // Escalate pending maintenance requests (daily)
        // Move pending maintenance to "escalated" status if not approved within SLA
        $schedule->command('maintenance:escalate-pending')
            ->dailyAt('09:00')
            ->onFailure(function () {
                \Log::error('Maintenance escalation job failed');
            });

        // Sync national integrations (if implemented)
        // Example: sync with TSC, NECTA, EMIS
        $schedule->command('integration:sync-tsc')
            ->weeklyOn(1, '22:00') // Sunday 10 PM
            ->onFailure(function () {
                \Log::error('TSC sync failed');
            });

        // Generate daily reports
        $schedule->command('report:daily-summary')
            ->dailyAt('06:00')
            ->onFailure(function () {
                \Log::error('Daily report generation failed');
            });
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
