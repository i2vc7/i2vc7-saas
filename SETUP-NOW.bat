@echo off
echo ========================================
echo ACCOUNTING SAAS - LOCAL SETUP
echo ========================================
echo.
echo This will set up the project for local development
echo WITHOUT Docker (much simpler!)
echo.
pause

echo.
echo [1/3] Setting up Backend...
echo ========================================
cd backend

if not exist .env (
    echo Creating .env file...
    copy .env.example .env
)

echo Installing PHP dependencies (this may take 5-10 minutes)...
call composer install --no-interaction --prefer-dist

echo Generating application key...
call php artisan key:generate --force

echo Creating SQLite database...
if not exist database\database.sqlite (
    type nul > database\database.sqlite
)

echo Running migrations...
call php artisan migrate --force

echo Backend setup complete!
echo.

cd ..

echo.
echo [2/3] Setting up Frontend...
echo ========================================
cd frontend

if not exist .env.local (
    echo Creating .env.local file...
    (
        echo NEXT_PUBLIC_API_URL=http://localhost:8000/api
        echo NEXT_PUBLIC_APP_NAME=Accounting SaaS
        echo NEXT_PUBLIC_APP_URL=http://localhost:3000
    ) > .env.local
)

echo Installing Node dependencies (this may take a few minutes)...
call npm install

echo Frontend setup complete!
echo.

cd ..

echo.
echo ========================================
echo SETUP COMPLETE!
echo ========================================
echo.
echo To start the application, you need 3 terminal windows:
echo.
echo 1. Double-click: start-backend.bat
echo 2. Double-click: start-frontend.bat
echo 3. Double-click: start-queue.bat
echo.
echo Then visit: http://localhost:3000
echo.
echo Press any key to exit...
pause
