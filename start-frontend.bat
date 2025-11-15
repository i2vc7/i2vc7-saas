@echo off
echo ========================================
echo Starting Next.js Frontend
echo ========================================

cd frontend

echo.
echo Checking if node_modules exists...
if not exist node_modules (
    echo ERROR: Dependencies not installed!
    echo.
    echo Please run SETUP-NOW.bat first!
    echo.
    pause
    exit /b 1
)

echo.
echo Checking if .env.local exists...
if not exist .env.local (
    echo Creating .env.local file...
    (
        echo NEXT_PUBLIC_API_URL=http://localhost:8000/api
        echo NEXT_PUBLIC_APP_NAME=Accounting SaaS
        echo NEXT_PUBLIC_APP_URL=http://localhost:3000
    ) > .env.local
)

echo.
echo ========================================
echo Starting Next.js development server...
echo.
echo Frontend: http://localhost:3000
echo.
echo Make sure backend is running on port 8000!
echo.
echo Press Ctrl+C to stop
echo ========================================
echo.

call npm run dev

pause
