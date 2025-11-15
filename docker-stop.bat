@echo off
echo Stopping Docker containers...
docker-compose -f docker-compose.simple.yml down
echo.
echo Containers stopped!
pause
