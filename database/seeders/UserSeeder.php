<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserScope;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // create super-admin
        $admin = User::firstOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        // assign role
        if (method_exists($admin, 'assignRole')) {
            $admin->syncRoles('super_admin');
        }

        // seed sample AEM user (region-level)
        $aem = User::firstOrCreate([
            'email' => 'aem@example.com'
        ], [
            'name' => 'Regional Education Officer',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        if (method_exists($aem, 'assignRole')) {
            $aem->syncRoles('aem');
        }

        // Create AEM scope
        UserScope::updateOrCreate(
            ['user_id' => $aem->id],
            ['region_id' => 1]
        );

        // seed sample AET user (district-level)
        $aet = User::firstOrCreate([
            'email' => 'aet@example.com'
        ], [
            'name' => 'District Education Officer',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        if (method_exists($aet, 'assignRole')) {
            $aet->syncRoles('aet');
        }

        // Create AET scope
        UserScope::updateOrCreate(
            ['user_id' => $aet->id],
            ['region_id' => 1, 'district_id' => 1]
        );

        // seed sample AEK user (ward-level)
        $aek = User::firstOrCreate([
            'email' => 'aek@example.com'
        ], [
            'name' => 'Ward Education Officer',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        if (method_exists($aek, 'assignRole')) {
            $aek->syncRoles('aek');
        }

        // Create AEK scope
        UserScope::updateOrCreate(
            ['user_id' => $aek->id],
            ['region_id' => 1, 'district_id' => 1, 'ward_id' => 1]
        );

        // seed sample Headteacher
        $ht = User::firstOrCreate([
            'email' => 'headteacher@example.com'
        ], [
            'name' => 'Headteacher',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        if (method_exists($ht, 'assignRole')) {
            $ht->syncRoles('headteacher');
        }

        // Create Headteacher scope
        UserScope::updateOrCreate(
            ['user_id' => $ht->id],
            ['region_id' => 1, 'district_id' => 1, 'ward_id' => 1, 'school_id' => 1]
        );

        // seed sample Teacher
        $teacher = User::firstOrCreate([
            'email' => 'teacher@example.com'
        ], [
            'name' => 'Teacher',
            'password' => Hash::make('secret1234'),
            'tsc_number' => 'TS0001234',
            'email_verified_at' => now(),
        ]);

        if (method_exists($teacher, 'assignRole')) {
            $teacher->syncRoles('teacher');
        }

        // Create Teacher scope
        UserScope::updateOrCreate(
            ['user_id' => $teacher->id],
            ['region_id' => 1, 'district_id' => 1, 'ward_id' => 1, 'school_id' => 1]
        );

        // seed sample Student
        $student = User::firstOrCreate([
            'email' => 'student@example.com'
        ], [
            'name' => 'Student',
            'password' => Hash::make('secret1234'),
            'email_verified_at' => now(),
        ]);

        if (method_exists($student, 'assignRole')) {
            $student->syncRoles('student');
        }

        // Create Student scope
        UserScope::updateOrCreate(
            ['user_id' => $student->id],
            ['region_id' => 1, 'district_id' => 1, 'ward_id' => 1, 'school_id' => 1]
        );
    }
}
