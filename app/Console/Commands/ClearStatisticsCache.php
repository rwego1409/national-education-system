<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StatisticsService;

class ClearStatisticsCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stats:clear 
                            {--region= : Clear cache for specific region ID}
                            {--district= : Clear cache for specific district ID}
                            {--ward= : Clear cache for specific ward ID}
                            {--school= : Clear cache for specific school ID}
                            {--all : Clear all statistics cache}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear statistics cache (all or specific location)';

    protected StatisticsService $statsService;

    /**
     * Create a new command instance.
     */
    public function __construct(StatisticsService $statsService)
    {
        parent::__construct();
        $this->statsService = $statsService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🧹 Clearing statistics cache...');

        if ($this->option('all')) {
            $this->statsService->clearAllStats();
            $this->info('✅ All statistics cache cleared successfully!');
            return Command::SUCCESS;
        }

        $cleared = false;

        if ($regionId = $this->option('region')) {
            $this->statsService->clearRegionStats((int) $regionId);
            $this->info("✅ Region {$regionId} statistics cache cleared!");
            $cleared = true;
        }

        if ($districtId = $this->option('district')) {
            $this->statsService->clearDistrictStats((int) $districtId);
            $this->info("✅ District {$districtId} statistics cache cleared!");
            $cleared = true;
        }

        if ($wardId = $this->option('ward')) {
            $this->statsService->clearWardStats((int) $wardId);
            $this->info("✅ Ward {$wardId} statistics cache cleared!");
            $cleared = true;
        }

        if ($schoolId = $this->option('school')) {
            $this->statsService->clearSchoolStats((int) $schoolId);
            $this->info("✅ School {$schoolId} statistics cache cleared!");
            $cleared = true;
        }

        if (!$cleared) {
            $this->warn('⚠️  No cache cleared. Use --all or specify a location (--region, --district, --ward, --school)');
            $this->line('');
            $this->line('Examples:');
            $this->line('  php artisan stats:clear --all');
            $this->line('  php artisan stats:clear --region=1');
            $this->line('  php artisan stats:clear --district=5');
            $this->line('  php artisan stats:clear --school=10');
            return Command::FAILURE;
        }

        return Command::SUCCESS;
    }
}

