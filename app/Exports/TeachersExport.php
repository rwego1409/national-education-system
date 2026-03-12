<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class TeachersExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::with(['roles', 'scope.region', 'scope.district', 'scope.ward', 'scope.school'])
            ->whereHas('roles', fn($q) => $q->whereIn('name', ['teacher', 'headteacher']));

        // Apply hierarchical filtering
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['school_id'])) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $this->filters['school_id']));
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['gender'])) {
            $query->where('gender', $this->filters['gender']);
        }

        if (!empty($this->filters['subject_specialization'])) {
            $query->where('subject_specialization', 'like', '%' . $this->filters['subject_specialization'] . '%');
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
            'Role',
            'TSC Number',
            'Check Number',
            'Subject Specialization',
            'Qualifications',
            'Employment Type',
            'School',
            'Ward',
            'District',
            'Region',
            'Status',
            'Created At',
        ];
    }

    public function map($teacher): array
    {
        return [
            $teacher->id,
            $teacher->name,
            $teacher->email,
            $teacher->phone,
            $teacher->gender,
            $teacher->dob ? $teacher->dob->format('Y-m-d') : '',
            $teacher->roles->pluck('name')->join(', '),
            $teacher->tsc_number,
            $teacher->check_number,
            $teacher->subject_specialization,
            $teacher->qualifications,
            $teacher->employment_type,
            $teacher->scope?->school?->name ?? '',
            $teacher->scope?->ward?->name ?? '',
            $teacher->scope?->district?->name ?? '',
            $teacher->scope?->region?->name ?? '',
            $teacher->status,
            $teacher->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '3B82F6']]],
        ];
    }
}

