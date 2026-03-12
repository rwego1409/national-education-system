<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;

class Asset extends Model
{
    use HasFactory, SoftDeletes, HierarchicalScope, BelongsToTenant;

    protected $fillable = [
        'asset_tag',
        'asset_code',
        'asset_type',
        'description',
        'school_id',
        'infrastructure_id',
        'ward_id',
        'district_id',
        'region_id',
        'tenant_id',
        'category',
        'sub_category',
        'name',
        'brand',
        'model',
        'serial_number',
        'condition',
        'status',
        'quantity',
        'unit_value',
        'total_value',
        'purchase_date',
        'warranty_expiry',
        'last_maintenance_date',
        'next_maintenance_due',
        'assigned_to_user_id',
        'location_description',
        'notes',
        'supplier',
        'invoice_number',
        'photo_count',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_due' => 'date',
        'unit_value' => 'decimal:2',
        'total_value' => 'decimal:2',
        'quantity' => 'integer',
        'photo_count' => 'integer',
    ];

    /**
     * Get the school that owns the asset.
     */
    public function school()
    {
        return $this->belongsTo(School::class);
    }

    /**
     * Get the infrastructure this asset is located in (optional).
     */
    public function infrastructure()
    {
        return $this->belongsTo(InfrastructureItem::class, 'infrastructure_id');
    }

    /**
     * Get the ward for this asset.
     */
    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    /**
     * Get the district for this asset.
     */
    public function district()
    {
        return $this->belongsTo(District::class);
    }

    /**
     * Get the region for this asset.
     */
    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the user this asset is assigned to.
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    /**
     * Get the user who created this record.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the user who last updated this record.
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Calculate total value automatically when saving.
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($asset) {
            if ($asset->unit_value && $asset->quantity) {
                $asset->total_value = $asset->unit_value * $asset->quantity;
            }
        });
    }
}

