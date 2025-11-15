@echo off
echo ========================================
echo STARTING DOCKER CONTAINERS
echo ========================================
echo.

REM Check if Docker is running
docker info >nul 2>&1
if errorlevel 1 (
    echo ERROR: Docker Desktop is not running!
    echo Please start Docker Desktop first.
    pause
    exit /b 1
)

echo Starting containers...
docker-compose -f docker-compose.simple.yml up -d

echo.
echo Services started!
echo - Frontend: http://localhost:3000
echo - Backend: http://localhost:8000/api
echo.
pause
