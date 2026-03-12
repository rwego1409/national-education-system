<?php

namespace App\Exports;

use App\Models\Asset;
use Illuminate\Support\Facades\Auth;

class AssetsExport
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = Asset::with(['school.ward.district.region', 'tenant']);

        // Apply hierarchical filtering
        $user = Auth::user();
        if (!$user->hasRole('super_admin')) {
            $query->byUserHierarchy();
        }

        // Apply additional filters
        if (!empty($this->filters['school_id'])) {
            $query->where('school_id', $this->filters['school_id']);
        }

        if (!empty($this->filters['asset_type'])) {
            $query->where('asset_type', $this->filters['asset_type']);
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
            'Asset Tag',
            'Name',
            'Asset Type',
            'Description',
            'Serial Number',
            'Model',
            'Manufacturer',
            'Acquisition Date',
            'Purchase Price',
            'Current Value',
            'Condition',
            'Location',
            'Assigned To',
            'School',
            'Status',
            'Created At',
        ];
    }

    public function map($asset): array
    {
        return [
            $asset->id,
            $asset->asset_tag,
            $asset->name,
            $asset->asset_type,
            $asset->description,
            $asset->serial_number,
            $asset->model,
            $asset->manufacturer,
            $asset->acquisition_date ? $asset->acquisition_date->format('Y-m-d') : '',
            $asset->purchase_price,
            $asset->current_value,
            $asset->condition,
            $asset->location,
            $asset->assigned_to,
            $asset->school?->name ?? '',
            $asset->status,
            $asset->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function styles($sheet)
    {
        return [
            1 => ['font' => ['bold' => true], 'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '10B981']]],
        ];
    }
}

