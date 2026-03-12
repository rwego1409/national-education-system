<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;
use Illuminate\Support\Str;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🏢 Creating tenants for all 31 Tanzania regions...');

        $regions = [
            'Arusha',
            'Dar es Salaam',
            'Dodoma',
            'Geita',
            'Iringa',
            'Kagera',
            'Katavi',
            'Kigoma',
            'Kilimanjaro',
            'Lindi',
            'Manyara',
            'Mara',
            'Mbeya',
            'Morogoro',
            'Mtwara',
            'Mwanza',
            'Njombe',
            'Pemba Kaskazini',
            'Pemba Kusini',
            'Pwani',
            'Rukwa',
            'Ruvuma',
            'Shinyanga',
            'Simiyu',
            'Singida',
            'Songwe',
            'Tabora',
            'Tanga',
            'Zanzibar Kaskazini',
            'Zanzibar Kusini',
            'Zanzibar Mjini Magharibi',
        ];

        foreach ($regions as $regionName) {
            $slug = Str::slug($regionName);
            
            $tenant = Tenant::create([
                'name' => $regionName . ' Region',
                'slug' => $slug,
                'subdomain' => $slug,
                'is_active' => true,
            ]);

            $this->command->info("✓ Created tenant: {$tenant->name} → {$tenant->subdomain}.education.go.tz");
        }

        $this->command->newLine();
        $this->command->info('✅ Successfully created ' . count($regions) . ' tenants!');
        $this->command->newLine();
        
        // Display sample URLs
        $this->command->info('📍 Sample tenant URLs:');
        $sampleTenants = Tenant::limit(5)->get();
        foreach ($sampleTenants as $tenant) {
            $this->command->line("   {$tenant->name}: https://{$tenant->subdomain}.education.go.tz");
        }
    }
}

