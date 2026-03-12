<?php

namespace App\Imports;

use App\Models\Asset;
use App\Models\School;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Validators\Failure;
use Throwable;

class AssetsImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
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

        // Create asset
        $asset = Asset::create([
            'asset_tag' => $row['asset_tag'] ?? 'AST-' . uniqid(),
            'name' => $row['name'],
            'asset_type' => $row['asset_type'],
            'description' => $row['description'] ?? null,
            'serial_number' => $row['serial_number'] ?? null,
            'model' => $row['model'] ?? null,
            'manufacturer' => $row['manufacturer'] ?? null,
            'acquisition_date' => !empty($row['acquisition_date']) ? \Carbon\Carbon::parse($row['acquisition_date']) : null,
            'purchase_price' => $row['purchase_price'] ?? null,
            'current_value' => $row['current_value'] ?? $row['purchase_price'] ?? null,
            'condition' => $row['condition'] ?? 'good',
            'location' => $row['location'] ?? null,
            'assigned_to' => $row['assigned_to'] ?? null,
            'school_id' => $school->id,
            'ward_id' => $school->ward_id,
            'district_id' => $school->district_id,
            'region_id' => $school->region_id,
            'status' => $row['status'] ?? 'active',
            'tenant_id' => tenant('id'),
        ]);

        $this->imported++;

        return $asset;
    }

    public function rules(): array
    {
        return [
            'asset_tag' => 'nullable|string|unique:assets,asset_tag',
            'name' => 'required|string|max:255',
            'asset_type' => 'required|string',
            'description' => 'nullable|string',
            'serial_number' => 'nullable|string',
            'model' => 'nullable|string',
            'manufacturer' => 'nullable|string',
            'acquisition_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'current_value' => 'nullable|numeric|min:0',
            'condition' => 'required|in:excellent,good,fair,poor',
            'location' => 'nullable|string',
            'assigned_to' => 'nullable|string',
            'school_id' => 'required|exists:schools,id',
            'status' => 'nullable|in:active,inactive,maintenance,disposed',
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

