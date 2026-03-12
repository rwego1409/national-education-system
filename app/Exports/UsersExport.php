<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UsersExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = User::with(['roles', 'scope.region', 'scope.district', 'scope.ward', 'scope.school']);

        // Apply hierarchical filtering
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['role'])) {
            $query->whereHas('roles', fn($q) => $q->where('name', $this->filters['role']));
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['school_id'])) {
            $query->whereHas('scope', fn($q) => $q->where('school_id', $this->filters['school_id']));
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
            'Status',
            'TSC Number',
            'Check Number',
            'Region',
            'District',
            'Ward',
            'School',
            'Created At',
        ];
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->email,
            $user->phone,
            $user->gender,
            $user->dob ? $user->dob->format('Y-m-d') : '',
            $user->roles->pluck('name')->join(', '),
            $user->status,
            $user->tsc_number,
            $user->check_number,
            $user->scope?->region?->name ?? '',
            $user->scope?->district?->name ?? '',
            $user->scope?->ward?->name ?? '',
            $user->scope?->school?->name ?? '',
            $user->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'E2E8F0']]],
        ];
    }
}

