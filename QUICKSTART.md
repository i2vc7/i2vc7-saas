# Quick Start Guide

Get the project running in **5 minutes** on Windows (without Docker).

## Prerequisites

You need:
- ✅ PHP 8.2+ ([Download](https://windows.php.net/download/))
- ✅ Composer ([Download](https://getcomposer.org/download/))
- ✅ Node.js 20+ ([Download](https://nodejs.org/))

## Step 1: Start Backend (2 minutes)

**Option A: Automated (Recommended)**
```bash
# Just double-click this file:
start-backend.bat
```

**Option B: Manual**
```bash
cd backend
composer install
copy .env.example .env
type nul > database\database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve
```

✅ Backend running at: http://localhost:8000

## Step 2: Start Frontend (2 minutes)

Open a **new terminal** window:

**Option A: Automated (Recommended)**
```bash
# Just double-click this file:
start-frontend.bat
```

**Option B: Manual**
```bash
cd frontend
npm install
echo NEXT_PUBLIC_API_URL=http://localhost:8000/api > .env.local
npm run dev
```

✅ Frontend running at: http://localhost:3000

## Step 3: Start Queue Worker (1 minute)

Open **another new terminal** window:

**Option A: Automated**
```bash
# Just double-click this file:
start-queue.bat
```

**Option B: Manual**
```bash
cd backend
php artisan queue:work
```

## Done! 🎉

Visit http://localhost:3000 and create an account!

---

## What's Working

✅ User registration & login
✅ Document upload
✅ Database storage
✅ Queue system
✅ Basic UI

## What's NOT Working Yet

❌ AI document processing (needs OpenAI API key + Python setup)
❌ Real-time notifications (needs WebSocket setup)

---

## Next Steps

### Want AI Processing?

See `ai-worker/README.md` for setting up the Python AI worker.

You'll need:
1. OpenAI API key
2. Python 3.11
3. Tesseract OCR

### Want to Use PostgreSQL Instead of SQLite?

Edit `backend/.env`:
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=accounting_saas
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Then run: `php artisan migrate:fresh`

---

## Troubleshooting

### Backend won't start?
- Make sure port 8000 is not in use
- Check `backend/storage/logs/laravel.log` for errors
- Run `composer dump-autoload` and try again

### Frontend won't start?
- Delete `frontend/node_modules` and `frontend/.next`
- Run `npm install` again
- Make sure port 3000 is not in use

### "Composer install" is stuck?
- This is normal on first run (5-10 minutes)
- Let it finish

### Can't create account?
- Make sure all 3 processes are running:
  1. Backend (port 8000)
  2. Frontend (port 3000)
  3. Queue worker (terminal window)

---

## Full Documentation

- **Local Setup Guide:** `SETUP-LOCAL.md`
- **Architecture:** `ARCHITECTURE.md`
- **Backend API:** `backend/routes/api.php`
- **Frontend:** `frontend/README.md`
- **AI Worker:** `ai-worker/README.md`
