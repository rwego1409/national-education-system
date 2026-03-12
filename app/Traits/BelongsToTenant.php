<?php

namespace App\Traits;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait BelongsToTenant
{
    /**
     * Boot the trait
     */
    protected static function bootBelongsToTenant(): void
    {
        // Automatically set tenant_id when creating
        static::creating(function (Model $model) {
            if (!$model->tenant_id && Tenant::hasCurrent()) {
                $model->tenant_id = tenant('id');
            }
        });

        // Automatically scope all queries by tenant
        static::addGlobalScope('tenant', function (Builder $builder) {
            // Check if we should apply tenant scoping
            // If super admin is accessing main domain, don't scope
            if (self::shouldSkipTenantScope()) {
                return;
            }

            // Only apply tenant scope if a tenant is set
            if (Tenant::hasCurrent()) {
                $builder->where($builder->getQuery()->from . '.tenant_id', tenant('id'));
            }
        });
    }

    /**
     * Determine if tenant scope should be skipped
     */
    protected static function shouldSkipTenantScope(): bool
    {
        // If no tenant is set (main domain), don't apply scope
        if (!Tenant::hasCurrent()) {
            return true;
        }

        // If user is super admin, don't apply tenant scope
        try {
            if (auth()->check() && auth()->user()?->hasRole('super_admin')) {
                return true;
            }
        } catch (\Exception $e) {
            // If auth check fails, continue with normal scoping
        }

        return false;
    }

    /**
     * Tenant relationship
     */
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Scope query to specific tenant
     */
    public function scopeForTenant(Builder $query, $tenantId)
    {
        return $query->where($this->getTable() . '.tenant_id', $tenantId);
    }

    /**
     * Scope query without tenant filter
     */
    public function scopeWithoutTenant(Builder $query)
    {
        return $query->withoutGlobalScope('tenant');
    }

    /**
     * Scope query for all tenants (alias for withoutTenant)
     */
    public function scopeAllTenants(Builder $query)
    {
        return $query->withoutGlobalScope('tenant');
    }
}

