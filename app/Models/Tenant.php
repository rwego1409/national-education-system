<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'subdomain',
        'domain',
        'settings',
        'is_active'
    ];

    protected $casts = [
        'settings' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get tenant by subdomain
     */
    public static function findBySubdomain(string $subdomain): ?self
    {
        return static::where('subdomain', $subdomain)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get tenant by domain
     */
    public static function findByDomain(string $domain): ?self
    {
        return static::where('domain', $domain)
            ->where('is_active', true)
            ->first();
    }

    /**
     * Get current tenant from application context
     */
    public static function current(): ?self
    {
        return app('tenant');
    }

    /**
     * Check if there is a current tenant
     */
    public static function hasCurrent(): bool
    {
        return app()->bound('tenant') && app('tenant') !== null;
    }

    /**
     * Relationships
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function regions()
    {
        return $this->hasMany(Region::class);
    }

    public function districts()
    {
        return $this->hasMany(District::class);
    }

    public function wards()
    {
        return $this->hasMany(Ward::class);
    }

    public function schools()
    {
        return $this->hasMany(School::class);
    }

    public function infrastructureItems()
    {
        return $this->hasMany(InfrastructureItem::class);
    }

    /**
     * Get statistics for this tenant
     */
    public function getStatsAttribute()
    {
        return [
            'regions_count' => $this->regions()->count(),
            'districts_count' => $this->districts()->count(),
            'wards_count' => $this->wards()->count(),
            'schools_count' => $this->schools()->count(),
            'users_count' => $this->users()->count(),
        ];
    }
}

