<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StatisticsService;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;

class WarmStatisticsCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'stats:warm 
                            {--level=all : Level to warm (all, national, regional, district, ward, school)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Warm up statistics cache by pre-loading data';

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
        $level = $this->option('level');
        $this->info('🔥 Warming up statistics cache...');
        $this->newLine();

        $startTime = microtime(true);

        switch ($level) {
            case 'all':
                $this->warmAll();
                break;
            case 'national':
                $this->warmNational();
                break;
            case 'regional':
                $this->warmRegional();
                break;
            case 'district':
                $this->warmDistrict();
                break;
            case 'ward':
                $this->warmWard();
                break;
            case 'school':
                $this->warmSchool();
                break;
            default:
                $this->error("Invalid level: {$level}");
                $this->line('Valid levels: all, national, regional, district, ward, school');
                return Command::FAILURE;
        }

        $duration = round(microtime(true) - $startTime, 2);
        $this->newLine();
        $this->info("✅ Cache warming completed in {$duration} seconds!");

        return Command::SUCCESS;
    }

    /**
     * Warm all levels
     */
    private function warmAll(): void
    {
        $this->warmNational();
        $this->warmRegional();
        $this->warmDistrict();
        $this->warmWard();
        $this->warmSchool();
    }

    /**
     * Warm national level cache
     */
    private function warmNational(): void
    {
        $this->line('📊 Warming national statistics...');
        $this->statsService->getSuperAdminStats();
        $this->statsService->getRetiringTeachers(5);
        $this->info('  ✓ National statistics cached');
    }

    /**
     * Warm regional level cache
     */
    private function warmRegional(): void
    {
        $this->line('🗺️  Warming regional statistics...');
        $regions = Region::all();
        
        $bar = $this->output->createProgressBar($regions->count());
        $bar->start();

        foreach ($regions as $region) {
            $this->statsService->getRegionalStats($region->id);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  ✓ {$regions->count()} regional statistics cached");
    }

    /**
     * Warm district level cache
     */
    private function warmDistrict(): void
    {
        $this->line('🏛️  Warming district statistics...');
        $districts = District::all();
        
        $bar = $this->output->createProgressBar($districts->count());
        $bar->start();

        foreach ($districts as $district) {
            $this->statsService->getDistrictStats($district->id);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  ✓ {$districts->count()} district statistics cached");
    }

    /**
     * Warm ward level cache
     */
    private function warmWard(): void
    {
        $this->line('🏘️  Warming ward statistics...');
        $wards = Ward::all();
        
        $bar = $this->output->createProgressBar($wards->count());
        $bar->start();

        foreach ($wards as $ward) {
            $this->statsService->getWardStats($ward->id);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  ✓ {$wards->count()} ward statistics cached");
    }

    /**
     * Warm school level cache
     */
    private function warmSchool(): void
    {
        $this->line('🏫 Warming school statistics...');
        
        // Only warm operational schools to save time
        $schools = School::where('status', 'operational')->get();
        
        $bar = $this->output->createProgressBar($schools->count());
        $bar->start();

        foreach ($schools as $school) {
            $this->statsService->getSchoolStats($school->id);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("  ✓ {$schools->count()} school statistics cached");
    }
}

