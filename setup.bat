@echo off
REM FBR Digital Invoicing - Quick Setup Script for Windows
REM This script verifies requirements and helps configure the application

echo ========================================
echo FBR Digital Invoicing - Setup
echo ========================================
echo.

REM Check PHP version
echo [1/4] Checking PHP version...
php -v >nul 2>&1
if %ERRORLEVEL% neq 0 (
    echo ERROR: PHP is not installed or not in PATH
    echo Please install PHP 8.1 or higher
    pause
    exit /b 1
)

php -r "if(version_compare(PHP_VERSION, '8.1.0') < 0) { echo 'ERROR: PHP 8.1+ required. Current: ' . PHP_VERSION; exit(1); } else { echo 'OK: PHP ' . PHP_VERSION . ' detected'; }"
if %ERRORLEVEL% neq 0 (
    pause
    exit /b 1
)
echo.

REM Check required extensions
echo [2/4] Checking PHP extensions...
php -r "if(!extension_loaded('curl')) { echo 'ERROR: curl extension not found'; exit(1); } else { echo 'OK: curl extension loaded'; }"
if %ERRORLEVEL% neq 0 (
    pause
    exit /b 1
)

php -r "if(!extension_loaded('pdo_sqlite')) { echo 'ERROR: pdo_sqlite extension not found'; exit(1); } else { echo 'OK: pdo_sqlite extension loaded'; }"
if %ERRORLEVEL% neq 0 (
    pause
    exit /b 1
)

php -r "if(!extension_loaded('json')) { echo 'ERROR: json extension not found'; exit(1); } else { echo 'OK: json extension loaded'; }"
if %ERRORLEVEL% neq 0 (
    pause
    exit /b 1
)

php -r "if(!extension_loaded('mbstring')) { echo 'ERROR: mbstring extension not found'; exit(1); } else { echo 'OK: mbstring extension loaded'; }"
if %ERRORLEVEL% neq 0 (
    pause
    exit /b 1
)
echo.

REM Check/Create .env file
echo [3/4] Checking environment configuration...
if not exist ".env" (
    echo Creating .env file from .env.example...
    copy .env.example .env >nul
    echo IMPORTANT: Edit .env file and add your FBR Bearer token
    echo.
) else (
    echo OK: .env file exists
    echo.
)

REM Check database directory
echo [4/4] Checking database directory...
if not exist "db" (
    mkdir db
    echo Created db directory
) else (
    echo OK: db directory exists
)
echo.

echo ========================================
echo Setup Complete!
echo ========================================
echo.
echo Next Steps:
echo 1. Edit .env file and add your FBR_BEARER_TOKEN
echo 2. Start your web server (XAMPP Apache or PHP built-in)
echo 3. Open http://localhost/FBR in your browser
echo.
echo To start PHP built-in server:
echo    php -S localhost:8000
echo.
echo For documentation, see README.md
echo.
pause
