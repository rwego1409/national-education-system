# Local Multi-Tenancy Testing Guide

## 🧪 Test Your Multi-Tenant System Locally

This guide shows you how to test all regional subdomains on your local Windows machine.

---

## Step 1: Update Your Hosts File (2 minutes)

### Windows:
1. **Open Notepad as Administrator**:
   - Press `Win + X`
   - Click "Notepad" or "Windows Terminal (Admin)"

2. **Open the hosts file**:
   ```
   C:\Windows\System32\drivers\etc\hosts
   ```

3. **Add these lines** at the bottom:
   ```
   # Tanzania Education System - Local Testing
   127.0.0.1 education.test
   127.0.0.1 mara.education.test
   127.0.0.1 dodoma.education.test
   127.0.0.1 mbeya.education.test
   127.0.0.1 arusha.education.test
   127.0.0.1 dar-es-salaam.education.test
   ```

4. **Save the file**

5. **Flush DNS cache** (in PowerShell/CMD):
   ```powershell
   ipconfig /flushdns
   ```

---

## Step 2: Update Your .env File (1 minute)

Add these lines to your `.env`:

```env
# Multi-Tenancy Configuration
APP_BASE_DOMAIN=education.test
APP_URL_SCHEME=http
```

Your `.env` should already have:
```env
APP_URL=http://127.0.0.1:8000
APP_ENV=local
APP_DEBUG=true
```

---

## Step 3: Clear Caches (30 seconds)

```bash
php artisan config:clear
php artisan cache:clear
php artisan route:clear
```

---

## Step 4: Start the Development Server (30 seconds)

```bash
php artisan serve
```

You should see:
```
Starting Laravel development server: http://127.0.0.1:8000
```

---

## Step 5: Test in Browser

### Test 1: Main Domain (Ministry)
Open browser: http://education.test:8000

**Expected**:
- Shows login page
- Login as super admin
- Should see ALL regions' data

### Test 2: Mara Region Subdomain
Open browser: http://mara.education.test:8000

**Expected**:
- Shows login page
- Login as Mara regional officer
- Should see ONLY Mara region data:
  - 8 districts
  - 12 schools
  - 263 infrastructure items

### Test 3: Dodoma Region Subdomain
Open browser: http://dodoma.education.test:8000

**Expected**:
- Shows login page
- Should show empty or "no data" (Dodoma has no data yet)

### Test 4: Other Regions
Try: http://mbeya.education.test:8000

**Expected**:
- Should work (tenant exists)
- Will show no data (no Mbeya data seeded yet)

---

## 🧪 Quick Test Commands

### Test 1: Verify Tenants Exist
```bash
php artisan tinker
```

```php
// List all tenants
\App\Models\Tenant::all()->pluck('name', 'subdomain');

// Should show:
// [
//   "arusha" => "Arusha Region",
//   "mara" => "Mara Region",
//   "dodoma" => "Dodoma Region",
//   ... 28 more
// ]

exit;
```

### Test 2: Check Mara Data
```bash
php artisan tinker
```

```php
// Set Mara as current tenant
$mara = \App\Models\Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);

// Check data
echo "Schools: " . \App\Models\School::count() . "\n";
echo "Districts: " . \App\Models\District::count() . "\n";
echo "Infrastructure: " . \App\Models\InfrastructureItem::count() . "\n";

// Should show:
// Schools: 12
// Districts: 8
// Infrastructure: 263

exit;
```

### Test 3: Test Data Isolation
```bash
php artisan tinker
```

```php
// Test Mara
$mara = \App\Models\Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);
$maraSchools = \App\Models\School::count();
echo "Mara schools: {$maraSchools}\n";

// Switch to Dodoma
$dodoma = \App\Models\Tenant::where('slug', 'dodoma')->first();
app()->instance('tenant', $dodoma);
$dodomaSchools = \App\Models\School::count();
echo "Dodoma schools: {$dodomaSchools}\n";

// Should show:
// Mara schools: 12
// Dodoma schools: 0

exit;
```

---

## 📊 What You Should See

### At: http://education.test:8000
```
Main domain (no subdomain)
├── Super admin access
├── Can see ALL regions
└── National statistics
```

### At: http://mara.education.test:8000
```
Mara Region Subdomain
├── Only Mara data visible
├── 8 Districts shown
├── 12 Schools shown
└── 263 Infrastructure items
```

### At: http://dodoma.education.test:8000
```
Dodoma Region Subdomain
├── Tenant exists ✓
├── No data yet (0 schools, 0 districts)
└── Ready for Dodoma data to be added
```

---

## 🔍 Debugging

### Issue: "Tenant not found"

**Cause**: Subdomain not resolving

**Fix**:
1. Check hosts file has the entry
2. Flush DNS: `ipconfig /flushdns`
3. Try: `ping mara.education.test` (should show 127.0.0.1)

### Issue: Seeing all data on subdomain

**Cause**: Logged in as super admin

**Fix**:
1. Logout
2. Login as regional officer
3. Or check if user has super_admin role

### Issue: "Connection refused"

**Cause**: Laravel dev server not running

**Fix**:
```bash
php artisan serve
```

### Issue: Showing wrong data

**Cause**: Cache issue

**Fix**:
```bash
php artisan cache:clear
php artisan config:clear
```

---

## 🎯 Testing Checklist

### Basic Tests
- [ ] Main domain loads: http://education.test:8000
- [ ] Mara subdomain loads: http://mara.education.test:8000
- [ ] Dodoma subdomain loads: http://dodoma.education.test:8000
- [ ] Can login to main domain
- [ ] Can login to Mara subdomain

### Data Isolation Tests
- [ ] Mara subdomain shows 12 schools
- [ ] Dodoma subdomain shows 0 schools
- [ ] Main domain (super admin) shows all schools
- [ ] Cannot see other region's data from subdomain

### Functionality Tests
- [ ] Dashboard loads on subdomain
- [ ] Statistics show correct data
- [ ] Can create school on subdomain
- [ ] New school auto-assigned to correct tenant
- [ ] Cannot access other region's schools

---

## 💡 Testing Tips

### Tip 1: Use Different Browsers
- Chrome for main domain (super admin)
- Firefox for Mara subdomain (regional officer)
- Edge for Dodoma subdomain

This prevents session conflicts.

### Tip 2: Create Test Users
```bash
php artisan tinker
```

```php
// Create Mara regional officer
$mara = \App\Models\Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);

$user = \App\Models\User::create([
    'name' => 'Mara Officer',
    'email' => 'mara@test.com',
    'password' => bcrypt('password'),
    'status' => 'active',
    'tenant_id' => $mara->id,
]);

$user->assignRole('aem'); // Regional manager

\App\Models\UserScope::create([
    'user_id' => $user->id,
    'region_id' => 1, // Adjust to your Mara region ID
    'tenant_id' => $mara->id,
]);

echo "Created: mara@test.com / password\n";
exit;
```

### Tip 3: Check Laravel Logs
```bash
# Watch logs in real-time
Get-Content storage/logs/laravel.log -Wait -Tail 50
```

---

## 🚀 Advanced Testing

### Test Auto-Assignment
```bash
php artisan tinker
```

```php
// Set Mara tenant
$mara = \App\Models\Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);

// Create a school (should auto-assign to Mara)
$school = \App\Models\School::create([
    'name' => 'Test School',
    'code' => 'TEST001',
    'school_prem' => 'TEST-001',
    'ward_id' => 1,
    'district_id' => 1,
    'region_id' => 1,
    'type' => 'primary',
    'status' => 'operational',
]);

// Check tenant_id was auto-assigned
echo "School tenant_id: " . $school->tenant_id . "\n";
echo "Mara tenant_id: " . $mara->id . "\n";
// Should match!

exit;
```

### Test Super Admin Bypass
```bash
php artisan tinker
```

```php
// Without tenant (super admin view)
$allSchools = \App\Models\School::withoutTenant()->count();
echo "All schools (super admin): {$allSchools}\n";

// With Mara tenant
$mara = \App\Models\Tenant::where('slug', 'mara')->first();
app()->instance('tenant', $mara);
$maraSchools = \App\Models\School::count();
echo "Mara schools only: {$maraSchools}\n";

exit;
```

---

## 📸 Expected Screenshots

### Main Domain (education.test:8000)
```
╔══════════════════════════════════════════╗
║  Tanzania National Education System     ║
║  Dashboard - Super Admin                ║
╠══════════════════════════════════════════╣
║  Total Regions: 31                      ║
║  Total Schools: 12 (all regions)        ║
║  Total Districts: 8                     ║
╚══════════════════════════════════════════╝
```

### Mara Subdomain (mara.education.test:8000)
```
╔══════════════════════════════════════════╗
║  Mara Region Education System           ║
║  Dashboard - Regional Manager           ║
╠══════════════════════════════════════════╣
║  Schools: 12 (Mara only)                ║
║  Districts: 8 (Mara only)               ║
║  Infrastructure: 263 (Mara only)        ║
╚══════════════════════════════════════════╝
```

---

## ✅ Success Criteria

Your multi-tenancy is working if:

1. ✅ Different subdomains load in browser
2. ✅ Mara subdomain shows only Mara data
3. ✅ Dodoma subdomain shows no data (empty)
4. ✅ Main domain shows all data (super admin)
5. ✅ New records auto-assigned to correct tenant
6. ✅ Cannot access other tenant's data
7. ✅ Tenant middleware is working
8. ✅ Helper functions work (tenant(), hasTenant())

---

## 🎓 Quick Reference

### URLs to Test
```
Main:    http://education.test:8000
Mara:    http://mara.education.test:8000
Dodoma:  http://dodoma.education.test:8000
Mbeya:   http://mbeya.education.test:8000
Arusha:  http://arusha.education.test:8000
```

### Test Commands
```bash
# Check tenants
php artisan tinker
>>> \App\Models\Tenant::count()

# Check Mara data
php artisan tinker
>>> $mara = \App\Models\Tenant::where('slug', 'mara')->first();
>>> app()->instance('tenant', $mara);
>>> \App\Models\School::count()

# Clear cache
php artisan cache:clear

# Restart server
php artisan serve
```

---

## 🆘 Need Help?

### Can't access subdomain?
1. Check hosts file
2. Flush DNS: `ipconfig /flushdns`
3. Restart browser
4. Try: `ping mara.education.test`

### Showing wrong data?
1. Clear cache: `php artisan cache:clear`
2. Check current tenant: `php artisan tinker` → `tenant()`
3. Verify user role
4. Check logs: `storage/logs/laravel.log`

### Server won't start?
1. Check port 8000 not in use
2. Try different port: `php artisan serve --port=8001`
3. Check PHP version: `php -v` (should be 8.2+)

---

**Ready to test! Start your server and visit http://mara.education.test:8000! 🚀**

