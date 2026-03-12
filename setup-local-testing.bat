@echo off
echo ====================================
echo Tanzania Education System
echo Local Multi-Tenancy Setup
echo ====================================
echo.

echo Step 1: Checking administrator privileges...
net session >nul 2>&1
if %errorLevel% == 0 (
    echo [OK] Running as Administrator
    echo.
) else (
    echo [ERROR] This script must be run as Administrator!
    echo.
    echo Right-click this file and select "Run as administrator"
    echo.
    pause
    exit /b 1
)

echo Step 2: Backing up hosts file...
copy C:\Windows\System32\drivers\etc\hosts C:\Windows\System32\drivers\etc\hosts.backup >nul
echo [OK] Backup created: hosts.backup
echo.

echo Step 3: Checking if entries already exist...
findstr /C:"education.test" C:\Windows\System32\drivers\etc\hosts >nul
if %errorLevel% == 0 (
    echo [INFO] Entries already exist in hosts file
    echo.
    goto :flush_dns
)

echo Step 4: Adding entries to hosts file...
echo. >> C:\Windows\System32\drivers\etc\hosts
echo # Tanzania Education System - Local Testing >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 mara.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 dodoma.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 mbeya.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 arusha.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 dar-es-salaam.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 kilimanjaro.education.test >> C:\Windows\System32\drivers\etc\hosts
echo 127.0.0.1 mwanza.education.test >> C:\Windows\System32\drivers\etc\hosts
echo [OK] Entries added to hosts file
echo.

:flush_dns
echo Step 5: Flushing DNS cache...
ipconfig /flushdns >nul
echo [OK] DNS cache flushed
echo.

echo Step 6: Testing connectivity...
ping -n 1 mara.education.test >nul 2>&1
if %errorLevel% == 0 (
    echo [OK] mara.education.test is reachable
) else (
    echo [WARNING] Could not ping mara.education.test
)
echo.

echo ====================================
echo Setup Complete!
echo ====================================
echo.
echo Next steps:
echo 1. Update your .env file with:
echo    APP_BASE_DOMAIN=education.test
echo    APP_URL_SCHEME=http
echo.
echo 2. Clear caches:
echo    php artisan config:clear
echo.
echo 3. Start server:
echo    php artisan serve
echo.
echo 4. Visit in browser:
echo    http://mara.education.test:8000
echo.
pause

