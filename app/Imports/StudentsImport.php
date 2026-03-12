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

class StudentsImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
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
                    return null;
                }
                if ($user->scope->district_id && $school->district_id != $user->scope->district_id) {
                    return null;
                }
                if ($user->scope->school_id && $school->id != $user->scope->school_id) {
                    return null;
                }
            }
        }

        // Create student
        $student = User::create([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password'] ?? 'student123'),
            'phone' => $row['phone'] ?? null,
            'gender' => $row['gender'] ?? null,
            'dob' => !empty($row['date_of_birth']) ? \Carbon\Carbon::parse($row['date_of_birth']) : null,
            'status' => $row['status'] ?? 'active',
            'admission_number' => $row['admission_number'] ?? null,
            'has_disability' => isset($row['has_disability']) ? filter_var($row['has_disability'], FILTER_VALIDATE_BOOLEAN) : false,
            'disability_type' => $row['disability_type'] ?? null,
            'special_needs' => $row['special_needs'] ?? null,
            'guardian_name' => $row['guardian_name'] ?? null,
            'guardian_phone' => $row['guardian_phone'] ?? null,
            'email_verified_at' => now(),
            'tenant_id' => tenant('id'),
        ]);

        // Assign student role
        $student->assignRole('student');

        // Create user scope
        UserScope::create([
            'user_id' => $student->id,
            'school_id' => $school->id,
            'ward_id' => $school->ward_id,
            'district_id' => $school->district_id,
            'region_id' => $school->region_id,
        ]);

        $this->imported++;

        return $student;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:6',
            'phone' => 'nullable|string',
            'gender' => 'nullable|in:M,F',
            'date_of_birth' => 'nullable|date',
            'admission_number' => 'nullable|string',
            'has_disability' => 'nullable|boolean',
            'disability_type' => 'nullable|string',
            'special_needs' => 'nullable|string',
            'guardian_name' => 'nullable|string',
            'guardian_phone' => 'nullable|string',
            'school_id' => 'required|exists:schools,id',
            'status' => 'nullable|in:active,inactive,graduated,transferred',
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

