<?php

if (!function_exists('tenant')) {
    /**
     * Get current tenant or tenant property
     *
     * @param string|null $property
     * @return mixed
     */
    function tenant(?string $property = null)
    {
        if (!app()->bound('tenant')) {
            return null;
        }

        $tenant = app('tenant');

        if (!$tenant) {
            return null;
        }

        return $property ? $tenant->{$property} : $tenant;
    }
}

if (!function_exists('hasTenant')) {
    /**
     * Check if there is a current tenant
     *
     * @return bool
     */
    function hasTenant(): bool
    {
        return app()->bound('tenant') && app('tenant') !== null;
    }
}

if (!function_exists('isSuperAdmin')) {
    /**
     * Check if current user is super admin (access to all tenants)
     *
     * @return bool
     */
    function isSuperAdmin(): bool
    {
        return auth()->check() && auth()->user()->hasRole('super_admin');
    }
}

if (!function_exists('tenantUrl')) {
    /**
     * Generate URL for specific tenant
     *
     * @param int|\App\Models\Tenant $tenant
     * @param string $path
     * @return string
     */
    function tenantUrl($tenant, string $path = ''): string
    {
        if (is_int($tenant)) {
            $tenant = \App\Models\Tenant::find($tenant);
        }

        if (!$tenant) {
            return url($path);
        }

        $baseDomain = config('app.base_domain', 'education.go.tz');
        $protocol = config('app.url_scheme', 'https');
        
        $url = $protocol . '://' . $tenant->subdomain . '.' . $baseDomain;
        
        return $path ? $url . '/' . ltrim($path, '/') : $url;
    }
}

