@echo off
echo ========================================
echo DOCKER SETUP - Accounting SaaS
echo ========================================
echo.

REM Check if Docker is running
docker info >nul 2>&1
if errorlevel 1 (
    echo ERROR: Docker Desktop is not running!
    echo.
    echo Please start Docker Desktop and try again.
    echo.
    echo How to start Docker Desktop:
    echo 1. Open Docker Desktop from Start Menu
    echo 2. Wait for it to fully start (whale icon in system tray)
    echo 3. Run this script again
    echo.
    pause
    exit /b 1
)

echo Docker is running! Building images...
echo.
echo This will take 5-10 minutes on first run...
echo.

REM Build and start containers
docker-compose -f docker-compose.simple.yml up -d --build

if errorlevel 1 (
    echo.
    echo ERROR: Docker build failed!
    echo.
    echo Check the error messages above.
    echo Common issues:
    echo - Port 5432 or 3000 already in use
    echo - Not enough disk space
    echo.
    pause
    exit /b 1
)

echo.
echo Waiting for database to be ready...
timeout /t 10 /nobreak >nul

echo.
echo Running database migrations...
docker-compose -f docker-compose.simple.yml exec -T backend php artisan migrate --force

echo.
echo ========================================
echo SETUP COMPLETE!
echo ========================================
echo.
echo Services running:
echo - Frontend: http://localhost:3000
echo - Backend API: http://localhost:8000/api
echo - Database: localhost:5432
echo.
echo To stop: docker-compose -f docker-compose.simple.yml down
echo To view logs: docker-compose -f docker-compose.simple.yml logs -f
echo.
pause
