# Docker Setup Guide

## Prerequisites

1. **Install Docker Desktop**
   - Download: https://www.docker.com/products/docker-desktop/
   - Install and restart your computer
   - **Make sure Docker Desktop is running** (whale icon in system tray)

## Step-by-Step Setup

### 1. Start Docker Desktop

**IMPORTANT:** Before running any commands, make sure Docker Desktop is running!

- Look for the whale icon in your system tray (bottom right)
- If you don't see it, open Docker Desktop from Start Menu
- Wait until it shows "Docker Desktop is running"

### 2. Run Setup Script

**Double-click:** `docker-setup.bat`

This will:
- Check if Docker is running
- Build all images (takes 5-10 minutes first time)
- Start all containers
- Run database migrations

### 3. Access the Application

- **Frontend:** http://localhost:3000
- **Backend API:** http://localhost:8000/api
- **Health Check:** http://localhost:8000/api/webhooks/health

## Daily Usage

### Start Containers
**Double-click:** `docker-start.bat`

### Stop Containers
**Double-click:** `docker-stop.bat`

### View Logs
```bash
docker-compose -f docker-compose.simple.yml logs -f
```

### Restart Everything
```bash
docker-compose -f docker-compose.simple.yml restart
```

## Common Issues

### Issue: "Docker Desktop is not running"

**Solution:**
1. Open Docker Desktop from Start Menu
2. Wait for it to fully start (2-3 minutes)
3. Look for whale icon in system tray
4. Try again

### Issue: "Port is already allocated"

**Error:** Port 3000 or 5432 already in use

**Solution:**
```bash
# Stop other apps using these ports, or edit docker-compose.simple.yml:
# Change "3000:3000" to "3001:3000" for frontend
# Change "5432:5432" to "5433:5432" for database
```

### Issue: "Cannot connect to Docker daemon"

**Solution:**
- Make sure Docker Desktop is installed
- Restart Docker Desktop
- Restart your computer
- Check Windows Services: "Docker Desktop Service" should be running

### Issue: Build fails with "no space left on device"

**Solution:**
```bash
# Clean up Docker
docker system prune -a
```

### Issue: Frontend shows "Module not found"

**Solution:**
```bash
# Rebuild frontend container
docker-compose -f docker-compose.simple.yml up -d --build frontend
```

## Useful Commands

### View Running Containers
```bash
docker ps
```

### Access Backend Container
```bash
docker-compose -f docker-compose.simple.yml exec backend bash
```

### Access Frontend Container
```bash
docker-compose -f docker-compose.simple.yml exec frontend sh
```

### Run Laravel Commands
```bash
# Migrations
docker-compose -f docker-compose.simple.yml exec backend php artisan migrate

# Create user
docker-compose -f docker-compose.simple.yml exec backend php artisan tinker

# Clear cache
docker-compose -f docker-compose.simple.yml exec backend php artisan cache:clear
```

### Database Access
```bash
# Connect to PostgreSQL
docker-compose -f docker-compose.simple.yml exec postgres psql -U postgres -d accounting_saas
```

## Reset Everything

If you want to start completely fresh:

```bash
# Stop and remove everything
docker-compose -f docker-compose.simple.yml down -v

# Remove all images
docker rmi $(docker images -q)

# Run setup again
docker-setup.bat
```

## Differences from Local Setup

### Advantages of Docker:
- ✅ Consistent environment (works the same everywhere)
- ✅ PostgreSQL included (no need to install)
- ✅ Easier to share with team
- ✅ One command to start everything

### Disadvantages of Docker:
- ❌ Slower on Windows (especially first build)
- ❌ Uses more disk space
- ❌ Requires Docker Desktop (paid for business use)
- ❌ More complex troubleshooting

## When to Use Docker vs Local

**Use Docker if:**
- You want everything in one place
- You're deploying to production with Docker
- You're working in a team

**Use Local Setup if:**
- Docker is too slow on your machine
- You want faster development iteration
- You prefer simpler troubleshooting

## Next Steps

After setup:
1. Create an account at http://localhost:3000
2. Test document upload
3. See `README.md` for full feature list
