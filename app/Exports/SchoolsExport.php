<?php

namespace App\Exports;

use App\Models\School;
use Illuminate\Support\Facades\Auth;

class SchoolsExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = School::with(['ward.district.region', 'tenant']);

        // Apply hierarchical filtering based on user scope
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['region_id'])) {
            $query->where('region_id', $this->filters['region_id']);
        }

        if (!empty($this->filters['district_id'])) {
            $query->where('district_id', $this->filters['district_id']);
        }

        if (!empty($this->filters['ward_id'])) {
            $query->where('ward_id', $this->filters['ward_id']);
        }

        if (!empty($this->filters['ownership_type'])) {
            $query->where('ownership_type', $this->filters['ownership_type']);
        }

        if (!empty($this->filters['school_level'])) {
            $query->where('school_level', $this->filters['school_level']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Registration Number',
            'Ownership Type',
            'School Level',
            'Phone',
            'Email',
            'Address',
            'Region',
            'District',
            'Ward',
            'Established Year',
            'Status',
            'Tenant',
            'Created At',
        ];
    }

    public function map($school): array
    {
        return [
            $school->id,
            $school->name,
            $school->registration_number,
            $school->ownership_type,
            $school->school_level,
            $school->phone,
            $school->email,
            $school->address,
            $school->region?->name ?? '',
            $school->district?->name ?? '',
            $school->ward?->name ?? '',
            $school->established_year,
            $school->status,
            $school->tenant?->name ?? 'National',
            $school->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '14B8A6']]],
        ];
    }
}

