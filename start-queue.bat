@echo off
echo ========================================
echo Starting Laravel Queue Worker
echo ========================================

cd backend

echo.
echo Checking if .env exists...
if not exist .env (
    echo ERROR: .env file not found!
    echo.
    echo Please run SETUP-NOW.bat first!
    echo.
    pause
    exit /b 1
)

echo.
echo ========================================
echo Starting queue worker...
echo.
echo This processes background jobs like document uploads
echo You'll see "Processing" messages when jobs run
echo.
echo Press Ctrl+C to stop
echo ========================================
echo.

call php artisan queue:work database --tries=3 --timeout=300

pause
