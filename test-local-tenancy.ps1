# Tanzania Education System - Local Tenancy Test
# Run this script to verify your multi-tenancy setup

Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "Tanzania Education System" -ForegroundColor Cyan
Write-Host "Local Multi-Tenancy Test" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""

# Test 1: Check hosts file
Write-Host "Test 1: Checking hosts file..." -ForegroundColor Yellow
$hostsContent = Get-Content C:\Windows\System32\drivers\etc\hosts -ErrorAction SilentlyContinue
if ($hostsContent -match "mara.education.test") {
    Write-Host "[PASS] Hosts file configured" -ForegroundColor Green
} else {
    Write-Host "[FAIL] Hosts file not configured!" -ForegroundColor Red
    Write-Host "       Run setup-local-testing.bat as Administrator" -ForegroundColor Yellow
}
Write-Host ""

# Test 2: Check .env file
Write-Host "Test 2: Checking .env configuration..." -ForegroundColor Yellow
$envContent = Get-Content .env -ErrorAction SilentlyContinue
if ($envContent -match "APP_BASE_DOMAIN=education.test") {
    Write-Host "[PASS] .env configured for local testing" -ForegroundColor Green
} else {
    Write-Host "[FAIL] .env not configured!" -ForegroundColor Red
    Write-Host "       Add: APP_BASE_DOMAIN=education.test" -ForegroundColor Yellow
}
Write-Host ""

# Test 3: Test DNS resolution
Write-Host "Test 3: Testing DNS resolution..." -ForegroundColor Yellow
try {
    $result = Test-Connection -ComputerName mara.education.test -Count 1 -Quiet
    if ($result) {
        Write-Host "[PASS] mara.education.test resolves to 127.0.0.1" -ForegroundColor Green
    } else {
        Write-Host "[FAIL] Cannot reach mara.education.test" -ForegroundColor Red
    }
} catch {
    Write-Host "[FAIL] DNS resolution failed" -ForegroundColor Red
}
Write-Host ""

# Test 4: Check database tenants
Write-Host "Test 4: Checking database tenants..." -ForegroundColor Yellow
try {
    $tenantCount = php artisan tinker --execute="echo App\Models\Tenant::count();" 2>$null
    if ($tenantCount -match "\d+") {
        $count = $matches[0]
        if ($count -eq 31) {
            Write-Host "[PASS] All 31 tenants exist in database" -ForegroundColor Green
        } else {
            Write-Host "[WARN] Found $count tenants (expected 31)" -ForegroundColor Yellow
        }
    }
} catch {
    Write-Host "[SKIP] Could not check database" -ForegroundColor Yellow
}
Write-Host ""

# Test 5: Check if server is running
Write-Host "Test 5: Checking if Laravel server is running..." -ForegroundColor Yellow
try {
    $response = Invoke-WebRequest -Uri "http://127.0.0.1:8000" -TimeoutSec 2 -ErrorAction Stop
    Write-Host "[PASS] Laravel server is running on port 8000" -ForegroundColor Green
} catch {
    Write-Host "[INFO] Server not running" -ForegroundColor Yellow
    Write-Host "       Start with: php artisan serve" -ForegroundColor Cyan
}
Write-Host ""

# Summary
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host "Test Summary" -ForegroundColor Cyan
Write-Host "=====================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Next steps:" -ForegroundColor White
Write-Host "1. If hosts file not configured:" -ForegroundColor Gray
Write-Host "   Run: setup-local-testing.bat (as Administrator)" -ForegroundColor Cyan
Write-Host ""
Write-Host "2. Clear caches:" -ForegroundColor Gray
Write-Host "   php artisan config:clear" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Start the server:" -ForegroundColor Gray
Write-Host "   php artisan serve" -ForegroundColor Cyan
Write-Host ""
Write-Host "4. Test in browser:" -ForegroundColor Gray
Write-Host "   http://mara.education.test:8000" -ForegroundColor Cyan
Write-Host "   http://dodoma.education.test:8000" -ForegroundColor Cyan
Write-Host "   http://education.test:8000" -ForegroundColor Cyan
Write-Host ""

