<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class StudentsExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::with(['roles', 'scope.region', 'scope.district', 'scope.ward', 'scope.school'])
            ->whereHas('roles', fn($q) => $q->where('name', 'student'));

        // Apply hierarchical filtering
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['school_id'])) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $this->filters['school_id']));
        }

        if (!empty($this->filters['gender'])) {
            $query->where('gender', $this->filters['gender']);
        }

        if (!empty($this->filters['has_disability'])) {
            $query->where('has_disability', $this->filters['has_disability']);
        }

        if (!empty($this->filters['disability_type'])) {
            $query->where('disability_type', $this->filters['disability_type']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Gender',
            'Date of Birth',
            'Admission Number',
            'Has Disability',
            'Disability Type',
            'Special Needs',
            'Guardian Name',
            'Guardian Phone',
            'School',
            'Ward',
            'District',
            'Region',
            'Status',
            'Created At',
        ];
    }

    public function map($student): array
    {
        return [
            $student->id,
            $student->name,
            $student->email,
            $student->phone,
            $student->gender,
            $student->dob ? $student->dob->format('Y-m-d') : '',
            $student->admission_number,
            $student->has_disability ? 'Yes' : 'No',
            $student->disability_type,
            $student->special_needs,
            $student->guardian_name,
            $student->guardian_phone,
            $student->scope?->school?->name ?? '',
            $student->scope?->ward?->name ?? '',
            $student->scope?->district?->name ?? '',
            $student->scope?->region?->name ?? '',
            $student->status,
            $student->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '8B5CF6']]],
        ];
    }
}

