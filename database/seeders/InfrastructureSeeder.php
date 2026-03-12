<?php

namespace Database\Seeders;

use App\Models\InfrastructureItem;
use App\Models\School;
use Illuminate\Database\Seeder;

class InfrastructureSeeder extends Seeder
{
    public function run(): void
    {
        // Get all schools
        $schools = School::all();

        // Categories and items to seed
        $categories = [
            'Buildings' => [
                ['name' => 'Main Classroom Block', 'sub_category' => 'Classroom'],
                ['name' => 'Secondary Classroom Block', 'sub_category' => 'Classroom'],
                ['name' => 'Administrator Block', 'sub_category' => 'Office'],
                ['name' => 'Library', 'sub_category' => 'Learning Resource'],
                ['name' => 'Science Laboratory', 'sub_category' => 'Laboratory'],
            ],
            'Facilities' => [
                ['name' => 'Water Tank', 'sub_category' => 'Water'],
                ['name' => 'Toilet Block (Male)', 'sub_category' => 'Sanitation'],
                ['name' => 'Toilet Block (Female)', 'sub_category' => 'Sanitation'],
                ['name' => 'Kitchen', 'sub_category' => 'Food Service'],
                ['name' => 'Dining Hall', 'sub_category' => 'Food Service'],
            ],
            'Equipment' => [
                ['name' => 'Desks and Chairs', 'sub_category' => 'Furniture'],
                ['name' => 'Laboratory Equipment', 'sub_category' => 'Science'],
                ['name' => 'Computer Lab', 'sub_category' => 'ICT'],
                ['name' => 'Projectors', 'sub_category' => 'ICT'],
                ['name' => 'Sports Equipment', 'sub_category' => 'Sports'],
            ],
        ];

        $conditions = ['new', 'good', 'fair', 'poor', 'condemned'];
        $statuses = ['active', 'under_repair', 'condemned'];
        $itemCode = 1000;

        foreach ($schools as $school) {
            // Seed 5-8 infrastructure items per school
            $itemCount = rand(5, 8);
            
            foreach (range(1, $itemCount) as $index) {
                // Pick random category
                $categoryName = array_rand($categories);
                $categoryItems = $categories[$categoryName];
                $item = $categoryItems[array_rand($categoryItems)];

                InfrastructureItem::create([
                    'item_code' => 'INF-' . str_pad($itemCode++, 5, '0', STR_PAD_LEFT),
                    'school_id' => $school->id,
                    'ward_id' => $school->ward_id,
                    'district_id' => $school->district_id,
                    'region_id' => $school->region_id,
                    'category' => $categoryName,
                    'sub_category' => $item['sub_category'],
                    'name' => $item['name'],
                    'condition' => $conditions[array_rand($conditions)],
                    'status' => $statuses[array_rand($statuses)],
                    'quantity' => rand(1, 20),
                    'capacity' => rand(20, 500),
                    'year_built' => rand(1990, 2023),
                    'last_inspection_at' => now()->subDays(rand(1, 365)),
                    'next_maintenance_due' => now()->addDays(rand(30, 365)),
                    'estimated_value' => rand(50000, 5000000),
                    'latitude' => $school->lat ?? null,
                    'longitude' => $school->lng ?? null,
                    'notes' => 'Seeded infrastructure item for ' . $school->name,
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        }

        echo "\n✓ Seeded infrastructure items for " . $schools->count() . " schools\n";
    }
}
