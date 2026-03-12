<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles matching the Tanzanian education hierarchy
        $roles = [
            'super_admin',    // National level - full system access
            'aem',            // Regional Education Officer (Afisa wa Elimu - Mkoa)
            'aet',            // District Education Officer (Afisa wa Elimu - Tangu)
            'aek',            // Ward Education Officer (Afisa wa Elimu - Kata)
            'headteacher',    // School headteacher
            'teacher',        // Classroom teacher
            'student',        // Student account
        ];

        foreach ($roles as $role) {
            if (class_exists(Role::class)) {
                Role::firstOrCreate(['name' => $role]);
            }
        }
    }
}
