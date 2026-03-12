<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\HierarchicalScope;
use App\Traits\BelongsToTenant;

class School extends Model
{
    use HasFactory, HierarchicalScope, BelongsToTenant;

    protected $fillable = [
        'school_prem','emis_code','code','name','type','ownership','level','status','classroom_count',
        'ward_id','district_id','region_id','lat','lng','address','headteacher_user_id','registered_at'
    ];

    public function region()
    {
        return $this->belongsTo(Region::class);
    }

    public function district()
    {
        return $this->belongsTo(District::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }
    
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function teachers()
    {
        return $this->hasMany(User::class)->whereHas('roles', fn($q) => $q->where('name', 'teacher'));
    }

    public function students()
    {
        return $this->hasMany(User::class)->whereHas('roles', fn($q) => $q->where('name', 'student'));
    }

    public function infrastructure()
    {
        return $this->hasMany(InfrastructureItem::class);
    }

    /**
     * Scope to filter operational schools
     */
    public function scopeOperational($query)
    {
        return $query->where('status', 'operational');
    }

    /**
     * Scope to filter by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to filter by region
     */
    public function scopeInRegion($query, int $regionId)
    {
        return $query->where('region_id', $regionId);
    }

    /**
     * Scope to filter by district
     */
    public function scopeInDistrict($query, int $districtId)
    {
        return $query->where('district_id', $districtId);
    }

    /**
     * Scope to filter by ward
     */
    public function scopeInWard($query, int $wardId)
    {
        return $query->where('ward_id', $wardId);
    }

    /**
     * Scope with common relationships preloaded
     */
    public function scopeWithLocationDetails($query)
    {
        return $query->with(['ward:id,name,district_id', 'district:id,name,region_id', 'region:id,name']);
    }
}
