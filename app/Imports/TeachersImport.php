<?php

namespace App\Imports;

use App\Models\User;
use App\Models\UserScope;
use App\Models\School;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class TeachersImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
{
    protected $errors = [];
    protected $failures = [];
    protected $imported = 0;

    public function model(array $row)
    {
        // Validate hierarchical access
        $user = Auth::user();
        $school = School::find($row['school_id']);

        if (!$school) {
            $this->errors[] = "Row: School ID {$row['school_id']} not found";
            return null;
        }

        // Check if user has access to this school
        if (!$user->hasRole('super_admin')) {
            if ($user->scope) {
                if ($user->scope->region_id && $school->region_id != $user->scope->region_id) {
                    $this->errors[] = "Row: No permission for region {$school->region->name}";
                    return null;
                }
                if ($user->scope->district_id && $school->district_id != $user->scope->district_id) {
                    $this->errors[] = "Row: No permission for district {$school->district->name}";
                    return null;
                }
                if ($user->scope->school_id && $school->id != $user->scope->school_id) {
                    $this->errors[] = "Row: No permission for school {$school->name}";
                    return null;
                }
            }
        }

        // Create teacher
        $teacher = User::create([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password'] ?? 'password123'),
            'phone' => $row['phone'] ?? null,
            'gender' => $row['gender'] ?? null,
            'dob' => !empty($row['date_of_birth']) ? \Carbon\Carbon::parse($row['date_of_birth']) : null,
            'status' => $row['status'] ?? 'active',
            'tsc_number' => $row['tsc_number'] ?? null,
            'check_number' => $row['check_number'] ?? null,
            'subject_specialization' => $row['subject_specialization'] ?? null,
            'qualifications' => $row['qualifications'] ?? null,
            'employment_type' => $row['employment_type'] ?? 'permanent',
            'email_verified_at' => now(),
            'tenant_id' => tenant('id'),
        ]);

        // Assign role
        $role = $row['role'] ?? 'teacher';
        if (in_array($role, ['teacher', 'headteacher'])) {
            $teacher->assignRole($role);
        }

        // Create user scope
        UserScope::create([
            'user_id' => $teacher->id,
            'school_id' => $school->id,
            'ward_id' => $school->ward_id,
            'district_id' => $school->district_id,
            'region_id' => $school->region_id,
        ]);

        $this->imported++;

        return $teacher;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8',
            'phone' => 'nullable|string',
            'gender' => 'nullable|in:M,F',
            'date_of_birth' => 'nullable|date',
            'role' => 'required|in:teacher,headteacher',
            'tsc_number' => 'nullable|string',
            'check_number' => 'nullable|string',
            'subject_specialization' => 'nullable|string',
            'qualifications' => 'nullable|string',
            'employment_type' => 'nullable|in:permanent,contract,temporary',
            'school_id' => 'required|exists:schools,id',
            'status' => 'nullable|in:active,inactive,pending',
        ];
    }

    public function onError(Throwable $e)
    {
        $this->errors[] = $e->getMessage();
    }

    public function onFailure(Failure ...$failures)
    {
        $this->failures = array_merge($this->failures, $failures);
    }

    public function getErrors(): array
    {
        return $this->errors;
    }

    public function getFailures(): array
    {
        return $this->failures;
    }

    public function getImportedCount(): int
    {
        return $this->imported;
    }
}

