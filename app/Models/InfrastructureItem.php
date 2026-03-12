<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;
use App\Models\Region;
use App\Models\District;
use App\Models\Ward;

class InfrastructureItem extends Model
{
    use HasFactory, SoftDeletes, HierarchicalScope, BelongsToTenant;

    protected $fillable = [
        'item_code','school_id','ward_id','district_id','region_id','category','sub_category','name',
        'condition','status','quantity','capacity','year_built','last_inspection_at','next_maintenance_due',
        'estimated_value','latitude','longitude','photo_count','notes','created_by','updated_by'
    ];

    protected $casts = [
        'last_inspection_at' => 'datetime',
        'next_maintenance_due' => 'date',
    ];

    public function maintenanceLogs()
    {
        return $this->hasMany(InfrastructureMaintenanceLog::class);
    }

    public function inspections()
    {
        return $this->hasMany(InfrastructureInspection::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(InfrastructureAuditLog::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    /**
     * Get the assets located in this infrastructure.
     */
    public function assets()
    {
        return $this->hasMany(Asset::class, 'infrastructure_id');
    }

    /**
     * Scope to filter by status
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope to filter operational items
     */
    public function scopeOperational($query)
    {
        return $query->where('status', 'operational');
    }

    /**
     * Scope to filter by condition
     */
    public function scopeInCondition($query, string $condition)
    {
        return $query->where('condition', $condition);
    }

    /**
     * Scope to filter critical items
     */
    public function scopeCritical($query)
    {
        return $query->where('condition', 'critical');
    }

    /**
     * Scope to filter by category
     */
    public function scopeOfCategory($query, string $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Scope to filter by school
     */
    public function scopeInSchool($query, int $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    /**
     * Scope to filter by ward
     */
    public function scopeInWard($query, int $wardId)
    {
        return $query->where('ward_id', $wardId);
    }

    /**
     * Scope to filter by district
     */
    public function scopeInDistrict($query, int $districtId)
    {
        return $query->where('district_id', $districtId);
    }

    /**
     * Scope to filter by region
     */
    public function scopeInRegion($query, int $regionId)
    {
        return $query->where('region_id', $regionId);
    }
}
