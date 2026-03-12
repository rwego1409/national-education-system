<?php

namespace App\Console\Commands;

use App\Models\InfrastructureMaintenanceLog;
use Carbon\Carbon;
use Illuminate\Console\Command;

class MaintenanceEscalatePending extends Command
{
    protected $signature = 'maintenance:escalate-pending';
    protected $description = 'Escalate pending maintenance requests that exceed SLA';

    public function handle(): int
    {
        $this->info('Checking pending maintenance requests...');

        // SLA: emergency repairs within 7 days, routine within 30 days
        $pending = InfrastructureMaintenanceLog::where('status', 'pending')
            ->where('created_at', '<=', Carbon::now()->subDays(7))
            ->get();

        if ($pending->isEmpty()) {
            $this->info('No SLA violations found');
            return Command::SUCCESS;
        }

        $this->info("Found {$pending->count()} requests exceeding SLA");

        foreach ($pending as $maintenance) {
            $daysOld = Carbon::now()->diffInDays($maintenance->created_at);
            $this->line("  - Maintenance #{$maintenance->id} (school: {$maintenance->infrastructureItem->school->name}): {$daysOld} days");

            // Update status to escalated
            $maintenance->update([
                'status' => 'escalated',
                'escalated_at' => Carbon::now(),
                'escalation_reason' => 'SLA exceeded: ' . $daysOld . ' days pending',
            ]);

            // TODO: Send escalation notification to district/regional admins
            // Notify DEO/REO of escalated maintenance request

            // Log escalation
            \App\Models\ActivityLog::create([
                'user_id' => null,
                'action' => 'maintenance_escalated',
                'entity_type' => 'InfrastructureMaintenanceLog',
                'entity_id' => $maintenance->id,
                'description' => "Maintenance request escalated after {$daysOld} days",
                'old_values' => ['status' => 'pending'],
                'new_values' => ['status' => 'escalated'],
            ]);
        }

        $this->info('Maintenance escalation completed');
        return Command::SUCCESS;
    }
}
