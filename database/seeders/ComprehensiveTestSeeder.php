<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use App\Models\School;
use App\Models\InfrastructureItem;
use App\Models\UserScope;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class ComprehensiveTestSeeder extends Seeder
{
    /**
     * Run the comprehensive test data seeder
     * This creates a complete hierarchical structure for testing
     */
    public function run(): void
    {
        $this->command->info('🚀 Starting Comprehensive Test Data Seeder...');

        // Step 1: Create Roles
        $this->createRoles();

        // Step 2: Create Super Admin
        $superAdmin = $this->createSuperAdmin();

        // Step 3: Create Mara Region Hierarchy
        $maraData = $this->createMaraRegion();

        // Step 4: Create Kilimanjaro Region Hierarchy (for comparison testing)
        $kilimanjaroData = $this->createKilimanjaroRegion();

        // Step 5: Create Users at all levels
        $this->createHierarchicalUsers($maraData, $kilimanjaroData);

        // Step 6: Create Teachers and Students
        $this->createTeachersAndStudents($maraData, $kilimanjaroData);

        // Step 7: Create Infrastructure
        $this->createInfrastructure($maraData, $kilimanjaroData);

        // Step 8: Create Assets
        $this->createAssets($maraData, $kilimanjaroData);

        $this->command->info('✅ Comprehensive Test Data Seeded Successfully!');
        $this->printTestAccounts();
    }

    /**
     * Create all roles
     */
    private function createRoles()
    {
        $this->command->info('📝 Creating roles...');

        $roles = [
            'super_admin',    // National level
            'aem',            // Regional Education Manager
            'aet',            // District Education Officer
            'aek',            // Ward Education Officer
            'headteacher',    // School Head
            'teacher',        // Teacher
            'student',        // Student
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        $this->command->info('✅ Roles created');
    }

    /**
     * Create Super Admin
     */
    private function createSuperAdmin()
    {
        $this->command->info('👤 Creating Super Admin...');

        $admin = User::updateOrCreate(
            ['email' => 'admin@moest.go.tz'],
            [
                'name' => 'Super Administrator',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('super_admin');

        $this->command->info('✅ Super Admin created: admin@moest.go.tz');
        return $admin;
    }

    /**
     * Create Mara Region complete hierarchy
     */
    private function createMaraRegion()
    {
        $this->command->info('🏛️ Creating Mara Region hierarchy...');

        // Region
        $mara = Region::updateOrCreate(
            ['code' => 'MR'],
            ['name' => 'Mara', 'description' => 'Mara Region']
        );

        // Districts in Mara
        $musoma = District::updateOrCreate(
            ['code' => 'MR-01'],
            ['name' => 'Musoma Urban', 'region_id' => $mara->id, 'description' => 'Musoma Urban District']
        );

        $bunda = District::updateOrCreate(
            ['code' => 'MR-02'],
            ['name' => 'Bunda', 'region_id' => $mara->id, 'description' => 'Bunda District']
        );

        $tarime = District::updateOrCreate(
            ['code' => 'MR-03'],
            ['name' => 'Tarime', 'region_id' => $mara->id, 'description' => 'Tarime District']
        );

        // Wards in Musoma Urban
        $nyamuswa = Ward::updateOrCreate(
            ['code' => 'MR-01-01'],
            ['name' => 'Nyamuswa', 'district_id' => $musoma->id]
        );

        $makoko = Ward::updateOrCreate(
            ['code' => 'MR-01-02'],
            ['name' => 'Makoko', 'district_id' => $musoma->id]
        );

        // Wards in Bunda
        $bundaMjini = Ward::updateOrCreate(
            ['code' => 'MR-02-01'],
            ['name' => 'Bunda Mjini', 'district_id' => $bunda->id]
        );

        // Wards in Tarime
        $tarimeMjini = Ward::updateOrCreate(
            ['code' => 'MR-03-01'],
            ['name' => 'Tarime Mjini', 'district_id' => $tarime->id]
        );

        // Schools in Nyamuswa Ward
        $nyamuswaPrimary = School::updateOrCreate(
            ['code' => 'MR-01-01-PS-001'],
            [
                'name' => 'Nyamuswa Primary School',
                'type' => 'primary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 12,
                'region_id' => $mara->id,
                'district_id' => $musoma->id,
                'ward_id' => $nyamuswa->id,
            ]
        );

        $nyamuswaSecondary = School::updateOrCreate(
            ['code' => 'MR-01-01-SS-001'],
            [
                'name' => 'Nyamuswa Secondary School',
                'type' => 'secondary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 18,
                'region_id' => $mara->id,
                'district_id' => $musoma->id,
                'ward_id' => $nyamuswa->id,
            ]
        );

        // Schools in Makoko Ward
        $makokoPrimary = School::updateOrCreate(
            ['code' => 'MR-01-02-PS-001'],
            [
                'name' => 'Makoko Primary School',
                'type' => 'primary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 8,
                'region_id' => $mara->id,
                'district_id' => $musoma->id,
                'ward_id' => $makoko->id,
            ]
        );

        // Schools in Bunda
        $bundaPrimary = School::updateOrCreate(
            ['code' => 'MR-02-01-PS-001'],
            [
                'name' => 'Bunda Primary School',
                'type' => 'primary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 15,
                'region_id' => $mara->id,
                'district_id' => $bunda->id,
                'ward_id' => $bundaMjini->id,
            ]
        );

        // Schools in Tarime
        $tarimePrimary = School::updateOrCreate(
            ['code' => 'MR-03-01-PS-001'],
            [
                'name' => 'Tarime Primary School',
                'type' => 'primary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 10,
                'region_id' => $mara->id,
                'district_id' => $tarime->id,
                'ward_id' => $tarimeMjini->id,
            ]
        );

        $this->command->info('✅ Mara Region created with 3 districts, 4 wards, 5 schools');

        return [
            'region' => $mara,
            'districts' => [$musoma, $bunda, $tarime],
            'wards' => [$nyamuswa, $makoko, $bundaMjini, $tarimeMjini],
            'schools' => [$nyamuswaPrimary, $nyamuswaSecondary, $makokoPrimary, $bundaPrimary, $tarimePrimary],
        ];
    }

    /**
     * Create Kilimanjaro Region for comparison testing
     */
    private function createKilimanjaroRegion()
    {
        $this->command->info('🏔️ Creating Kilimanjaro Region hierarchy...');

        // Region
        $kilimanjaro = Region::updateOrCreate(
            ['code' => 'KL'],
            ['name' => 'Kilimanjaro', 'description' => 'Kilimanjaro Region']
        );

        // District in Kilimanjaro
        $moshi = District::updateOrCreate(
            ['code' => 'KL-01'],
            ['name' => 'Moshi Urban', 'region_id' => $kilimanjaro->id, 'description' => 'Moshi Urban District']
        );

        // Ward in Moshi
        $moshiMjini = Ward::updateOrCreate(
            ['code' => 'KL-01-01'],
            ['name' => 'Moshi Mjini', 'district_id' => $moshi->id]
        );

        // School in Moshi
        $moshiPrimary = School::updateOrCreate(
            ['code' => 'KL-01-01-PS-001'],
            [
                'name' => 'Moshi Primary School',
                'type' => 'primary',
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => 20,
                'region_id' => $kilimanjaro->id,
                'district_id' => $moshi->id,
                'ward_id' => $moshiMjini->id,
            ]
        );

        $this->command->info('✅ Kilimanjaro Region created with 1 district, 1 ward, 1 school');

        return [
            'region' => $kilimanjaro,
            'districts' => [$moshi],
            'wards' => [$moshiMjini],
            'schools' => [$moshiPrimary],
        ];
    }

    /**
     * Create hierarchical users at all levels
     */
    private function createHierarchicalUsers($maraData, $kilimanjaroData)
    {
        $this->command->info('👥 Creating hierarchical users...');

        // === MARA REGION USERS ===

        // 1. Regional Manager - Mara
        $maraManager = User::updateOrCreate(
            ['email' => 'aem@mara.go.tz'],
            [
                'name' => 'Juma Mwita',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123001',
            ]
        );
        $maraManager->assignRole('aem');
        UserScope::updateOrCreate(
            ['user_id' => $maraManager->id],
            ['region_id' => $maraData['region']->id]
        );

        // 2. District Manager - Musoma Urban
        $musomaManager = User::updateOrCreate(
            ['email' => 'aet@musoma.go.tz'],
            [
                'name' => 'Grace Nyerere',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123002',
            ]
        );
        $musomaManager->assignRole('aet');
        UserScope::updateOrCreate(
            ['user_id' => $musomaManager->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
            ]
        );

        // 3. District Manager - Bunda
        $bundaManager = User::updateOrCreate(
            ['email' => 'aet@bunda.go.tz'],
            [
                'name' => 'Peter Magesa',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123003',
            ]
        );
        $bundaManager->assignRole('aet');
        UserScope::updateOrCreate(
            ['user_id' => $bundaManager->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][1]->id,
            ]
        );

        // 4. Ward Officer - Nyamuswa
        $nyamuswaOfficer = User::updateOrCreate(
            ['email' => 'aek@nyamuswa.go.tz'],
            [
                'name' => 'Mary Wambura',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123004',
            ]
        );
        $nyamuswaOfficer->assignRole('aek');
        UserScope::updateOrCreate(
            ['user_id' => $nyamuswaOfficer->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
                'ward_id' => $maraData['wards'][0]->id,
            ]
        );

        // 5. School Head - Nyamuswa Primary
        $nyamuswaHead = User::updateOrCreate(
            ['email' => 'head@nyamuswaprimary.sc.tz'],
            [
                'name' => 'John Chacha',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123005',
                'tsc_number' => 'TSC-MR-2024-001',
            ]
        );
        $nyamuswaHead->assignRole('headteacher');
        UserScope::updateOrCreate(
            ['user_id' => $nyamuswaHead->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
                'ward_id' => $maraData['wards'][0]->id,
                'school_id' => $maraData['schools'][0]->id,
            ]
        );

        // 6. School Head - Nyamuswa Secondary
        $nyamuswaSecHead = User::updateOrCreate(
            ['email' => 'head@nyamuswasecondary.sc.tz'],
            [
                'name' => 'Elizabeth Masanja',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123006',
                'tsc_number' => 'TSC-MR-2024-002',
            ]
        );
        $nyamuswaSecHead->assignRole('headteacher');
        UserScope::updateOrCreate(
            ['user_id' => $nyamuswaSecHead->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
                'ward_id' => $maraData['wards'][0]->id,
                'school_id' => $maraData['schools'][1]->id,
            ]
        );

        // 7. School Head - Bunda Primary
        $bundaHead = User::updateOrCreate(
            ['email' => 'head@bundaprimary.sc.tz'],
            [
                'name' => 'Joseph Makori',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768123007',
                'tsc_number' => 'TSC-MR-2024-003',
            ]
        );
        $bundaHead->assignRole('headteacher');
        UserScope::updateOrCreate(
            ['user_id' => $bundaHead->id],
            [
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][1]->id,
                'ward_id' => $maraData['wards'][2]->id,
                'school_id' => $maraData['schools'][3]->id,
            ]
        );

        // === KILIMANJARO REGION USERS ===

        // 8. Regional Manager - Kilimanjaro
        $kiliManager = User::updateOrCreate(
            ['email' => 'aem@kilimanjaro.go.tz'],
            [
                'name' => 'James Lyimo',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768124001',
            ]
        );
        $kiliManager->assignRole('aem');
        UserScope::updateOrCreate(
            ['user_id' => $kiliManager->id],
            ['region_id' => $kilimanjaroData['region']->id]
        );

        // 9. District Manager - Moshi
        $moshiManager = User::updateOrCreate(
            ['email' => 'aet@moshi.go.tz'],
            [
                'name' => 'Anna Moshi',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768124002',
            ]
        );
        $moshiManager->assignRole('aet');
        UserScope::updateOrCreate(
            ['user_id' => $moshiManager->id],
            [
                'region_id' => $kilimanjaroData['region']->id,
                'district_id' => $kilimanjaroData['districts'][0]->id,
            ]
        );

        // 10. School Head - Moshi Primary
        $moshiHead = User::updateOrCreate(
            ['email' => 'head@moshiprimary.sc.tz'],
            [
                'name' => 'David Kisamo',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'phone' => '+255768124003',
                'tsc_number' => 'TSC-KL-2024-001',
            ]
        );
        $moshiHead->assignRole('headteacher');
        UserScope::updateOrCreate(
            ['user_id' => $moshiHead->id],
            [
                'region_id' => $kilimanjaroData['region']->id,
                'district_id' => $kilimanjaroData['districts'][0]->id,
                'ward_id' => $kilimanjaroData['wards'][0]->id,
                'school_id' => $kilimanjaroData['schools'][0]->id,
            ]
        );

        $this->command->info('✅ Created 10 hierarchical users');
    }

    /**
     * Create teachers and students
     */
    private function createTeachersAndStudents($maraData, $kilimanjaroData)
    {
        $this->command->info('👨‍🏫 Creating teachers and students...');

        // === NYAMUSWA PRIMARY SCHOOL ===
        $school = $maraData['schools'][0];

        // Teachers at Nyamuswa Primary
        for ($i = 1; $i <= 5; $i++) {
            $teacher = User::create([
                'name' => "Teacher {$i} Nyamuswa",
                'email' => "teacher{$i}@nyamuswaprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'tsc_number' => "TSC-MR-NP-{$i}",
                'phone' => "+25576812300{$i}",
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $teacher->assignRole('teacher');
            UserScope::create([
                'user_id' => $teacher->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
                'ward_id' => $maraData['wards'][0]->id,
                'school_id' => $school->id,
            ]);
        }

        // Students at Nyamuswa Primary
        for ($i = 1; $i <= 20; $i++) {
            $student = User::create([
                'name' => "Student {$i} Nyamuswa",
                'email' => "student{$i}@nyamuswaprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'dob' => now()->subYears(rand(7, 13)),
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $student->assignRole('student');
            UserScope::create([
                'user_id' => $student->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][0]->id,
                'ward_id' => $maraData['wards'][0]->id,
                'school_id' => $school->id,
            ]);
        }

        // === BUNDA PRIMARY SCHOOL ===
        $bundaSchool = $maraData['schools'][3];

        // Teachers at Bunda Primary
        for ($i = 1; $i <= 3; $i++) {
            $teacher = User::create([
                'name' => "Teacher {$i} Bunda",
                'email' => "teacher{$i}@bundaprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'tsc_number' => "TSC-MR-BP-{$i}",
                'phone' => "+25576812400{$i}",
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $teacher->assignRole('teacher');
            UserScope::create([
                'user_id' => $teacher->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][1]->id,
                'ward_id' => $maraData['wards'][2]->id,
                'school_id' => $bundaSchool->id,
            ]);
        }

        // Students at Bunda Primary
        for ($i = 1; $i <= 15; $i++) {
            $student = User::create([
                'name' => "Student {$i} Bunda",
                'email' => "student{$i}@bundaprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'dob' => now()->subYears(rand(7, 13)),
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $student->assignRole('student');
            UserScope::create([
                'user_id' => $student->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $maraData['districts'][1]->id,
                'ward_id' => $maraData['wards'][2]->id,
                'school_id' => $bundaSchool->id,
            ]);
        }

        // === MOSHI PRIMARY SCHOOL (Kilimanjaro) ===
        $moshiSchool = $kilimanjaroData['schools'][0];

        // Teachers at Moshi Primary
        for ($i = 1; $i <= 4; $i++) {
            $teacher = User::create([
                'name' => "Teacher {$i} Moshi",
                'email' => "teacher{$i}@moshiprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'tsc_number' => "TSC-KL-MP-{$i}",
                'phone' => "+25576812500{$i}",
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $teacher->assignRole('teacher');
            UserScope::create([
                'user_id' => $teacher->id,
                'region_id' => $kilimanjaroData['region']->id,
                'district_id' => $kilimanjaroData['districts'][0]->id,
                'ward_id' => $kilimanjaroData['wards'][0]->id,
                'school_id' => $moshiSchool->id,
            ]);
        }

        // Students at Moshi Primary
        for ($i = 1; $i <= 25; $i++) {
            $student = User::create([
                'name' => "Student {$i} Moshi",
                'email' => "student{$i}@moshiprimary.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'dob' => now()->subYears(rand(7, 13)),
                'gender' => $i % 2 == 0 ? 'F' : 'M',
            ]);
            $student->assignRole('student');
            UserScope::create([
                'user_id' => $student->id,
                'region_id' => $kilimanjaroData['region']->id,
                'district_id' => $kilimanjaroData['districts'][0]->id,
                'ward_id' => $kilimanjaroData['wards'][0]->id,
                'school_id' => $moshiSchool->id,
            ]);
        }

        $this->command->info('✅ Created 12 teachers and 60 students across 3 schools');
    }

    /**
     * Create infrastructure items
     */
    private function createInfrastructure($maraData, $kilimanjaroData)
    {
        $this->command->info('🏗️ Creating infrastructure items...');

        // Infrastructure at Nyamuswa Primary
        $school = $maraData['schools'][0];
        InfrastructureItem::create([
            'item_code' => 'MR-NP-CLASS-001',
            'school_id' => $school->id,
            'ward_id' => $maraData['wards'][0]->id,
            'district_id' => $maraData['districts'][0]->id,
            'region_id' => $maraData['region']->id,
            'category' => 'Classroom',
            'sub_category' => 'Standard Classroom',
            'name' => 'Standard 1 Classroom',
            'condition' => 'good',
            'status' => 'active',
            'quantity' => 1,
            'capacity' => 40,
            'year_built' => 2015,
        ]);

        InfrastructureItem::create([
            'item_code' => 'MR-NP-LAT-001',
            'school_id' => $school->id,
            'ward_id' => $maraData['wards'][0]->id,
            'district_id' => $maraData['districts'][0]->id,
            'region_id' => $maraData['region']->id,
            'category' => 'Sanitation',
            'sub_category' => 'Latrine',
            'name' => 'Girls Latrine Block',
            'condition' => 'fair',
            'status' => 'active',
            'quantity' => 1,
            'capacity' => 20,
            'year_built' => 2010,
        ]);

        // Infrastructure at Bunda Primary
        $bundaSchool = $maraData['schools'][3];
        InfrastructureItem::create([
            'item_code' => 'MR-BP-CLASS-001',
            'school_id' => $bundaSchool->id,
            'ward_id' => $maraData['wards'][2]->id,
            'district_id' => $maraData['districts'][1]->id,
            'region_id' => $maraData['region']->id,
            'category' => 'Classroom',
            'sub_category' => 'Standard Classroom',
            'name' => 'Standard 2 Classroom',
            'condition' => 'good',
            'status' => 'active',
            'quantity' => 1,
            'capacity' => 35,
            'year_built' => 2018,
        ]);

        // Infrastructure at Moshi Primary
        $moshiSchool = $kilimanjaroData['schools'][0];
        InfrastructureItem::create([
            'item_code' => 'KL-MP-CLASS-001',
            'school_id' => $moshiSchool->id,
            'ward_id' => $kilimanjaroData['wards'][0]->id,
            'district_id' => $kilimanjaroData['districts'][0]->id,
            'region_id' => $kilimanjaroData['region']->id,
            'category' => 'Classroom',
            'sub_category' => 'Science Lab',
            'name' => 'Chemistry Laboratory',
            'condition' => 'new',
            'status' => 'active',
            'quantity' => 1,
            'capacity' => 30,
            'year_built' => 2023,
        ]);

        $this->command->info('✅ Created 4 infrastructure items');
    }

    /**
     * Create sample assets (movable items)
     */
    private function createAssets($maraData, $kilimanjaroData)
    {
        $this->command->info("\n📦 Creating Assets...");
        $superAdmin = User::where('email', 'admin@moest.go.tz')->first();

        // Nyamuswa Primary Assets
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-COMP-001',
            'school_id' => $maraData['schools'][0]->id, // Nyamuswa Primary
            'ward_id' => $maraData['wards'][0]->id, // Nyamuswa
            'district_id' => $maraData['districts'][0]->id, // Musoma Urban
            'region_id' => $maraData['region']->id,
            'category' => 'ICT Equipment',
            'sub_category' => 'Desktop Computer',
            'name' => 'Dell OptiPlex 3050',
            'brand' => 'Dell',
            'model' => 'OptiPlex 3050',
            'serial_number' => 'DL-2024-001',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 10,
            'unit_value' => 1500000.00,
            'purchase_date' => '2023-01-15',
            'location_description' => 'Computer Lab',
            'created_by' => $superAdmin->id,
        ]);

        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-FURN-001',
            'school_id' => $maraData['schools'][0]->id, // Nyamuswa Primary
            'ward_id' => $maraData['wards'][0]->id, // Nyamuswa
            'district_id' => $maraData['districts'][0]->id, // Musoma Urban
            'region_id' => $maraData['region']->id,
            'category' => 'Furniture',
            'sub_category' => 'Student Desk',
            'name' => 'Wooden Student Desk & Chair Set',
            'condition' => 'fair',
            'status' => 'in_use',
            'quantity' => 150,
            'unit_value' => 85000.00,
            'purchase_date' => '2021-06-10',
            'location_description' => 'Various Classrooms',
            'created_by' => $superAdmin->id,
        ]);

        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-BOOK-001',
            'school_id' => $maraData['schools'][0]->id, // Nyamuswa Primary
            'ward_id' => $maraData['wards'][0]->id, // Nyamuswa
            'district_id' => $maraData['districts'][0]->id, // Musoma Urban
            'region_id' => $maraData['region']->id,
            'category' => 'Books & Learning Materials',
            'sub_category' => 'Textbook',
            'name' => 'Standard 5 Mathematics Textbook',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 200,
            'unit_value' => 15000.00,
            'purchase_date' => '2024-01-05',
            'location_description' => 'Library',
            'created_by' => $superAdmin->id,
        ]);

        // Nyamuswa Secondary Assets
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-002-LAB-001',
            'school_id' => $maraData['schools'][1]->id, // Nyamuswa Secondary
            'ward_id' => $maraData['wards'][0]->id, // Nyamuswa
            'district_id' => $maraData['districts'][0]->id, // Musoma Urban
            'region_id' => $maraData['region']->id,
            'category' => 'Laboratory Equipment',
            'sub_category' => 'Microscope',
            'name' => 'Binocular Microscope 400x',
            'brand' => 'Olympus',
            'model' => 'CX23',
            'condition' => 'excellent',
            'status' => 'in_use',
            'quantity' => 5,
            'unit_value' => 2500000.00,
            'purchase_date' => '2023-08-20',
            'location_description' => 'Biology Lab',
            'created_by' => $superAdmin->id,
        ]);

        // Bunda Primary Assets
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-02-003-SPORT-001',
            'school_id' => $maraData['schools'][3]->id, // Bunda Primary
            'ward_id' => $maraData['wards'][2]->id, // Bunda Mjini
            'district_id' => $maraData['districts'][1]->id, // Bunda
            'region_id' => $maraData['region']->id,
            'category' => 'Sports Equipment',
            'sub_category' => 'Football',
            'name' => 'Official Match Football',
            'brand' => 'Nike',
            'model' => 'Premier League',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 10,
            'unit_value' => 65000.00,
            'purchase_date' => '2024-03-10',
            'location_description' => 'Sports Store',
            'created_by' => $superAdmin->id,
        ]);

        // Moshi Primary Assets
        \App\Models\Asset::create([
            'asset_code' => 'KL-01-01-004-COMP-001',
            'school_id' => $kilimanjaroData['schools'][0]->id, // Moshi Primary
            'ward_id' => $kilimanjaroData['wards'][0]->id, // Kiusa/Moshi Mjini
            'district_id' => $kilimanjaroData['districts'][0]->id, // Moshi Urban
            'region_id' => $kilimanjaroData['region']->id,
            'category' => 'ICT Equipment',
            'sub_category' => 'Printer',
            'name' => 'HP LaserJet Pro M404',
            'brand' => 'HP',
            'model' => 'M404dn',
            'serial_number' => 'HP-2024-045',
            'condition' => 'new',
            'status' => 'in_use',
            'quantity' => 2,
            'unit_value' => 1200000.00,
            'purchase_date' => '2024-09-01',
            'warranty_expiry' => '2025-09-01',
            'location_description' => 'Administration Office',
            'created_by' => $superAdmin->id,
        ]);

        $count = \App\Models\Asset::count();
        $this->command->info("✅ Created {$count} assets");
    }

    /**
     * Print test accounts for easy reference
     */
    private function printTestAccounts()
    {
        $this->command->info("\n" . str_repeat('=', 80));
        $this->command->info('📋 TEST ACCOUNTS (Password: password for all)');
        $this->command->info(str_repeat('=', 80));

        $this->command->info("\n🔑 SUPER ADMIN:");
        $this->command->info("   Email: admin@moest.go.tz");
        $this->command->info("   Access: ALL regions, districts, wards, schools");

        $this->command->info("\n🏛️ MARA REGION HIERARCHY:");
        $this->command->info("   Regional Manager:  aem@mara.go.tz (Sees: All Mara)");
        $this->command->info("   District Manager:  aet@musoma.go.tz (Sees: Musoma Urban only)");
        $this->command->info("   District Manager:  aet@bunda.go.tz (Sees: Bunda only)");
        $this->command->info("   Ward Officer:      aek@nyamuswa.go.tz (Sees: Nyamuswa ward only)");
        $this->command->info("   School Head:       head@nyamuswaprimary.sc.tz (Sees: Nyamuswa Primary only)");
        $this->command->info("   School Head:       head@nyamuswasecondary.sc.tz (Sees: Nyamuswa Secondary only)");
        $this->command->info("   School Head:       head@bundaprimary.sc.tz (Sees: Bunda Primary only)");

        $this->command->info("\n🏔️ KILIMANJARO REGION HIERARCHY:");
        $this->command->info("   Regional Manager:  aem@kilimanjaro.go.tz (Sees: All Kilimanjaro)");
        $this->command->info("   District Manager:  aet@moshi.go.tz (Sees: Moshi Urban only)");
        $this->command->info("   School Head:       head@moshiprimary.sc.tz (Sees: Moshi Primary only)");

        $this->command->info("\n👨‍🏫 TEACHERS (per school):");
        $this->command->info("   teacher1@nyamuswaprimary.sc.tz ... teacher5@nyamuswaprimary.sc.tz");
        $this->command->info("   teacher1@bundaprimary.sc.tz ... teacher3@bundaprimary.sc.tz");
        $this->command->info("   teacher1@moshiprimary.sc.tz ... teacher4@moshiprimary.sc.tz");

        $this->command->info("\n🎓 STUDENTS (per school):");
        $this->command->info("   student1@nyamuswaprimary.sc.tz ... student20@nyamuswaprimary.sc.tz");
        $this->command->info("   student1@bundaprimary.sc.tz ... student15@bundaprimary.sc.tz");
        $this->command->info("   student1@moshiprimary.sc.tz ... student25@moshiprimary.sc.tz");

        $this->command->info("\n✅ Total Users Created: " . User::count());
        $this->command->info("✅ Total Schools: " . School::count());
        $this->command->info("✅ Total Infrastructure Items: " . InfrastructureItem::count());
        $this->command->info("✅ Total Assets: " . \App\Models\Asset::count());
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-COMP-001',
            'school_id' => $nyamuswaPrimary->id,
            'ward_id' => $nyamuswa->id,
            'district_id' => $musomaUrban->id,
            'region_id' => $mara->id,
            'category' => 'ICT Equipment',
            'sub_category' => 'Desktop Computer',
            'name' => 'Dell OptiPlex 3050',
            'brand' => 'Dell',
            'model' => 'OptiPlex 3050',
            'serial_number' => 'DL-2024-001',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 10,
            'unit_value' => 1500000.00,
            'purchase_date' => '2023-01-15',
            'location_description' => 'Computer Lab',
            'created_by' => $superAdmin->id,
        ]);

        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-FURN-001',
            'school_id' => $nyamuswaPrimary->id,
            'ward_id' => $nyamuswa->id,
            'district_id' => $musomaUrban->id,
            'region_id' => $mara->id,
            'category' => 'Furniture',
            'sub_category' => 'Student Desk',
            'name' => 'Wooden Student Desk & Chair Set',
            'condition' => 'fair',
            'status' => 'in_use',
            'quantity' => 150,
            'unit_value' => 85000.00,
            'purchase_date' => '2021-06-10',
            'location_description' => 'Various Classrooms',
            'created_by' => $superAdmin->id,
        ]);

        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-001-BOOK-001',
            'school_id' => $nyamuswaPrimary->id,
            'ward_id' => $nyamuswa->id,
            'district_id' => $musomaUrban->id,
            'region_id' => $mara->id,
            'category' => 'Books & Learning Materials',
            'sub_category' => 'Textbook',
            'name' => 'Standard 5 Mathematics Textbook',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 200,
            'unit_value' => 15000.00,
            'purchase_date' => '2024-01-05',
            'location_description' => 'Library',
            'created_by' => $superAdmin->id,
        ]);

        // Nyamuswa Secondary Assets
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-01-002-LAB-001',
            'school_id' => $nyamuswaSecondary->id,
            'ward_id' => $nyamuswa->id,
            'district_id' => $musomaUrban->id,
            'region_id' => $mara->id,
            'category' => 'Laboratory Equipment',
            'sub_category' => 'Microscope',
            'name' => 'Binocular Microscope 400x',
            'brand' => 'Olympus',
            'model' => 'CX23',
            'condition' => 'excellent',
            'status' => 'in_use',
            'quantity' => 5,
            'unit_value' => 2500000.00,
            'purchase_date' => '2023-08-20',
            'location_description' => 'Biology Lab',
            'created_by' => $superAdmin->id,
        ]);

        // Bunda Primary Assets
        \App\Models\Asset::create([
            'asset_code' => 'MR-01-02-003-SPORT-001',
            'school_id' => $bundaPrimary->id,
            'ward_id' => $bundaCentral->id,
            'district_id' => $bunda->id,
            'region_id' => $mara->id,
            'category' => 'Sports Equipment',
            'sub_category' => 'Football',
            'name' => 'Official Match Football',
            'brand' => 'Nike',
            'model' => 'Premier League',
            'condition' => 'good',
            'status' => 'in_use',
            'quantity' => 10,
            'unit_value' => 65000.00,
            'purchase_date' => '2024-03-10',
            'location_description' => 'Sports Store',
            'created_by' => $superAdmin->id,
        ]);

        // Moshi Primary Assets
        \App\Models\Asset::create([
            'asset_code' => 'KL-01-01-004-COMP-001',
            'school_id' => $moshiprimary->id,
            'ward_id' => $kiusaWard->id,
            'district_id' => $moshiUrban->id,
            'region_id' => $kilimanjaro->id,
            'category' => 'ICT Equipment',
            'sub_category' => 'Printer',
            'name' => 'HP LaserJet Pro M404',
            'brand' => 'HP',
            'model' => 'M404dn',
            'serial_number' => 'HP-2024-045',
            'condition' => 'new',
            'status' => 'in_use',
            'quantity' => 2,
            'unit_value' => 1200000.00,
            'purchase_date' => '2024-09-01',
            'warranty_expiry' => '2025-09-01',
            'location_description' => 'Administration Office',
            'created_by' => $superAdmin->id,
        ]);

        $this->command->info("\n" . str_repeat('=', 80));
        $this->command->info('🧪 TEST SCENARIOS:');
        $this->command->info(str_repeat('=', 80));
        $this->command->info("1. Login as aem@mara.go.tz → Should see ALL Mara data (3 districts)");
        $this->command->info("2. Login as aet@musoma.go.tz → Should see ONLY Musoma data");
        $this->command->info("3. Login as aet@bunda.go.tz → Should see ONLY Bunda data");
        $this->command->info("4. Login as head@nyamuswaprimary.sc.tz → Should see ONLY Nyamuswa Primary");
        $this->command->info("5. Login as aem@kilimanjaro.go.tz → Should see ONLY Kilimanjaro (NOT Mara)");
        $this->command->info("6. Try to edit a Kilimanjaro school as aem@mara.go.tz → Should FAIL (403)");
        $this->command->info(str_repeat('=', 80) . "\n");
    }
}

