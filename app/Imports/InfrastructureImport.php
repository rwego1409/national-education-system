<?php

namespace App\Imports;

use App\Models\InfrastructureItem;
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

class InfrastructureImport implements ToModel, WithHeadingRow, WithValidation, SkipsEmptyRows, SkipsOnError, SkipsOnFailure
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

        // Create infrastructure item
        $item = InfrastructureItem::create([
            'item_code' => $row['item_code'] ?? 'INF-' . uniqid(),
            'name' => $row['name'],
            'category' => $row['category'],
            'description' => $row['description'] ?? null,
            'quantity' => $row['quantity'] ?? 1,
            'unit' => $row['unit'] ?? 'piece',
            'condition' => $row['condition'] ?? 'good',
            'acquisition_date' => !empty($row['acquisition_date']) ? \Carbon\Carbon::parse($row['acquisition_date']) : null,
            'cost' => $row['cost'] ?? null,
            'school_id' => $school->id,
            'ward_id' => $school->ward_id,
            'district_id' => $school->district_id,
            'region_id' => $school->region_id,
            'status' => $row['status'] ?? 'active',
            'tenant_id' => tenant('id'),
        ]);

        $this->imported++;

        return $item;
    }

    public function rules(): array
    {
        return [
            'item_code' => 'nullable|string|unique:infrastructure_items,item_code',
            'name' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
            'quantity' => 'nullable|integer|min:0',
            'unit' => 'nullable|string',
            'condition' => 'required|in:excellent,good,fair,poor,critical',
            'acquisition_date' => 'nullable|date',
            'cost' => 'nullable|numeric|min:0',
            'school_id' => 'required|exists:schools,id',
            'status' => 'nullable|in:active,inactive,maintenance,retired',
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

