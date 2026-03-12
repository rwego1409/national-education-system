<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;

class GeoSeeder extends Seeder
{
    public function run(): void
    {
        // Create a sample region/district/ward and a school for testing
        $region = Region::firstOrCreate(
            ['code' => 'R001'],
            [
                'name' => 'Sample Region',
                'prem_node' => 'REG-001',
            ]
        );

        $district = District::firstOrCreate(
            ['code' => 'D001'],
            [
                'name' => 'Sample District',
                'region_id' => $region->id,
                'prem_node' => 'DIS-001',
            ]
        );

        $ward = Ward::firstOrCreate(
            ['code' => 'W001'],
            [
                'name' => 'Sample Ward',
                'district_id' => $district->id,
                'prem_node' => 'WARD-001',
            ]
        );

        $school = School::firstOrCreate(
            ['emis_code' => 'S00001'],
            [
                'name' => 'Sample School',
                'ward_id' => $ward->id,
                'district_id' => $district->id,
                'region_id' => $region->id,
                'school_prem' => 'SCH-001',
                'level' => 'primary',
            ]
        );
    }
}

