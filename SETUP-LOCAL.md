# Local Development Setup (Without Docker)

This guide will help you set up the project locally on Windows without Docker.

## Prerequisites

### Required Software
1. **PHP 8.2+** - [Download from php.net](https://windows.php.net/download/)
2. **Composer** - [Download from getcomposer.org](https://getcomposer.org/download/)
3. **Node.js 20+** - [Download from nodejs.org](https://nodejs.org/)
4. **PostgreSQL 15** - [Download from postgresql.org](https://www.postgresql.org/download/windows/)
5. **Redis** (optional) - [Download Memurai for Windows](https://www.memurai.com/get-memurai) or use database queue
6. **Python 3.11** - [Download from python.org](https://www.python.org/downloads/)
7. **Tesseract OCR** - [Download from UB Mannheim](https://github.com/UB-Mannheim/tesseract/wiki)

### Optional (for Redis)
- **Memurai** (Redis alternative for Windows) - [Download here](https://www.memurai.com/)

---

## Step 1: Database Setup

### PostgreSQL
1. Install PostgreSQL 15
2. Create a database:
```sql
-- Open pgAdmin or psql
CREATE DATABASE accounting_saas;
```

### Alternative: Use SQLite (Simpler for Development)
Skip PostgreSQL and use SQLite instead (already configured in Laravel).

---

## Step 2: Backend Setup (Laravel)

1. **Navigate to backend folder:**
```bash
cd backend
```

2. **Install PHP dependencies:**
```bash
composer install
```

3. **Configure environment:**
```bash
copy .env.example .env
```

4. **Edit `.env` file:**

**Option A: Using PostgreSQL**
```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=accounting_saas
DB_USERNAME=postgres
DB_PASSWORD=your_password

QUEUE_CONNECTION=database
SESSION_DRIVER=file
CACHE_DRIVER=file
```

**Option B: Using SQLite (Simpler)**
```env
DB_CONNECTION=sqlite
# Comment out or remove these:
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=accounting_saas
# DB_USERNAME=postgres
# DB_PASSWORD=

QUEUE_CONNECTION=database
SESSION_DRIVER=file
CACHE_DRIVER=file
```

5. **Create SQLite database (if using SQLite):**
```bash
type nul > database\database.sqlite
```

6. **Generate application key:**
```bash
php artisan key:generate
```

7. **Run migrations:**
```bash
php artisan migrate
```

8. **Create storage link:**
```bash
php artisan storage:link
```

9. **Start Laravel server:**
```bash
php artisan serve
```

Laravel will run at: http://localhost:8000

10. **In a new terminal, start queue worker:**
```bash
cd backend
php artisan queue:work --tries=3
```

---

## Step 3: Frontend Setup (Next.js)

1. **Open a new terminal and navigate to frontend:**
```bash
cd frontend
```

2. **Install dependencies:**
```bash
npm install
```

3. **Configure environment:**
```bash
copy src\.env.example .env.local
```

4. **Edit `.env.local`:**
```env
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NEXT_PUBLIC_APP_NAME=Accounting SaaS
NEXT_PUBLIC_APP_URL=http://localhost:3000
```

5. **Start development server:**
```bash
npm run dev
```

Frontend will run at: http://localhost:3000

---

## Step 4: AI Worker Setup (Python) - Optional

The AI worker can be set up later. For now, you can test the frontend and backend without it.

### When you're ready:

1. **Navigate to ai-worker:**
```bash
cd ai-worker
```

2. **Create virtual environment:**
```bash
python -m venv venv
venv\Scripts\activate
```

3. **Install dependencies:**
```bash
pip install -r requirements.txt
```

4. **Install Tesseract:**
- Download and install from: https://github.com/UB-Mannheim/tesseract/wiki
- Default path: `C:\Program Files\Tesseract-OCR\tesseract.exe`

5. **Configure environment:**
```bash
copy .env.example .env
```

6. **Edit `.env`:**
```env
OPENAI_API_KEY=your-openai-api-key-here

# Database - use SQLite if you used it for Laravel
POSTGRES_HOST=localhost
POSTGRES_PORT=5432
POSTGRES_DB=accounting_saas
POSTGRES_USER=postgres
POSTGRES_PASSWORD=your_password

# Laravel API
LARAVEL_API_URL=http://localhost:8000/api
WEBHOOK_SECRET=test-secret-123

# Redis (if not using Redis, worker will use HTTP mode)
REDIS_HOST=localhost
REDIS_PORT=6379

# OCR paths
TESSERACT_PATH=C:\\Program Files\\Tesseract-OCR\\tesseract.exe
POPPLER_PATH=
```

7. **Run the AI worker (HTTP mode - easier for testing):**
```bash
python api.py
```

AI worker API will run at: http://localhost:8001

---

## Simplified Setup (Minimal)

If you just want to test quickly:

### 1. Backend Only (SQLite)
```bash
cd backend
composer install
copy .env.example .env
# Edit .env: set DB_CONNECTION=sqlite
type nul > database\database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve
```

### 2. Frontend Only
```bash
cd frontend
npm install
copy src\.env.example .env.local
# Edit .env.local: set NEXT_PUBLIC_API_URL=http://localhost:8000/api
npm run dev
```

Now you can:
- Visit http://localhost:3000 for the frontend
- Backend API is at http://localhost:8000/api

---

## Common Issues

### Issue: "Class not found" errors
**Solution:** Run `composer dump-autoload` in the backend folder

### Issue: "Database file not found" (SQLite)
**Solution:** Make sure the database file exists:
```bash
type nul > backend\database\database.sqlite
```

### Issue: "CORS errors" in browser
**Solution:** Make sure Laravel is running on port 8000 and check `backend/config/cors.php`

### Issue: "Port already in use"
**Solution:**
- For Laravel: Use a different port: `php artisan serve --port=8001`
- For Next.js: Edit `package.json` and use `next dev -p 3001`

### Issue: npm install fails
**Solution:** Try:
```bash
npm install --legacy-peer-deps
```

### Issue: Composer install is slow
**Solution:** This is normal on Windows. Let it complete (may take 5-10 minutes)

---

## What to Test First

1. **Backend API:**
   - Visit: http://localhost:8000/api/webhooks/health
   - Should return: `{"status":"healthy",...}`

2. **Frontend:**
   - Visit: http://localhost:3000
   - You should see the homepage

3. **Create Account:**
   - Go to registration page
   - Create a test company and user account

---

## Next Steps After Setup

1. Test user registration
2. Test login
3. Test document upload (will be pending without AI worker)
4. Set up AI worker for full document processing

---

## Getting Help

If you encounter specific errors:
1. Check the Laravel logs: `backend/storage/logs/laravel.log`
2. Check browser console for frontend errors
3. Make sure all servers are running in separate terminals
