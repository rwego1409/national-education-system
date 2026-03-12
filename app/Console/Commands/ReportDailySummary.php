<?php

namespace App\Console\Commands;

use App\Models\Region;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class ReportDailySummary extends Command
{
    protected $signature = 'report:daily-summary';
    protected $description = 'Generate daily summary reports for regional administrators';

    public function handle(): int
    {
        $this->info('Generating daily summary reports...');

        $regions = Region::all();

        foreach ($regions as $region) {
            $summary = [
                'region_id' => $region->id,
                'region_name' => $region->name,
                'generated_at' => now(),
                'teachers_active' => Cache::get("region:{$region->id}:teacher_count:active", 0),
                'teachers_retired' => Cache::get("region:{$region->id}:teacher_count:retired", 0),
                'teachers_transferred' => Cache::get("region:{$region->id}:teacher_count:transferred", 0),
                'students_active' => Cache::get("region:{$region->id}:student_count:active", 0),
                'students_graduated' => Cache::get("region:{$region->id}:student_count:graduated", 0),
                'infrastructure_good' => Cache::get("region:{$region->id}:infra_count:good", 0),
                'infrastructure_fair' => Cache::get("region:{$region->id}:infra_count:fair", 0),
                'infrastructure_poor' => Cache::get("region:{$region->id}:infra_count:poor", 0),
                'infrastructure_condemned' => Cache::get("region:{$region->id}:infra_count:condemned", 0),
                'pending_maintenance' => Cache::get("region:{$region->id}:pending_maintenance", 0),
            ];

            // Cache the summary for dashboard retrieval
            Cache::put("region:{$region->id}:daily_summary", $summary, now()->addDays(30));

            $this->line("Region {$region->name}: {$summary['teachers_active']} teachers, {$summary['students_active']} students");
        }

        $this->info('Daily summary reports generated successfully');
        return Command::SUCCESS;
    }
}
