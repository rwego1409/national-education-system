<?php

namespace App\Exports;

use App\Models\InfrastructureItem;
use Illuminate\Support\Facades\Auth;

class InfrastructureExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = InfrastructureItem::with(['school.ward.district.region', 'tenant']);

        // Apply hierarchical filtering
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['school_id'])) {
            $query->where('school_id', $this->filters['school_id']);
        }

        if (!empty($this->filters['category'])) {
            $query->where('category', $this->filters['category']);
        }

        if (!empty($this->filters['condition'])) {
            $query->where('condition', $this->filters['condition']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Item Code',
            'Name',
            'Category',
            'Description',
            'Quantity',
            'Unit',
            'Condition',
            'Acquisition Date',
            'Cost',
            'School',
            'Region',
            'District',
            'Ward',
            'Status',
            'Created At',
        ];
    }

    public function map($item): array
    {
        return [
            $item->id,
            $item->item_code,
            $item->name,
            $item->category,
            $item->description,
            $item->quantity,
            $item->unit,
            $item->condition,
            $item->acquisition_date ? $item->acquisition_date->format('Y-m-d') : '',
            $item->cost,
            $item->school?->name ?? '',
            $item->region?->name ?? '',
            $item->district?->name ?? '',
            $item->ward?->name ?? '',
            $item->status,
            $item->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'F59E0B']]],
        ];
    }
}

