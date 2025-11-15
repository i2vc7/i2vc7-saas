@echo off
echo =====================================
echo  Starting Accounting SaaS
echo =====================================
echo.

echo Starting AI Worker with Ollama (Docker)...
call docker-compose -f docker-compose.ai-worker.yml up -d
if errorlevel 1 (
    echo ERROR: Failed to start AI Worker
    echo Make sure Docker is running!
    pause
    exit /b 1
)
echo AI Worker started successfully!
echo.

echo Starting Laravel Backend...
start "Laravel Backend" cmd /k "cd backend && php artisan serve --port=8000"
echo Backend starting on http://localhost:8000
echo.

echo Starting Queue Worker...
timeout /t 2
start "Queue Worker" cmd /k "cd backend && php artisan queue:work --tries=3"
echo Queue worker started
echo.

echo Starting Next.js Frontend...
timeout /t 2
start "Next.js Frontend" cmd /k "cd frontend && npm run dev"
echo Frontend starting on http://localhost:3000
echo.

echo =====================================
echo  All Services Started!
echo =====================================
echo.
echo Services:
echo  - Frontend: http://localhost:3000
echo  - Backend API: http://localhost:8000/api
echo  - Ollama: http://localhost:11434
echo.
echo To stop all services, run "stop-all.bat"
echo.
pause
