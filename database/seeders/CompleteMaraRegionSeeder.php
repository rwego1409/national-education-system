<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{User, Region, District, Ward, School, InfrastructureItem, Asset, UserScope};
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class CompleteMaraRegionSeeder extends Seeder
{
    // Realistic Tanzanian Names
    private $maleFirstNames = [
        'Juma', 'Hassan', 'Emmanuel', 'Joseph', 'Daniel', 'Baraka', 'Hamisi', 'Godwin', 
        'Rajab', 'Mohamed', 'John', 'Peter', 'Andrew', 'David', 'Michael', 'Jackson',
        'Simon', 'Paulo', 'Lucas', 'Mark', 'Thomas', 'James', 'Richard', 'Robert',
        'Charles', 'Edward', 'Francis', 'Anthony', 'Patrick', 'Vincent'
    ];

    private $femaleFirstNames = [
        'Fatuma', 'Grace', 'Neema', 'Rehema', 'Amina', 'Upendo', 'Halima', 'Esther',
        'Zuhura', 'Pendo', 'Mary', 'Anna', 'Ruth', 'Sarah', 'Elizabeth', 'Martha',
        'Joyce', 'Agnes', 'Rose', 'Lucy', 'Jane', 'Monica', 'Christine', 'Susan',
        'Rachel', 'Rebecca', 'Deborah', 'Alice', 'Nancy', 'Catherine'
    ];

    private $lastNames = [
        'Mwangi', 'Bakari', 'Mtui', 'Nyerere', 'Magufuli', 'Hassan', 'Mlay', 'Kimaro',
        'Said', 'Juma', 'Kileo', 'Mrema', 'Mushi', 'Massawe', 'Mollel', 'Lyimo',
        'Haule', 'Mhina', 'Kiwia', 'Munishi', 'Swai', 'Kisamo', 'Nassoro', 'Omari',
        'Rajabu', 'Ally', 'Mwita', 'Nyambaka', 'Chacha', 'Marwa', 'Makori', 'Magige'
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🌍 Creating Complete Mara Region Education System...');
        $this->command->newLine();

        // Create roles if they don't exist
        $this->createRoles();

        // Create Super Admin
        $superAdmin = $this->createSuperAdmin();

        // Create Mara Region with all 8 districts
        $maraData = $this->createMaraRegion();

        // Create hierarchical managers
        $this->createManagers($maraData);

        // Create teachers and students with realistic names
        $this->createTeachersAndStudents($maraData);

        // Create detailed infrastructure
        $this->createInfrastructure($maraData);

        // Create assets and equipment
        $this->createAssets($maraData);

        $this->command->newLine();
        $this->command->info('✅ Complete Mara Region Created Successfully!');
        $this->printSummary($maraData);
    }

    private function createRoles()
    {
        $roles = ['super_admin', 'aem', 'aet', 'aek', 'headteacher', 'teacher', 'student'];
        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        }
    }

    private function createSuperAdmin()
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@moest.go.tz'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('super_admin');
        return $admin;
    }

    private function createMaraRegion()
    {
        $this->command->info('📍 Creating Mara Region with 8 Districts...');

        // Mara Region
        $mara = Region::updateOrCreate(
            ['code' => 'MR'],
            ['name' => 'Mara', 'description' => 'Mara Region - Complete Education System']
        );

        $districts = [];
        $wards = [];
        $schools = [];

        // 1. MUSOMA MUNICIPAL COUNCIL
        $this->command->info('  ├─ Musoma Municipal Council...');
        $musomaMunicipal = District::updateOrCreate(
            ['code' => 'MR-01'],
            ['name' => 'Musoma Municipal', 'region_id' => $mara->id, 'description' => 'Municipal Council']
        );
        $districts['musoma_municipal'] = $musomaMunicipal;

        // Musoma Wards & Schools
        $nyakato = Ward::updateOrCreate(['code' => 'MR-01-01'], ['name' => 'Nyakato', 'district_id' => $musomaMunicipal->id]);
        $wards['nyakato'] = $nyakato;
        $schools['musoma_technical'] = $this->createSchool('MR-01-01-SS-001', 'Musoma Technical Secondary School', 'secondary', $mara->id, $musomaMunicipal->id, $nyakato->id, 25);

        $mwigobero = Ward::updateOrCreate(['code' => 'MR-01-02'], ['name' => 'Mwigobero', 'district_id' => $musomaMunicipal->id]);
        $wards['mwigobero'] = $mwigobero;
        $schools['st_marys'] = $this->createSchool('MR-01-02-SS-001', "St. Mary's Musoma Secondary", 'secondary', $mara->id, $musomaMunicipal->id, $mwigobero->id, 22);

        $mjiMpya = Ward::updateOrCreate(['code' => 'MR-01-03'], ['name' => 'Mji Mpya', 'district_id' => $musomaMunicipal->id]);
        $wards['mji_mpya'] = $mjiMpya;
        $schools['mwera_secondary'] = $this->createSchool('MR-01-03-SS-001', 'Mwera Secondary School', 'secondary', $mara->id, $musomaMunicipal->id, $mjiMpya->id, 20);

        // 2. TARIME DISTRICT COUNCIL
        $this->command->info('  ├─ Tarime District Council...');
        $tarime = District::updateOrCreate(
            ['code' => 'MR-02'],
            ['name' => 'Tarime', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['tarime'] = $tarime;

        $nyamwaga = Ward::updateOrCreate(['code' => 'MR-02-01'], ['name' => 'Nyamwaga', 'district_id' => $tarime->id]);
        $wards['nyamwaga'] = $nyamwaga;
        $schools['nyamwaga_secondary'] = $this->createSchool('MR-02-01-SS-001', 'Nyamwaga Secondary School', 'secondary', $mara->id, $tarime->id, $nyamwaga->id, 18);

        $suguti = Ward::updateOrCreate(['code' => 'MR-02-02'], ['name' => 'Suguti', 'district_id' => $tarime->id]);
        $wards['suguti'] = $suguti;
        $schools['tarime_secondary'] = $this->createSchool('MR-02-02-SS-001', 'Tarime Secondary School', 'secondary', $mara->id, $tarime->id, $suguti->id, 20);

        // 3. BUNDA DISTRICT COUNCIL
        $this->command->info('  ├─ Bunda District Council...');
        $bunda = District::updateOrCreate(
            ['code' => 'MR-03'],
            ['name' => 'Bunda', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['bunda'] = $bunda;

        $nyerere = Ward::updateOrCreate(['code' => 'MR-03-01'], ['name' => 'Nyerere', 'district_id' => $bunda->id]);
        $wards['nyerere'] = $nyerere;
        $schools['bunda_secondary'] = $this->createSchool('MR-03-01-SS-001', 'Bunda Secondary School', 'secondary', $mara->id, $bunda->id, $nyerere->id, 15);

        $bundaTown = Ward::updateOrCreate(['code' => 'MR-03-02'], ['name' => 'Bunda Town', 'district_id' => $bunda->id]);
        $wards['bunda_town'] = $bundaTown;
        $schools['bunda_primary'] = $this->createSchool('MR-03-02-PS-001', 'Bunda Primary School', 'primary', $mara->id, $bunda->id, $bundaTown->id, 12);

        // 4. SERENGETI DISTRICT COUNCIL  
        $this->command->info('  ├─ Serengeti District Council...');
        $serengeti = District::updateOrCreate(
            ['code' => 'MR-04'],
            ['name' => 'Serengeti', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['serengeti'] = $serengeti;

        $natta = Ward::updateOrCreate(['code' => 'MR-04-01'], ['name' => 'Natta', 'district_id' => $serengeti->id]);
        $wards['natta'] = $natta;
        $schools['serengeti_secondary'] = $this->createSchool('MR-04-01-SS-001', 'Serengeti Secondary School', 'secondary', $mara->id, $serengeti->id, $natta->id, 16);

        // 5. RORYA DISTRICT COUNCIL
        $this->command->info('  ├─ Rorya District Council...');
        $rorya = District::updateOrCreate(
            ['code' => 'MR-05'],
            ['name' => 'Rorya', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['rorya'] = $rorya;

        $kyangombe = Ward::updateOrCreate(['code' => 'MR-05-01'], ['name' => "Kyang'ombe", 'district_id' => $rorya->id]);
        $wards['kyangombe'] = $kyangombe;
        $schools['kyangombe_secondary'] = $this->createSchool('MR-05-01-SS-001', "Kyang'ombe Secondary School", 'secondary', $mara->id, $rorya->id, $kyangombe->id, 14);

        // 6. BUTIAMA DISTRICT COUNCIL
        $this->command->info('  ├─ Butiama District Council...');
        $butiama = District::updateOrCreate(
            ['code' => 'MR-06'],
            ['name' => 'Butiama', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['butiama'] = $butiama;

        $butiamaWard = Ward::updateOrCreate(['code' => 'MR-06-01'], ['name' => 'Butiama', 'district_id' => $butiama->id]);
        $wards['butiama_ward'] = $butiamaWard;
        $schools['butiama_secondary'] = $this->createSchool('MR-06-01-SS-001', 'Butiama Secondary School', 'secondary', $mara->id, $butiama->id, $butiamaWard->id, 18);

        // 7. MUSOMA DISTRICT COUNCIL
        $this->command->info('  ├─ Musoma District Council...');
        $musomaDistrict = District::updateOrCreate(
            ['code' => 'MR-07'],
            ['name' => 'Musoma District', 'region_id' => $mara->id, 'description' => 'District Council']
        );
        $districts['musoma_district'] = $musomaDistrict;

        $shirati = Ward::updateOrCreate(['code' => 'MR-07-01'], ['name' => 'Shirati', 'district_id' => $musomaDistrict->id]);
        $wards['shirati'] = $shirati;
        $schools['shirati_secondary'] = $this->createSchool('MR-07-01-SS-001', 'Shirati Secondary School', 'secondary', $mara->id, $musomaDistrict->id, $shirati->id, 20);

        // 8. TARIME TOWN COUNCIL
        $this->command->info('  └─ Tarime Town Council...');
        $tarimeTown = District::updateOrCreate(
            ['code' => 'MR-08'],
            ['name' => 'Tarime Town', 'region_id' => $mara->id, 'description' => 'Town Council']
        );
        $districts['tarime_town'] = $tarimeTown;

        $kiora = Ward::updateOrCreate(['code' => 'MR-08-01'], ['name' => 'Kiora', 'district_id' => $tarimeTown->id]);
        $wards['kiora'] = $kiora;
        $schools['kiora_secondary'] = $this->createSchool('MR-08-01-SS-001', 'Kiora Secondary School', 'secondary', $mara->id, $tarimeTown->id, $kiora->id, 17);

        $this->command->info('✅ Created 8 districts, 13 wards, 13 schools');

        return [
            'region' => $mara,
            'districts' => $districts,
            'wards' => $wards,
            'schools' => $schools,
        ];
    }

    private function createSchool($code, $name, $type, $regionId, $districtId, $wardId, $classrooms)
    {
        return School::updateOrCreate(
            ['code' => $code],
            [
                'name' => $name,
                'type' => $type,
                'ownership' => 'government',
                'status' => 'operational',
                'classroom_count' => $classrooms,
                'student_capacity' => $classrooms * 40,
                'region_id' => $regionId,
                'district_id' => $districtId,
                'ward_id' => $wardId,
            ]
        );
    }

    private function createManagers($maraData)
    {
        $this->command->info('👔 Creating Regional & District Managers...');

        // Regional Manager (AEM)
        $aem = User::create([
            'name' => 'Mr. ' . $this->getRandomName('male'),
            'email' => 'aem@mara.go.tz',
            'password' => Hash::make('password'),
            'status' => 'active',
            'email_verified_at' => now(),
            'gender' => 'M',
            'phone' => '+255768123000',
        ]);
        $aem->assignRole('aem');
        UserScope::create([
            'user_id' => $aem->id,
            'region_id' => $maraData['region']->id,
        ]);

        // District Managers (one for each district)
        $districtIndex = 1;
        foreach ($maraData['districts'] as $key => $district) {
            $aet = User::create([
                'name' => 'Mr. ' . $this->getRandomName('male'),
                'email' => "aet.{$key}@mara.go.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'gender' => 'M',
                'phone' => '+25576812' . str_pad($districtIndex, 4, '0', STR_PAD_LEFT),
            ]);
            $aet->assignRole('aet');
            UserScope::create([
                'user_id' => $aet->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $district->id,
            ]);
            $districtIndex++;
        }

        // Ward Education Officers (one for each ward)
        $wardIndex = 1;
        foreach ($maraData['wards'] as $key => $ward) {
            $aek = User::create([
                'name' => ($gender = rand(0, 1) ? 'M' : 'F') === 'M' ? 
                    'Mr. ' . $this->getRandomName('male') : 
                    'Mrs. ' . $this->getRandomName('female'),
                'email' => "aek.{$key}@mara.go.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'gender' => $gender,
                'phone' => '+25576813' . str_pad($wardIndex, 4, '0', STR_PAD_LEFT),
            ]);
            $aek->assignRole('aek');
            UserScope::create([
                'user_id' => $aek->id,
                'region_id' => $maraData['region']->id,
                'district_id' => $ward->district_id,
                'ward_id' => $ward->id,
            ]);
            $wardIndex++;
        }

        $this->command->info('✅ Created 1 Regional Manager + 8 District Managers + 13 Ward Officers');
    }

    private function createTeachersAndStudents($maraData)
    {
        $this->command->info('👨‍🏫 Creating Teachers & Students with Realistic Names...');

        $totalTeachers = 0;
        $totalStudents = 0;

        foreach ($maraData['schools'] as $schoolKey => $school) {
            // Determine numbers based on school type
            $teacherCount = $school->type === 'primary' ? rand(8, 12) : rand(15, 25);
            $studentCount = $school->type === 'primary' ? rand(150, 250) : rand(250, 400);

            // Create Headteacher
            $headteacher = User::create([
                'name' => ($headteacherGender = rand(0, 1) ? 'M' : 'F') === 'M' ? 
                    'Mr. ' . $this->getRandomName('male') : 
                    'Mrs. ' . $this->getRandomName('female'),
                'email' => "head.{$schoolKey}@mara.sc.tz",
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
                'gender' => $headteacherGender,
                'phone' => '+25576' . rand(1000000, 9999999),
                'tsc_number' => 'TSC-MR-' . strtoupper(str_replace('_', '', $schoolKey)) . '-HEAD-' . rand(100, 999),
            ]);
            $headteacher->assignRole('headteacher');
            UserScope::create([
                'user_id' => $headteacher->id,
                'region_id' => $school->region_id,
                'district_id' => $school->district_id,
                'ward_id' => $school->ward_id,
                'school_id' => $school->id,
            ]);

            // Create Teachers
            for ($i = 1; $i <= $teacherCount; $i++) {
                $gender = rand(0, 1) ? 'M' : 'F';
                $teacher = User::create([
                    'name' => $this->getRandomName($gender === 'M' ? 'male' : 'female'),
                    'email' => "teacher{$i}.{$schoolKey}@mara.sc.tz",
                    'password' => Hash::make('password'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'gender' => $gender,
                    'phone' => '+25576' . rand(1000000, 9999999),
                    'tsc_number' => 'TSC-MR-' . strtoupper(str_replace('_', '', substr($schoolKey, 0, 6))) . '-' . str_pad($i, 3, '0', STR_PAD_LEFT) . '-' . rand(10, 99),
                ]);
                $teacher->assignRole('teacher');
                UserScope::create([
                    'user_id' => $teacher->id,
                    'region_id' => $school->region_id,
                    'district_id' => $school->district_id,
                    'ward_id' => $school->ward_id,
                    'school_id' => $school->id,
                ]);
            }

            // Create Students
            for ($i = 1; $i <= $studentCount; $i++) {
                $gender = rand(0, 1) ? 'M' : 'F';
                $hasDisability = rand(1, 20) === 1; // 5% have disabilities
                
                $student = User::create([
                    'name' => $this->getRandomName($gender === 'M' ? 'male' : 'female'),
                    'email' => "student{$i}.{$schoolKey}@mara.sc.tz",
                    'password' => Hash::make('password'),
                    'status' => 'active',
                    'email_verified_at' => now(),
                    'gender' => $gender,
                    'dob' => now()->subYears($school->type === 'primary' ? rand(7, 13) : rand(14, 18)),
                    'phone' => rand(0, 1) ? '+25576' . rand(1000000, 9999999) : null,
                    'disability_type' => $hasDisability ? ['Visual Impairment', 'Hearing Impairment', 'Physical Disability', 'Learning Disability'][rand(0, 3)] : null,
                ]);
                $student->assignRole('student');
                UserScope::create([
                    'user_id' => $student->id,
                    'region_id' => $school->region_id,
                    'district_id' => $school->district_id,
                    'ward_id' => $school->ward_id,
                    'school_id' => $school->id,
                ]);
            }

            $totalTeachers += $teacherCount + 1; // +1 for headteacher
            $totalStudents += $studentCount;

            $this->command->info("  ✓ {$school->name}: {$teacherCount} teachers, {$studentCount} students");
        }

        $this->command->info("✅ Total: {$totalTeachers} teachers, {$totalStudents} students");
    }

    private function createInfrastructure($maraData)
    {
        $this->command->info('🏗️ Creating Infrastructure for all schools...');

        $totalItems = 0;

        foreach ($maraData['schools'] as $schoolKey => $school) {
            $classroomCount = $school->classroom_count ?? 15;

            // Classrooms
            for ($i = 1; $i <= $classroomCount; $i++) {
                InfrastructureItem::create([
                    'item_code' => "{$school->code}-CL-" . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'school_id' => $school->id,
                    'ward_id' => $school->ward_id,
                    'district_id' => $school->district_id,
                    'region_id' => $school->region_id,
                    'category' => 'Classroom',
                    'sub_category' => 'Standard Classroom',
                    'name' => "Classroom {$i}",
                    'condition' => ['new', 'good', 'good', 'fair', 'poor'][rand(0, 4)],
                    'status' => 'active',
                    'capacity' => 40,
                    'year_built' => rand(1990, 2023),
                ]);
            }

            // Toilets
            InfrastructureItem::create([
                'item_code' => "{$school->code}-SAN-001",
                'school_id' => $school->id,
                'ward_id' => $school->ward_id,
                'district_id' => $school->district_id,
                'region_id' => $school->region_id,
                'category' => 'Sanitation',
                'sub_category' => 'Pit Latrine',
                'name' => 'Student Toilets',
                'condition' => ['good', 'fair', 'poor'][rand(0, 2)],
                'status' => 'active',
                'quantity' => 8,
            ]);

            // Office
            InfrastructureItem::create([
                'item_code' => "{$school->code}-OFF-001",
                'school_id' => $school->id,
                'ward_id' => $school->ward_id,
                'district_id' => $school->district_id,
                'region_id' => $school->region_id,
                'category' => 'Administrative Building',
                'sub_category' => 'Office',
                'name' => "Headteacher's Office",
                'condition' => 'good',
                'status' => 'active',
                'year_built' => rand(1990, 2020),
            ]);

            // Secondary schools get additional infrastructure
            if ($school->type === 'secondary') {
                // Laboratory
                InfrastructureItem::create([
                    'item_code' => "{$school->code}-LAB-001",
                    'school_id' => $school->id,
                    'ward_id' => $school->ward_id,
                    'district_id' => $school->district_id,
                    'region_id' => $school->region_id,
                    'category' => 'Laboratory',
                    'sub_category' => 'Science Lab',
                    'name' => 'Science Laboratory',
                    'condition' => ['good', 'fair'][rand(0, 1)],
                    'status' => 'active',
                    'capacity' => 40,
                ]);

                // Library
                InfrastructureItem::create([
                    'item_code' => "{$school->code}-LIB-001",
                    'school_id' => $school->id,
                    'ward_id' => $school->ward_id,
                    'district_id' => $school->district_id,
                    'region_id' => $school->region_id,
                    'category' => 'Library',
                    'name' => 'School Library',
                    'condition' => 'good',
                    'status' => 'active',
                    'capacity' => 60,
                ]);

                $totalItems += $classroomCount + 5; // classrooms + toilets + office + lab + library
            } else {
                $totalItems += $classroomCount + 3; // classrooms + toilets + office
            }
        }

        $this->command->info("✅ Created {$totalItems} infrastructure items");
    }

    private function createAssets($maraData)
    {
        $this->command->info('📦 Creating Assets & Equipment...');

        $totalAssets = 0;

        foreach ($maraData['schools'] as $schoolKey => $school) {
            // Student Desks
            Asset::create([
                'asset_code' => "{$school->code}-DESK-001",
                'school_id' => $school->id,
                'ward_id' => $school->ward_id,
                'district_id' => $school->district_id,
                'region_id' => $school->region_id,
                'category' => 'Furniture',
                'name' => 'Student Desks',
                'condition' => 'fair',
                'status' => 'in_use',
                'quantity' => ($school->classroom_count ?? 15) * 20,
                'unit_value' => 75000,
            ]);

            // Textbooks
            Asset::create([
                'asset_code' => "{$school->code}-BOOK-001",
                'school_id' => $school->id,
                'ward_id' => $school->ward_id,
                'district_id' => $school->district_id,
                'region_id' => $school->region_id,
                'category' => 'Books & Learning Materials',
                'name' => 'Textbooks',
                'condition' => 'fair',
                'status' => 'in_use',
                'quantity' => rand(200, 500),
                'unit_value' => 15000,
            ]);

            // Secondary schools get computers
            if ($school->type === 'secondary') {
                Asset::create([
                    'asset_code' => "{$school->code}-COMP-001",
                    'school_id' => $school->id,
                    'ward_id' => $school->ward_id,
                    'district_id' => $school->district_id,
                    'region_id' => $school->region_id,
                    'category' => 'ICT Equipment',
                    'name' => 'Desktop Computers',
                    'brand' => 'Dell',
                    'model' => 'OptiPlex 3050',
                    'condition' => 'good',
                    'status' => 'in_use',
                    'quantity' => rand(10, 20),
                    'unit_value' => 1500000,
                ]);
                $totalAssets += 3;
            } else {
                $totalAssets += 2;
            }
        }

        $this->command->info("✅ Created {$totalAssets} asset types across all schools");
    }

    private function getRandomName($gender)
    {
        $firstNames = $gender === 'male' ? $this->maleFirstNames : $this->femaleFirstNames;
        $firstName = $firstNames[array_rand($firstNames)];
        $lastName = $this->lastNames[array_rand($this->lastNames)];
        
        return "{$firstName} {$lastName}";
    }

    private function printSummary($maraData)
    {
        $this->command->newLine();
        $this->command->info('================== MARA REGION SUMMARY ==================');
        $this->command->info("📍 Region: Mara");
        $this->command->info("📊 Districts: 8");
        $this->command->info("🏘️ Wards: " . count($maraData['wards']));
        $this->command->info("🏫 Schools: " . count($maraData['schools']));
        $this->command->info("👨‍🏫 Teachers: ~" . (count($maraData['schools']) * 15));
        $this->command->info("🎓 Students: ~" . (count($maraData['schools']) * 250));
        $this->command->newLine();
        $this->command->info('🔑 TEST ACCOUNTS:');
        $this->command->info('  Super Admin: admin@moest.go.tz / password');
        $this->command->info('  Regional Manager (AEM): aem@mara.go.tz / password');
        $this->command->info('  District Managers (AET): aet.{district_key}@mara.go.tz / password');
        $this->command->info('  Ward Officers (AEK): aek.{ward_key}@mara.go.tz / password');
        $this->command->info('  Headteachers: head.{school_key}@mara.sc.tz / password');
        $this->command->info('  Teachers: teacher1.{school_key}@mara.sc.tz / password');
        $this->command->info('  Students: student1.{school_key}@mara.sc.tz / password');
        $this->command->newLine();
        $this->command->info('=========================================================');
    }
}
