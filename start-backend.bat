@echo off
echo ========================================
echo Starting Laravel Backend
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
echo Checking if vendor folder exists...
if not exist vendor (
    echo ERROR: Dependencies not installed!
    echo.
    echo Please run SETUP-NOW.bat first!
    echo.
    pause
    exit /b 1
)

echo.
echo Checking database...
if not exist database\database.sqlite (
    echo Creating SQLite database...
    type nul > database\database.sqlite
    echo.
    echo Running migrations...
    call php artisan migrate --force
)

echo.
echo Clearing caches...
call php artisan config:clear > nul 2>&1
call php artisan cache:clear > nul 2>&1

echo.
echo ========================================
echo Starting Laravel server on port 8000...
echo.
echo Backend API: http://localhost:8000/api
echo Health check: http://localhost:8000/api/webhooks/health
echo.
echo Press Ctrl+C to stop
echo ========================================
echo.

call php artisan serve

pause
