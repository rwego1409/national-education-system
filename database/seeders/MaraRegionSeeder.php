<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;
use App\Models\User;
use App\Models\UserScope;
use Illuminate\Support\Facades\Hash;

class MaraRegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Mara Region
        $mara = Region::firstOrCreate(
            ['code' => 'MARA'],
            [
                'name' => 'Mara Region',
            ]
        );

        // Define all districts with their wards and schools
        $districtsData = [
            [
                'code' => 'BUNDA',
                'name' => 'Bunda District Council',
                'wards' => [
                    [
                        'code' => 'NYERERE',
                        'name' => 'Nyerere Ward',
                        'schools' => [
                            ['code' => 'BUND001', 'name' => 'Nyerere Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BUNDA_WARD',
                        'name' => 'Bunda Ward',
                        'schools' => [
                            ['code' => 'BUND002', 'name' => 'Bunda Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'BUND003', 'name' => 'Bunda Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BUTIMBA',
                        'name' => 'Butimba Ward',
                        'schools' => [
                            ['code' => 'BUND004', 'name' => 'Butimba Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'HUNYARI',
                        'name' => 'Hunyari Ward',
                        'schools' => [
                            ['code' => 'BUND005', 'name' => 'Hunyari Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'BUND006', 'name' => 'Hunyari Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MIHINGO',
                        'name' => 'Mihingo Ward',
                        'schools' => [
                            ['code' => 'BUND007', 'name' => 'Mihingo Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'BUTIAMA',
                'name' => 'Butiama District Council',
                'wards' => [
                    [
                        'code' => 'BUTIAMA_WARD',
                        'name' => 'Butiama Ward',
                        'schools' => [
                            ['code' => 'BUTI001', 'name' => 'Butiama Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'BUTI002', 'name' => 'Butiama Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MWISENGE',
                        'name' => 'Mwisenge Ward',
                        'schools' => [
                            ['code' => 'BUTI003', 'name' => 'Mwisenge Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BUHEMBA',
                        'name' => 'Buhemba Ward',
                        'schools' => [
                            ['code' => 'BUTI004', 'name' => 'Buhemba Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MURIBA',
                        'name' => 'Muriba Ward',
                        'schools' => [
                            ['code' => 'BUTI005', 'name' => 'Muriba Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'KOMUGE',
                        'name' => 'Komuge Ward',
                        'schools' => [
                            ['code' => 'BUTI006', 'name' => 'St. Teresa Girls Secondary School', 'type' => 'secondary', 'ownership' => 'private'],
                            ['code' => 'BUTI007', 'name' => 'Komuge Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'MUSOMA_MC',
                'name' => 'Musoma Municipal Council',
                'wards' => [
                    [
                        'code' => 'MUKENDO',
                        'name' => 'Mukendo Ward',
                        'schools' => [
                            ['code' => 'MUSO_MC001', 'name' => 'Mukendo Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MWIGOBERO',
                        'name' => 'Mwigobero Ward',
                        'schools' => [
                            ['code' => 'MUSO_MC002', 'name' => 'Mwigobero Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'NYAKATO',
                        'name' => 'Nyakato Ward',
                        'schools' => [
                            ['code' => 'MUSO_MC003', 'name' => 'Musoma Technical Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'MUSO_MC004', 'name' => 'Nyakato Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MJI_MPYA',
                        'name' => 'Mji Mpya Ward',
                        'schools' => [
                            ['code' => 'MUSO_MC005', 'name' => 'St. Mary\'s Musoma Secondary School', 'type' => 'secondary', 'ownership' => 'private'],
                            ['code' => 'MUSO_MC006', 'name' => 'Mji Mpya Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'MUSOMA_DC',
                'name' => 'Musoma District Council',
                'wards' => [
                    [
                        'code' => 'KEMONDO',
                        'name' => 'Kemondo Ward',
                        'schools' => [
                            ['code' => 'MUSO_DC001', 'name' => 'St. Joseph\'s Secondary School Kibara', 'type' => 'secondary', 'ownership' => 'private'],
                            ['code' => 'MUSO_DC002', 'name' => 'Kemondo Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BWASI',
                        'name' => 'Bwasi Ward',
                        'schools' => [
                            ['code' => 'MUSO_DC003', 'name' => 'Bwasi Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'SHIRATI',
                        'name' => 'Shirati Ward',
                        'schools' => [
                            ['code' => 'MUSO_DC004', 'name' => 'Shirati Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'MUSO_DC005', 'name' => 'Shirati Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'KABASA',
                        'name' => 'Kabasa Ward',
                        'schools' => [
                            ['code' => 'MUSO_DC006', 'name' => 'Kabasa Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'RORYA',
                'name' => 'Rorya District Council',
                'wards' => [
                    [
                        'code' => 'KYANGOMBE',
                        'name' => 'Kyang\'ombe Ward',
                        'schools' => [
                            ['code' => 'RORY001', 'name' => 'Kyang\'ombe Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'RORY002', 'name' => 'Kyang\'ombe Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BUKURA',
                        'name' => 'Bukura Ward',
                        'schools' => [
                            ['code' => 'RORY003', 'name' => 'Bukura Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'SARE',
                        'name' => 'Sare Ward',
                        'schools' => [
                            ['code' => 'RORY004', 'name' => 'Sare Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'KITEMBE',
                        'name' => 'Kitembe Ward',
                        'schools' => [
                            ['code' => 'RORY005', 'name' => 'St. Ann\'s Rorya Girls Secondary School', 'type' => 'secondary', 'ownership' => 'private'],
                            ['code' => 'RORY006', 'name' => 'Kitembe Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'SERENGETI',
                'name' => 'Serengeti District Council',
                'wards' => [
                    [
                        'code' => 'NATTA',
                        'name' => 'Natta Ward',
                        'schools' => [
                            ['code' => 'SERE001', 'name' => 'Natta Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'ROBANDA',
                        'name' => 'Robanda Ward',
                        'schools' => [
                            ['code' => 'SERE002', 'name' => 'Robanda Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'KISAKA',
                        'name' => 'Kisaka Ward',
                        'schools' => [
                            ['code' => 'SERE003', 'name' => 'Serengeti Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'SERE004', 'name' => 'Kisaka Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MGUNDA',
                        'name' => 'Mgunda Ward',
                        'schools' => [
                            ['code' => 'SERE005', 'name' => 'Kinesi Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'SERE006', 'name' => 'Mgunda Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'TARIME_DC',
                'name' => 'Tarime District Council',
                'wards' => [
                    [
                        'code' => 'NYAMWAGA',
                        'name' => 'Nyamwaga Ward',
                        'schools' => [
                            ['code' => 'TARI_DC001', 'name' => 'Nyamwaga Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'TARI_DC002', 'name' => 'Nyamwaga Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'SUGUTI',
                        'name' => 'Suguti Ward',
                        'schools' => [
                            ['code' => 'TARI_DC003', 'name' => 'Suguti Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'MATONGO',
                        'name' => 'Matongo Ward',
                        'schools' => [
                            ['code' => 'TARI_DC004', 'name' => 'Matongo Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BOMANI',
                        'name' => 'Bomani Ward',
                        'schools' => [
                            ['code' => 'TARI_DC005', 'name' => 'St. Ann\'s Tarime Girls Secondary School', 'type' => 'secondary', 'ownership' => 'private'],
                            ['code' => 'TARI_DC006', 'name' => 'Bomani Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
            [
                'code' => 'TARIME_TC',
                'name' => 'Tarime Town Council',
                'wards' => [
                    [
                        'code' => 'TARIME_TOWN',
                        'name' => 'Tarime Ward',
                        'schools' => [
                            ['code' => 'TARI_TC001', 'name' => 'Tarime Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'TARI_TC002', 'name' => 'Tarime Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'KIORA',
                        'name' => 'Kiora Ward',
                        'schools' => [
                            ['code' => 'TARI_TC003', 'name' => 'Kiora Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'RUBAFU',
                        'name' => 'Rubafu Ward',
                        'schools' => [
                            ['code' => 'TARI_TC004', 'name' => 'Rubafu Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                    [
                        'code' => 'BUNGURERE',
                        'name' => 'Bungurere Ward',
                        'schools' => [
                            ['code' => 'TARI_TC005', 'name' => 'Bungurere Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'TARI_TC006', 'name' => 'Tarime Day Secondary School', 'type' => 'secondary', 'ownership' => 'public'],
                            ['code' => 'TARI_TC007', 'name' => 'Bungurere Primary School', 'type' => 'primary', 'ownership' => 'public'],
                        ]
                    ],
                ]
            ],
        ];

        // Seed each district with wards and schools
        foreach ($districtsData as $districtData) {
            $district = District::firstOrCreate(
                ['code' => $districtData['code']],
                [
                    'name' => $districtData['name'],
                    'region_id' => $mara->id,
                ]
            );

            foreach ($districtData['wards'] as $wardData) {
                $ward = Ward::firstOrCreate(
                    ['code' => $wardData['code']],
                    [
                        'name' => $wardData['name'],
                        'district_id' => $district->id,
                    ]
                );

                foreach ($wardData['schools'] as $schoolData) {
                    School::firstOrCreate(
                        ['school_prem' => $schoolData['code']],
                        [
                            'name' => $schoolData['name'],
                            'type' => $schoolData['type'],
                            'ownership' => $schoolData['ownership'],
                            'district_id' => $district->id,
                            'ward_id' => $ward->id,
                            'region_id' => $mara->id,
                        ]
                    );
                }
            }
        }

        $this->command->info('Mara Region data seeded successfully!');
        $this->command->info(sprintf('Region: %s', $mara->name));
        $this->command->info(sprintf('Districts: %d', count($districtsData)));
        $this->command->info(sprintf('Total Schools: %d', School::whereHas('district', fn($q) => $q->where('region_id', $mara->id))->count()));

        // Seed AEM (Regional) user for Mara
        $this->seedRegionalManager($mara);

        // Seed AET (District) users
        $this->seedDistrictManagers($mara);

        // Seed AEK (Ward) users
        $this->seedWardManagers($mara);

        // Seed Headteachers for each school
        $this->seedHeadteachers($mara);

        // Seed Teachers for each school
        $this->seedTeachers($mara);

        // Seed Students for each school
        $this->seedStudents($mara);

        $this->command->info('All users seeded successfully!');
    }

    /**
     * Seed AEM (Regional Manager) for Mara
     */
    private function seedRegionalManager(Region $mara): void
    {
        $aem = User::firstOrCreate(
            ['email' => 'aem.mara@example.com'],
            [
                'name' => 'AEM Mara Regional Manager',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'status' => 'active',
            ]
        );
        $aem->syncRoles('aem');

        UserScope::updateOrCreate(
            ['user_id' => $aem->id],
            ['region_id' => $mara->id]
        );

        $this->command->info("✓ AEM Mara created: {$aem->email}");
    }

    /**
     * Seed AET (District Managers) for each district
     */
    private function seedDistrictManagers(Region $mara): void
    {
        $districts = District::where('region_id', $mara->id)->get();

        foreach ($districts as $district) {
            $aet = User::firstOrCreate(
                ['email' => 'aet.' . strtolower(str_replace(' ', '_', $district->code)) . '@example.com'],
                [
                    'name' => "AET {$district->name}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]
            );
            $aet->syncRoles('aet');

            UserScope::updateOrCreate(
                ['user_id' => $aet->id],
                [
                    'region_id' => $mara->id,
                    'district_id' => $district->id,
                ]
            );

            $this->command->info("✓ AET created for {$district->name}: {$aet->email}");
        }
    }

    /**
     * Seed AEK (Ward Managers) for each ward
     */
    private function seedWardManagers(Region $mara): void
    {
        $wards = Ward::whereHas('district', fn($q) => $q->where('region_id', $mara->id))->get();

        foreach ($wards as $ward) {
            $aek = User::firstOrCreate(
                ['email' => 'aek.' . strtolower(str_replace(' ', '_', $ward->code)) . '@example.com'],
                [
                    'name' => "AEK {$ward->name}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]
            );
            $aek->syncRoles('aek');

            UserScope::updateOrCreate(
                ['user_id' => $aek->id],
                [
                    'region_id' => $mara->id,
                    'district_id' => $ward->district_id,
                    'ward_id' => $ward->id,
                ]
            );
        }

        $this->command->info("✓ AEK Ward Managers created: " . count($wards));
    }

    /**
     * Seed Headteachers for each school
     */
    private function seedHeadteachers(Region $mara): void
    {
        $schools = School::where('region_id', $mara->id)->get();
        $counter = 1;

        foreach ($schools as $school) {
            $ht = User::firstOrCreate(
                ['email' => 'ht.' . strtolower(str_replace(' ', '_', $school->code)) . '@example.com'],
                [
                    'name' => "Headteacher {$school->name}",
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'status' => 'active',
                ]
            );
            $ht->syncRoles('headteacher');

            UserScope::updateOrCreate(
                ['user_id' => $ht->id],
                [
                    'region_id' => $school->region_id,
                    'district_id' => $school->district_id,
                    'ward_id' => $school->ward_id,
                    'school_id' => $school->id,
                ]
            );

            if ($counter % 10 == 0) {
                $this->command->info("✓ Headteachers created: $counter");
            }
            $counter++;
        }

        $this->command->info("✓ Total Headteachers created: $counter");
    }

    /**
     * Seed Teachers for each school
     */
    private function seedTeachers(Region $mara): void
    {
        $schools = School::where('region_id', $mara->id)->get();
        $teacherCount = 0;
        $firstNames = ['John', 'Mary', 'Peter', 'Sarah', 'James', 'Elizabeth', 'David', 'Anna', 'Michael', 'Jane'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];

        foreach ($schools as $school) {
            // Create 2-3 teachers per school
            $numTeachers = rand(2, 3);

            for ($i = 1; $i <= $numTeachers; $i++) {
                $firstName = $firstNames[array_rand($firstNames)];
                $lastName = $lastNames[array_rand($lastNames)];
                // Use uniqid() to ensure unique TSC numbers
                $tscNumber = 'TSC' . uniqid();

                $teacher = User::firstOrCreate(
                    ['email' => 'teacher.' . strtolower($firstName) . '.' . strtolower($lastName) . '.' . uniqid() . '@example.com'],
                    [
                        'name' => "{$firstName} {$lastName}",
                        'tsc_number' => $tscNumber,
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                        'status' => 'active',
                    ]
                );
                $teacher->syncRoles('teacher');

                UserScope::updateOrCreate(
                    ['user_id' => $teacher->id],
                    [
                        'region_id' => $school->region_id,
                        'district_id' => $school->district_id,
                        'ward_id' => $school->ward_id,
                        'school_id' => $school->id,
                    ]
                );

                $teacherCount++;
            }
        }

        $this->command->info("✓ Total Teachers created: $teacherCount");
    }

    /**
     * Seed Students for each school
     */
    private function seedStudents(Region $mara): void
    {
        $schools = School::where('region_id', $mara->id)->get();
        $studentCount = 0;
        $firstNames = ['Alice', 'Bob', 'Charlie', 'Diana', 'Eve', 'Frank', 'Grace', 'Henry', 'Iris', 'Jack'];
        $lastNames = ['Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez'];

        foreach ($schools as $school) {
            // Create 5-8 students per school
            $numStudents = rand(5, 8);

            for ($i = 1; $i <= $numStudents; $i++) {
                $firstName = $firstNames[array_rand($firstNames)];
                $lastName = $lastNames[array_rand($lastNames)];

                $student = User::firstOrCreate(
                    ['email' => 'student.' . strtolower($firstName) . '.' . strtolower($lastName) . '.' . uniqid() . '@example.com'],
                    [
                        'name' => "{$firstName} {$lastName}",
                        'password' => Hash::make('password'),
                        'email_verified_at' => now(),
                        'status' => 'active',
                    ]
                );
                $student->syncRoles('student');

                UserScope::updateOrCreate(
                    ['user_id' => $student->id],
                    [
                        'region_id' => $school->region_id,
                        'district_id' => $school->district_id,
                        'ward_id' => $school->ward_id,
                        'school_id' => $school->id,
                    ]
                );

                $studentCount++;
            }
        }

        $this->command->info("✓ Total Students created: $studentCount");
    }
}
