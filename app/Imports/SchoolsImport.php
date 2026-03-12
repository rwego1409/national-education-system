<?php

namespace App\Imports;

use App\Models\School;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class SchoolsImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
{
    protected $errors = [];
    protected $failures = [];
    protected $imported = 0;

    public function model(array $row)
    {
        // Check hierarchical permissions
        $user = Auth::user();
        
        // Find ward and validate access
        $ward = Ward::find($row['ward_id']);
        if (!$ward) {
            $this->errors[] = "Row: Ward ID {$row['ward_id']} not found";
            return null;
        }

        // Check if user has access to this ward's region
        if (!$user->hasRole('super_admin')) {
            if ($user->scope) {
                if ($user->scope->region_id && $ward->district->region_id != $user->scope->region_id) {
                    $this->errors[] = "Row: No permission for region {$ward->district->region->name}";
                    return null;
                }
                if ($user->scope->district_id && $ward->district_id != $user->scope->district_id) {
                    $this->errors[] = "Row: No permission for district {$ward->district->name}";
                    return null;
                }
            }
        }

        // Create school
        $school = School::create([
            'name' => $row['name'],
            'registration_number' => $row['registration_number'] ?? null,
            'ownership_type' => $row['ownership_type'] ?? 'public',
            'school_level' => $row['school_level'] ?? 'primary',
            'phone' => $row['phone'] ?? null,
            'email' => $row['email'] ?? null,
            'address' => $row['address'] ?? null,
            'region_id' => $ward->district->region_id,
            'district_id' => $ward->district_id,
            'ward_id' => $ward->id,
            'established_year' => $row['established_year'] ?? null,
            'status' => $row['status'] ?? 'active',
            'tenant_id' => tenant('id'),
        ]);

        $this->imported++;

        return $school;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'registration_number' => 'nullable|string|unique:schools,registration_number',
            'ownership_type' => 'required|in:public,private,community',
            'school_level' => 'required|in:pre-primary,primary,secondary,high school',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'address' => 'nullable|string',
            'ward_id' => 'required|exists:wards,id',
            'established_year' => 'nullable|integer|min:1900|max:' . date('Y'),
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

