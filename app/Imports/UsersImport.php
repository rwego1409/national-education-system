<?php

namespace App\Imports;

use App\Models\User;
use App\Models\UserScope;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class UsersImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
{
    protected $errors = [];
    protected $failures = [];
    protected $imported = 0;

    public function model(array $row)
    {
        // Create user
        $user = User::create([
            'name' => $row['name'],
            'email' => $row['email'],
            'password' => Hash::make($row['password'] ?? 'password123'),
            'phone' => $row['phone'] ?? null,
            'gender' => $row['gender'] ?? null,
            'dob' => !empty($row['date_of_birth']) ? \Carbon\Carbon::parse($row['date_of_birth']) : null,
            'status' => $row['status'] ?? 'active',
            'tsc_number' => $row['tsc_number'] ?? null,
            'check_number' => $row['check_number'] ?? null,
            'email_verified_at' => now(),
        ]);

        // Assign role
        if (!empty($row['role'])) {
            $user->assignRole($row['role']);
        }

        // Create user scope if provided
        if (!empty($row['region_id']) || !empty($row['district_id']) || !empty($row['ward_id']) || !empty($row['school_id'])) {
            UserScope::create([
                'user_id' => $user->id,
                'region_id' => $row['region_id'] ?? null,
                'district_id' => $row['district_id'] ?? null,
                'ward_id' => $row['ward_id'] ?? null,
                'school_id' => $row['school_id'] ?? null,
            ]);
        }

        $this->imported++;

        return $user;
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
            'role' => 'required|in:super_admin,aem,aet,aek,headteacher,teacher,student',
            'status' => 'nullable|in:active,inactive,pending',
            'tsc_number' => 'nullable|string',
            'check_number' => 'nullable|string',
            'region_id' => 'nullable|exists:regions,id',
            'district_id' => 'nullable|exists:districts,id',
            'ward_id' => 'nullable|exists:wards,id',
            'school_id' => 'nullable|exists:schools,id',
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

