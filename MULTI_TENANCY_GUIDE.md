# Multi-Tenancy Implementation Guide

## Overview

This guide shows how to add multi-tenancy to the National Education System, allowing multiple regions to have their own subdomains while sharing the same database.

---

## Architecture: Single Database Multi-Tenancy

```
Architecture:
├── Single Database
├── tenant_id column in all tables
├── Subdomain routing (mara.education.go.tz, mbeya.education.go.tz)
├── Automatic tenant scoping
└── Cross-tenant reporting for Ministry
```

---

## Step 1: Create Tenants Table

### Migration
```php
<?php
// database/migrations/2025_12_13_000001_create_tenants_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // "Mara Region"
            $table->string('slug')->unique(); // "mara"
            $table->string('subdomain')->unique(); // "mara"
            $table->string('domain')->nullable(); // Custom domain (optional)
            $table->json('settings')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add tenant_id to existing tables
        $tables = [
            'users', 'regions', 'districts', 'wards', 'schools',
            'infrastructure_items', 'assets', 'activity_logs',
            'archived_users', 'infrastructure_maintenance_logs'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->foreignId('tenant_id')->nullable()->after('id');
                $table->index('tenant_id');
            });
        }
    }

    public function down(): void
    {
        $tables = [
            'users', 'regions', 'districts', 'wards', 'schools',
            'infrastructure_items', 'assets', 'activity_logs',
            'archived_users', 'infrastructure_maintenance_logs'
        ];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('tenant_id');
            });
        }

        Schema::dropIfExists('tenants');
    }
};
```

---

## Step 2: Create Tenant Model

```php
<?php
// app/Models/Tenant.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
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

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
```

---

## Step 3: Create Tenant Scope Trait

```php
<?php
// app/Traits/BelongsToTenant.php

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
            if (!$model->tenant_id && $tenantId = tenant('id')) {
                $model->tenant_id = $tenantId;
            }
        });

        // Automatically scope all queries by tenant
        static::addGlobalScope('tenant', function (Builder $builder) {
            if ($tenantId = tenant('id')) {
                $builder->where($builder->getQuery()->from . '.tenant_id', $tenantId);
            }
        });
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
     * Scope query without tenant filter (for super admin)
     */
    public function scopeWithoutTenantScope(Builder $query)
    {
        return $query->withoutGlobalScope('tenant');
    }
}
```

---

## Step 4: Create Tenant Middleware

```php
<?php
// app/Http/Middleware/IdentifyTenant.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Tenant;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        $tenant = $this->resolveTenant($request);

        if (!$tenant) {
            abort(404, 'Tenant not found');
        }

        // Store tenant in application container
        app()->instance('tenant', $tenant);

        // Store in config for easy access
        config(['app.tenant' => $tenant]);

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
        return Tenant::findByDomain($host);
    }

    /**
     * Extract subdomain from host
     */
    protected function getSubdomain(string $host): ?string
    {
        $parts = explode('.', $host);
        
        // If host is subdomain.education.go.tz
        if (count($parts) >= 4) {
            return $parts[0];
        }

        // If host is subdomain.localhost (for development)
        if (count($parts) >= 2 && $parts[1] === 'localhost') {
            return $parts[0];
        }

        return null;
    }
}
```

---

## Step 5: Helper Functions

```php
<?php
// app/helpers.php (create this file)

if (!function_exists('tenant')) {
    /**
     * Get current tenant or tenant property
     */
    function tenant(?string $property = null)
    {
        $tenant = app('tenant');

        if (!$tenant) {
            return null;
        }

        return $property ? $tenant->{$property} : $tenant;
    }
}

if (!function_exists('isSuperAdmin')) {
    /**
     * Check if current user is super admin (access to all tenants)
     */
    function isSuperAdmin(): bool
    {
        return auth()->check() && auth()->user()->hasRole('super_admin');
    }
}
```

Add to `composer.json`:
```json
"autoload": {
    "files": [
        "app/helpers.php"
    ],
    "psr-4": {
        "App\\": "app/"
    }
}
```

Run: `composer dump-autoload`

---

## Step 6: Update Models

Add the trait to all models that need tenant scoping:

```php
<?php
// app/Models/User.php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use BelongsToTenant; // Add this

    // ... rest of the model
}
```

Apply to:
- ✅ User
- ✅ Region
- ✅ District
- ✅ Ward
- ✅ School
- ✅ InfrastructureItem
- ✅ Asset
- ✅ ActivityLog
- ✅ ArchivedUser

---

## Step 7: Register Middleware

```php
<?php
// bootstrap/app.php

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add tenant middleware
        $middleware->web(append: [
            \App\Http\Middleware\IdentifyTenant::class,
        ]);
    })
    // ... rest of config
```

---

## Step 8: Update Statistics Service

```php
<?php
// app/Services/StatisticsService.php

// Update cache keys to include tenant_id
private function getCacheKey(string $key): string
{
    $tenantId = tenant('id') ?? 'global';
    return self::CACHE_PREFIX . $tenantId . ':' . $key;
}

// Example:
public function getSuperAdminStats(): array
{
    $cacheKey = $this->getCacheKey('super_admin');
    
    return Cache::remember($cacheKey, self::CACHE_TTL, function () {
        // ... existing logic
        // Queries will automatically be scoped to tenant
    });
}
```

---

## Step 9: Seed Tenants

```php
<?php
// database/seeders/TenantSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tenant;

class TenantSeeder extends Seeder
{
    public function run(): void
    {
        $tenants = [
            [
                'name' => 'Mara Region',
                'slug' => 'mara',
                'subdomain' => 'mara',
            ],
            [
                'name' => 'Mbeya Region',
                'slug' => 'mbeya',
                'subdomain' => 'mbeya',
            ],
            [
                'name' => 'Dodoma Region',
                'slug' => 'dodoma',
                'subdomain' => 'dodoma',
            ],
            [
                'name' => 'Dar es Salaam Region',
                'slug' => 'dar',
                'subdomain' => 'dar',
            ],
            // Add all regions...
        ];

        foreach ($tenants as $tenantData) {
            Tenant::create($tenantData);
        }
    }
}
```

---

## Step 10: Assign Existing Data to Tenants

```php
<?php
// app/Console/Commands/AssignDataToTenants.php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Tenant;
use App\Models\Region;
use App\Models\School;
use App\Models\User;

class AssignDataToTenants extends Command
{
    protected $signature = 'tenants:assign-data';
    protected $description = 'Assign existing data to tenants based on regions';

    public function handle()
    {
        $this->info('Assigning data to tenants...');

        // For each region, create/find tenant and assign data
        $regions = Region::withoutGlobalScope('tenant')->get();

        foreach ($regions as $region) {
            // Find or create tenant for this region
            $tenant = Tenant::firstOrCreate(
                ['slug' => \Str::slug($region->name)],
                [
                    'name' => $region->name,
                    'subdomain' => \Str::slug($region->name),
                ]
            );

            $this->info("Processing {$region->name}...");

            // Assign region to tenant
            $region->update(['tenant_id' => $tenant->id]);

            // Assign districts
            $region->districts()->withoutGlobalScope('tenant')
                ->update(['tenant_id' => $tenant->id]);

            // Assign wards
            $region->wards()->withoutGlobalScope('tenant')
                ->update(['tenant_id' => $tenant->id]);

            // Assign schools
            School::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->update(['tenant_id' => $tenant->id]);

            // Assign users
            User::withoutGlobalScope('tenant')
                ->where('region_id', $region->id)
                ->update(['tenant_id' => $tenant->id]);

            $this->info("✓ {$region->name} assigned to tenant");
        }

        $this->info('✅ Data assignment complete!');
    }
}
```

---

## Step 11: Development Setup

### Update .env
```env
APP_URL=http://education.test
TENANT_CENTRAL_DOMAIN=education.test

# For development, add to /etc/hosts (Mac/Linux) or C:\Windows\System32\drivers\etc\hosts (Windows):
# 127.0.0.1 education.test
# 127.0.0.1 mara.education.test
# 127.0.0.1 mbeya.education.test
```

---

## Step 12: Usage Examples

### In Controllers
```php
// Automatically scoped to current tenant
$schools = School::all(); // Only returns schools for current tenant

// Access tenant info
$tenantName = tenant('name');
$tenantId = tenant('id');

// Super admin access (bypass tenant scope)
if (isSuperAdmin()) {
    $allSchools = School::withoutTenantScope()->get();
}
```

### In Views
```blade
<!-- Display tenant name -->
<h1>{{ tenant('name') }} Education System</h1>

<!-- Tenant-specific branding -->
@if(tenant('slug') === 'mara')
    <img src="/logos/mara-logo.png" alt="Mara Region">
@endif
```

---

## Benefits

### For Regional Officers
- ✅ Own subdomain (mara.education.go.tz)
- ✅ See only their region's data
- ✅ Custom branding per region
- ✅ Independent usage

### For Ministry (Super Admin)
- ✅ Access all regions from main domain
- ✅ Cross-region reporting
- ✅ Central management
- ✅ Unified view

### Technical Benefits
- ✅ Data isolation (no accidental cross-contamination)
- ✅ Easy to scale
- ✅ Shared infrastructure (cost-effective)
- ✅ Automatic scoping (developer-friendly)

---

## Testing

```php
// tests/Feature/MultiTenancyTest.php

public function test_tenant_data_isolation()
{
    $tenant1 = Tenant::factory()->create(['subdomain' => 'mara']);
    $tenant2 = Tenant::factory()->create(['subdomain' => 'mbeya']);

    // Set tenant 1 context
    app()->instance('tenant', $tenant1);
    $school1 = School::factory()->create(['name' => 'Mara School']);

    // Set tenant 2 context
    app()->instance('tenant', $tenant2);
    $school2 = School::factory()->create(['name' => 'Mbeya School']);

    // Verify isolation
    $this->assertCount(1, School::all());
    $this->assertEquals('Mbeya School', School::first()->name);

    // Switch back to tenant 1
    app()->instance('tenant', $tenant1);
    $this->assertEquals('Mara School', School::first()->name);
}
```

---

## Migration Path

### Phase 1: Prepare (1 day)
1. Run tenant migration
2. Seed tenants
3. Test in development

### Phase 2: Assign Data (1 day)
1. Run `php artisan tenants:assign-data`
2. Verify data integrity
3. Test each tenant

### Phase 3: Deploy (1 day)
1. Deploy to staging
2. Configure DNS for subdomains
3. Test all tenants
4. Deploy to production

### Phase 4: Monitor (ongoing)
1. Monitor tenant access
2. Check data isolation
3. Optimize per-tenant performance

---

## DNS Configuration

### Wildcard DNS
```
*.education.go.tz  →  Your Server IP
```

This allows any subdomain to work automatically.

### Or Individual Subdomains
```
mara.education.go.tz     →  Your Server IP
mbeya.education.go.tz    →  Your Server IP
dodoma.education.go.tz   →  Your Server IP
```

---

## Conclusion

This multi-tenancy approach:
- ✅ Uses single database (cost-effective)
- ✅ Provides data isolation (secure)
- ✅ Allows subdomain routing (professional)
- ✅ Maintains cross-tenant reporting (for Ministry)
- ✅ Easy to implement (few days)
- ✅ Developer-friendly (automatic scoping)

**Perfect for Tanzania's National Education System!**

