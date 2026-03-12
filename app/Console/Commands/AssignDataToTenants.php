<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;
use App\Models\User;
use App\Models\InfrastructureItem;
use Illuminate\Support\Str;

class AssignDataToTenants extends Command
{
    protected $signature = 'tenants:assign-data 
                            {--dry-run : Show what would be done without making changes}';

    protected $description = 'Assign existing data to tenants based on regions';

    public function handle()
    {
        $dryRun = $this->option('dry-run');
        
        if ($dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $this->info('🔄 Assigning data to tenants...');
        $this->newLine();

        // Get all regions (without tenant scope)
        $regions = Region::withoutGlobalScope('tenant')->get();

        if ($regions->isEmpty()) {
            $this->error('❌ No regions found in database!');
            return 1;
        }

        $this->info("Found {$regions->count()} regions");
        $this->newLine();

        $bar = $this->output->createProgressBar($regions->count());
        $bar->start();

        $stats = [
            'regions' => 0,
            'districts' => 0,
            'wards' => 0,
            'schools' => 0,
            'users' => 0,
            'infrastructure' => 0,
        ];

        foreach ($regions as $region) {
            // Find or create tenant for this region
            $slug = Str::slug($region->name);
            $tenant = Tenant::where('slug', $slug)->first();

            if (!$tenant) {
                if (!$dryRun) {
                    $tenant = Tenant::create([
                        'name' => $region->name . ' Region',
                        'slug' => $slug,
                        'subdomain' => $slug,
                        'is_active' => true,
                    ]);
                    $this->newLine();
                    $this->info("  ✓ Created tenant: {$tenant->name}");
                } else {
                    $this->newLine();
                    $this->line("  [DRY RUN] Would create tenant: {$region->name} Region");
                    $bar->advance();
                    continue;
                }
            }

            // Assign region to tenant
            if (!$dryRun) {
                Region::withoutGlobalScope('tenant')
                    ->where('id', $region->id)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['regions']++;

            // Assign districts
            $districtCount = District::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->count();
            
            if (!$dryRun) {
                District::withoutGlobalScope('tenant')
                    ->where('region_id', $region->id)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['districts'] += $districtCount;

            // Assign wards
            $wardIds = District::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->pluck('id');
            
            $wardCount = Ward::withoutGlobalScope('tenant')
                ->whereIn('district_id', $wardIds)
                ->count();
            
            if (!$dryRun) {
                Ward::withoutGlobalScope('tenant')
                    ->whereIn('district_id', $wardIds)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['wards'] += $wardCount;

            // Assign schools
            $schoolCount = School::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->count();
            
            if (!$dryRun) {
                School::withoutGlobalScope('tenant')
                    ->where('region_id', $region->id)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['schools'] += $schoolCount;

            // Assign users
            $userCount = User::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->count();
            
            if (!$dryRun) {
                User::withoutGlobalScope('tenant')
                    ->where('region_id', $region->id)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['users'] += $userCount;

            // Assign infrastructure
            $infraCount = InfrastructureItem::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->count();
            
            if (!$dryRun) {
                InfrastructureItem::withoutGlobalScope('tenant')
                    ->where('region_id', $region->id)
                    ->update(['tenant_id' => $tenant->id]);
            }
            $stats['infrastructure'] += $infraCount;

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        // Display summary
        $this->info('📊 Assignment Summary:');
        $this->table(
            ['Entity', 'Count'],
            [
                ['Regions', number_format($stats['regions'])],
                ['Districts', number_format($stats['districts'])],
                ['Wards', number_format($stats['wards'])],
                ['Schools', number_format($stats['schools'])],
                ['Users', number_format($stats['users'])],
                ['Infrastructure Items', number_format($stats['infrastructure'])],
            ]
        );

        if ($dryRun) {
            $this->newLine();
            $this->warn('This was a dry run. Run without --dry-run to apply changes.');
        } else {
            $this->newLine();
            $this->info('✅ Data assignment complete!');
            $this->newLine();
            $this->info('🎉 All data has been assigned to tenants based on regions.');
            $this->newLine();
            $this->info('Next steps:');
            $this->line('  1. Test subdomain access: mara.education.go.tz');
            $this->line('  2. Clear caches: php artisan stats:clear --all');
            $this->line('  3. Verify data isolation by visiting different subdomains');
        }

        return 0;
    }
}

