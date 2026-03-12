# Multi-Tenancy Implementation Checklist

## ✅ Files Created

All necessary files have been created! Here's what you have:

### Core Files
- ✅ `database/migrations/2025_12_13_000001_create_tenants_table.php`
- ✅ `app/Models/Tenant.php`
- ✅ `app/Traits/BelongsToTenant.php`
- ✅ `app/Http/Middleware/IdentifyTenant.php`
- ✅ `app/helpers.php`
- ✅ `database/seeders/TenantSeeder.php`
- ✅ `app/Console/Commands/AssignDataToTenants.php`

---

## 🚀 Implementation Steps (2-3 Days)

### DAY 1: Setup (2-4 hours)

#### Step 1: Update composer.json (2 minutes)
```bash
# Open composer.json and add helpers.php to autoload
```

Add this to the `autoload` section in `composer.json`:
```json
"autoload": {
    "files": [
        "app/helpers.php"
    ],
    "psr-4": {
        "App\\": "app/",
        "Database\\Factories\\": "database/factories/",
        "Database\\Seeders\\": "database/seeders/"
    }
}
```

Then run:
```bash
composer dump-autoload
```

---

#### Step 2: Add Configuration (3 minutes)

Add to `.env`:
```env
APP_BASE_DOMAIN=education.go.tz
APP_URL_SCHEME=https
```

For local development, also add:
```env
# Local development (add these hosts to /etc/hosts or C:\Windows\System32\drivers\etc\hosts)
# 127.0.0.1 education.test
# 127.0.0.1 mara.education.test
# 127.0.0.1 mbeya.education.test

APP_BASE_DOMAIN=education.test
APP_URL_SCHEME=http
```

---

#### Step 3: Register Middleware (5 minutes)

Update `bootstrap/app.php`:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // Add tenant middleware to web routes
        $middleware->web(append: [
            \App\Http\Middleware\IdentifyTenant::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
```

---

#### Step 4: Update Models (15 minutes)

Add `BelongsToTenant` trait to these models:

**app/Models/User.php:**
```php
use App\Traits\BelongsToTenant;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes, HasRoles, HierarchicalScope, BelongsToTenant;
    // ... rest of model
}
```

**app/Models/Region.php:**
```php
use App\Traits\BelongsToTenant;

class Region extends Model
{
    use HasFactory, HierarchicalScope, BelongsToTenant;
    // ... rest of model
}
```

**Apply to all these models:**
- ✅ `User`
- ✅ `Region`
- ✅ `District`
- ✅ `Ward`
- ✅ `School`
- ✅ `InfrastructureItem`
- ✅ `Asset`
- ✅ `ActivityLog`
- ✅ `ArchivedUser`
- ✅ `InfrastructureMaintenanceLog`
- ✅ `InfrastructureInspection`
- ✅ `UserScope`

---

#### Step 5: Run Database Migration (2 minutes)

```bash
# Check migration status
php artisan migrate:status

# Run migration
php artisan migrate

# Expected output:
# ✓ Created tenants table
# ✓ Added tenant_id to all tables
```

---

#### Step 6: Seed Tenants (1 minute)

```bash
# Create tenants for all 31 regions
php artisan db:seed --class=TenantSeeder

# Expected output:
# ✓ Created 31 tenants for all Tanzania regions
# Sample URLs displayed
```

---

### DAY 2: Data Migration (2-3 hours)

#### Step 7: Dry Run Test (5 minutes)

```bash
# Test what would be assigned (no changes made)
php artisan tenants:assign-data --dry-run

# Review output to verify it looks correct
```

---

#### Step 8: Assign Data to Tenants (10 minutes)

```bash
# Actually assign data
php artisan tenants:assign-data

# Expected output:
# Progress bar showing assignment
# Summary table with counts
# Success message
```

---

#### Step 9: Verify Data Assignment (10 minutes)

```bash
php artisan tinker
```

```php
// Check tenant counts
Tenant::all()->each(function($tenant) {
    echo "{$tenant->name}: {$tenant->schools()->count()} schools\n";
});

// Test data isolation
$mara = Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);

// Should only show Mara region's schools
$maraSchools = \App\Models\School::all();
echo "Mara schools: " . $maraSchools->count() . "\n";

exit;
```

---

#### Step 10: Update Statistics Service (20 minutes)

Update `app/Services/StatisticsService.php`:

```php
// Change cache key generation to include tenant
private function getCacheKey(string $key): string
{
    $tenantId = tenant('id') ?? 'global';
    return self::CACHE_PREFIX . $tenantId . ':' . $key;
}
```

Apply to all methods that use cache.

---

#### Step 11: Clear Caches (1 minute)

```bash
php artisan stats:clear --all
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

---

### DAY 3: Testing & Deployment (3-4 hours)

#### Step 12: Local Testing (30 minutes)

**Setup local hosts:**

Windows: `C:\Windows\System32\drivers\etc\hosts`
Mac/Linux: `/etc/hosts`

Add:
```
127.0.0.1 education.test
127.0.0.1 mara.education.test
127.0.0.1 mbeya.education.test
127.0.0.1 dodoma.education.test
```

**Test in browser:**
1. Visit `http://mara.education.test:8000` → Should show only Mara data
2. Visit `http://mbeya.education.test:8000` → Should show only Mbeya data
3. Visit `http://education.test:8000` → Login as super admin → See all data

---

#### Step 13: Configure DNS (30 minutes)

**Wildcard DNS (Recommended):**
```
*.education.go.tz  A  YOUR_SERVER_IP
```

This automatically routes all subdomains to your server.

**Or configure individual subdomains:**
```
mara.education.go.tz     A  YOUR_SERVER_IP
mbeya.education.go.tz    A  YOUR_SERVER_IP
dodoma.education.go.tz   A  YOUR_SERVER_IP
... (all 31 regions)
```

---

#### Step 14: Nginx Configuration (15 minutes)

Update `/etc/nginx/sites-available/education-system`:

```nginx
server {
    listen 80;
    listen [::]:80;
    
    # Match all subdomains
    server_name ~^(?<subdomain>.+)\.education\.go\.tz$ education.go.tz;
    
    root /var/www/national-education-system/public;
    index index.php index.html;
    
    # Pass subdomain to application
    fastcgi_param HTTP_HOST $host;
    
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # ... rest of your nginx config
}
```

Test and reload:
```bash
sudo nginx -t
sudo systemctl reload nginx
```

---

#### Step 15: Deploy to Production (1 hour)

```bash
# On your server
cd /var/www/national-education-system

# Pull latest code
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Run migrations
php artisan migrate --force

# Seed tenants
php artisan db:seed --class=TenantSeeder

# Assign data to tenants
php artisan tenants:assign-data

# Clear and rebuild caches
php artisan stats:clear --all
php artisan cache:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize

# Restart services
sudo systemctl restart php8.2-fpm
sudo systemctl reload nginx
```

---

#### Step 16: Test All Subdomains (30 minutes)

Test each regional subdomain:

```bash
# Test Mara
curl -I https://mara.education.go.tz

# Test Mbeya  
curl -I https://mbeya.education.go.tz

# Test Dodoma
curl -I https://dodoma.education.go.tz
```

Or use browser to visit:
- ✅ mara.education.go.tz
- ✅ mbeya.education.go.tz
- ✅ dodoma.education.go.tz
- ✅ (test all 31 regions)

---

#### Step 17: Final Verification (15 minutes)

**Verify data isolation:**
1. Login to mara.education.go.tz → See only Mara schools
2. Login to mbeya.education.go.tz → See only Mbeya schools
3. Verify statistics are correct per region
4. Test creating new records (auto-assigned to tenant)

**Verify super admin access:**
1. Login to education.go.tz as super admin
2. Should see ALL regions and schools
3. Can generate national reports

---

## 🎉 Success Criteria

After completion, you should have:

- ✅ **31 regional subdomains** working (all Tanzania regions)
- ✅ **Data isolation** - each subdomain shows only their data
- ✅ **Super admin access** - can see all data from main domain
- ✅ **Automatic tenant assignment** - new records auto-assigned to tenant
- ✅ **Fast performance** - cached per tenant
- ✅ **Professional URLs** - mara.education.go.tz, etc.

---

## 📊 Time Estimate Summary

| Phase | Time | Difficulty |
|-------|------|-----------|
| Day 1: Setup | 2-4 hours | Easy |
| Day 2: Data Migration | 2-3 hours | Medium |
| Day 3: Testing & Deploy | 3-4 hours | Medium |
| **Total** | **7-11 hours** | **Medium** |

**Can be compressed to 1 day if you work 8-10 hours straight!**

---

## 🆘 Troubleshooting

### Issue: "Tenant not found" error
**Solution:**
```bash
# Check if tenants exist
php artisan tinker
>>> Tenant::all()->pluck('subdomain');

# Re-seed if needed
php artisan db:seed --class=TenantSeeder
```

### Issue: Seeing wrong data
**Solution:**
```bash
# Clear caches
php artisan stats:clear --all
php artisan cache:clear

# Verify tenant_id is set
php artisan tinker
>>> \App\Models\School::withoutTenant()->whereNull('tenant_id')->count();
# Should be 0
```

### Issue: Subdomain not resolving
**Solution:**
- Check DNS propagation: `nslookup mara.education.go.tz`
- Check Nginx config: `sudo nginx -t`
- Check server logs: `tail -f /var/log/nginx/error.log`

---

## 🚀 Ready to Start?

Run these commands now to begin:

```bash
# 1. Update composer
composer dump-autoload

# 2. Run migration
php artisan migrate

# 3. Create tenants
php artisan db:seed --class=TenantSeeder

# 4. Test (dry run)
php artisan tenants:assign-data --dry-run

# 5. Assign data
php artisan tenants:assign-data

# 6. Test locally
# Add to hosts file, then visit http://mara.education.test:8000
```

**You're ready to go! 🎉**

