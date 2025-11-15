@echo off
echo =====================================
echo  Stopping Accounting SaaS
echo =====================================
echo.

echo Stopping AI Worker containers...
call docker-compose -f docker-compose.ai-worker.yml down
echo AI Worker stopped
echo.

echo Stopping Node.js processes (Frontend)...
taskkill /F /IM node.exe /T 2>nul
if errorlevel 1 (
    echo No Node.js processes found
) else (
    echo Frontend stopped
)
echo.

echo Stopping PHP processes (Backend & Queue)...
taskkill /F /IM php.exe /T 2>nul
if errorlevel 1 (
    echo No PHP processes found
) else (
    echo Backend and Queue worker stopped
)
echo.

echo =====================================
echo  All Services Stopped!
echo =====================================
echo.
pause
