@echo off
echo =====================================
echo  Accounting SaaS - Complete Setup
echo =====================================
echo.

echo [1/5] Installing Backend Dependencies...
cd backend
call composer install
if errorlevel 1 (
    echo ERROR: Backend dependencies installation failed
    pause
    exit /b 1
)
cd ..
echo.

echo [2/5] Installing Frontend Dependencies...
cd frontend
call npm install
if errorlevel 1 (
    echo ERROR: Frontend dependencies installation failed
    pause
    exit /b 1
)
cd ..
echo.

echo [3/5] Running Database Migrations...
cd backend
call php artisan migrate --force
if errorlevel 1 (
    echo ERROR: Database migration failed
    pause
    exit /b 1
)
cd ..
echo.

echo [4/5] Installing AI Worker Dependencies...
cd ai-worker
call pip install -r requirements.txt
if errorlevel 1 (
    echo ERROR: AI Worker dependencies installation failed
    pause
    exit /b 1
)
cd ..
echo.

echo [5/5] Starting Ollama and pulling model...
echo NOTE: Make sure Docker is running!
call docker-compose -f docker-compose.ai-worker.yml up -d ollama
echo Waiting for Ollama to start...
timeout /t 10
call docker exec ollama ollama pull llama3.2
if errorlevel 1 (
    echo WARNING: Could not pull Ollama model. You can pull it manually later.
)
echo.

echo =====================================
echo  Setup Complete!
echo =====================================
echo.
echo Next steps:
echo 1. Run "start-all.bat" to start all services
echo 2. Access the app at http://localhost:3000
echo 3. API available at http://localhost:8000/api
echo.
pause
