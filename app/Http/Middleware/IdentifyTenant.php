<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $tenant = $this->resolveTenant($request);
        $requiresTenant = $this->requiresTenant($request);
        
        if ($request->path() === 'users' || $request->path() === 'teachers') {
            \Log::info('IdentifyTenant Management Route', [
                'host' => $host,
                'path' => $request->path(),
                'is_main_domain' => $this->isMainDomain($host),
                'tenant' => $tenant?->name,
                'requiresTenant' => $requiresTenant,
            ]);
        }

        if (!$tenant && $requiresTenant) {
            abort(404, 'Tenant not found');
        }

        if ($tenant) {
            // Store tenant in application container
            app()->instance('tenant', $tenant);

            // Store in config for easy access
            config(['app.tenant' => $tenant]);
        }

        return $next($request);
    }

    /**
     * Resolve tenant from request
     */
    protected function resolveTenant(Request $request): ?Tenant
    {
        // Try subdomain first
        $host = $request->getHost();
        $subdomain = $this->getSubdomain($host);

        if ($subdomain && $subdomain !== 'www') {
            $tenant = Tenant::findBySubdomain($subdomain);
            if ($tenant) {
                return $tenant;
            }
        }

        // Try custom domain
        $tenant = Tenant::findByDomain($host);
        if ($tenant) {
            return $tenant;
        }

        // Check if accessing main domain (for super admin)
        if ($this->isMainDomain($host)) {
            return null; // No tenant for main domain
        }

        return null;
    }

    /**
     * Extract subdomain from host
     */
    protected function getSubdomain(string $host): ?string
    {
        $baseDomain = config('app.base_domain', 'education.go.tz');
        
        // Remove base domain to get subdomain
        $subdomain = str_replace('.' . $baseDomain, '', $host);
        
        // If nothing changed, no subdomain
        if ($subdomain === $host) {
            // Check for localhost development
            $parts = explode('.', $host);
            if (count($parts) >= 2 && in_array($parts[count($parts) - 1], ['localhost', 'test'])) {
                return $parts[0];
            }
            return null;
        }

        // Remove www if present
        $subdomain = str_replace('www.', '', $subdomain);
        
        return $subdomain ?: null;
    }

    /**
     * Check if host is main domain
     */
    protected function isMainDomain(string $host): bool
    {
        $baseDomain = config('app.base_domain', 'education.go.tz');
        
        // Handle localhost and IP addresses without subdomains
        // These are treated as main domain
        $hostOnly = explode(':', $host)[0];
        if (in_array($hostOnly, ['localhost', '127.0.0.1', '::1'])) {
            return true;
        }
        
        // Direct match for configured base domain
        if ($hostOnly === $baseDomain || $hostOnly === 'www.' . $baseDomain) {
            return true;
        }
        
        // For local domains like "education.test", check if we have no subdomain
        $parts = explode('.', $hostOnly);
        if (count($parts) === 2) {
            // This is a domain like "education.test" with no subdomain
            // Check if the first part matches the first part of base domain
            $baseParts = explode('.', $baseDomain);
            if ($parts[0] === $baseParts[0]) {
                // This is the main domain (e.g., education.test is main, mara.education.test is subdomain)
                return true;
            }
        }
        
        return false;
    }

    /**
     * Check if request requires a tenant
     */
    protected function requiresTenant(Request $request): bool
    {
        $path = $request->path();
        $host = $request->getHost();
        
        // If accessing main domain (no subdomain), don't require tenant
        // Super admin routes work on main domain without tenant scoping
        if ($this->isMainDomain($host)) {
            return false;
        }

        // Don't require tenant for certain routes even on subdomains
        $exemptRoutes = [
            '',           // Root path
            'login',
            'register',
            'forgot-password',
            'password/reset',
        ];

        // Check exact path or starts with exempt route
        foreach ($exemptRoutes as $route) {
            if ($path === $route || str_starts_with($path, $route . '/')) {
                return false;
            }
        }

        // Check wildcard patterns
        if (str_contains($path, 'password') || str_contains($path, 'verify-email') || str_contains($path, 'confirm-password')) {
            return false;
        }

        // Don't require tenant for API routes (they can specify tenant ID)
        if (str_starts_with($path, 'api/')) {
            return false;
        }

        return true;
    }
}

