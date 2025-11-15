# Troubleshooting Guide

Common issues and their solutions when setting up the project locally.

## 🔴 Backend Issues

### Issue: "composer install" is taking forever

**Symptom:** Composer stuck on "Generating optimized autoload files"

**Solution:**
```bash
# Cancel with Ctrl+C and try:
composer install --no-scripts
composer dump-autoload
```

**Why:** Windows filesystem is slower for autoload generation.

---

### Issue: "Class 'XXX' not found"

**Symptom:** Errors like `Class 'App\Models\User' not found`

**Solution:**
```bash
cd backend
composer dump-autoload
php artisan config:clear
php artisan cache:clear
```

---

### Issue: "SQLSTATE[HY000]: General error: 1 no such table"

**Symptom:** Database table not found errors

**Solution:**
```bash
# Make sure database exists
cd backend
type nul > database\database.sqlite

# Run migrations
php artisan migrate:fresh
```

---

### Issue: "No application encryption key has been specified"

**Symptom:** Laravel error about APP_KEY

**Solution:**
```bash
cd backend
php artisan key:generate
```

---

### Issue: "Storage directory not writable"

**Symptom:** Permission errors in storage folder

**Solution:** On Windows, this is usually not an issue. But if you see it:
```bash
cd backend
# Create missing directories
mkdir storage\framework\cache\data
mkdir storage\framework\sessions
mkdir storage\framework\views
mkdir storage\logs
```

---

### Issue: Port 8000 already in use

**Symptom:** "Address already in use" when starting Laravel

**Solution:**
```bash
# Use a different port
php artisan serve --port=8001

# Update frontend .env.local:
# NEXT_PUBLIC_API_URL=http://localhost:8001/api
```

---

## 🟡 Frontend Issues

### Issue: npm install fails with peer dependency errors

**Symptom:** Errors about conflicting dependencies

**Solution:**
```bash
cd frontend
npm install --legacy-peer-deps
```

---

### Issue: "Module not found" errors

**Symptom:** Import errors for components or libraries

**Solution:**
```bash
cd frontend
# Delete node_modules and reinstall
rmdir /s /q node_modules
rmdir /s /q .next
npm install
```

---

### Issue: Port 3000 already in use

**Symptom:** "Port 3000 is already in use"

**Solution:**
```bash
# Edit package.json, change dev script to:
"dev": "next dev -p 3001"
```

---

### Issue: "Failed to fetch" or CORS errors

**Symptom:** API calls fail in browser console

**Solution 1:** Make sure backend is running
```bash
# Test: Visit http://localhost:8000/api/webhooks/health
# Should return JSON
```

**Solution 2:** Check CORS configuration
```php
// backend/config/cors.php should have:
'allowed_origins' => explode(',', env('FRONTEND_URL', 'http://localhost:3000')),
'supports_credentials' => true,
```

---

### Issue: "Unexpected token '<'" in browser

**Symptom:** Frontend shows HTML instead of JSON responses

**Solution:** Backend is returning error pages instead of API responses
```bash
# Check backend logs
type backend\storage\logs\laravel.log

# Common cause: Route not found
# Make sure backend/routes/api.php exists
```

---

## 🟢 Database Issues

### Issue: Cannot connect to PostgreSQL

**Symptom:** Connection refused to database

**Solution:** Use SQLite instead for local development
```env
# backend/.env
DB_CONNECTION=sqlite
```

Then create database:
```bash
cd backend
type nul > database\database.sqlite
php artisan migrate:fresh
```

---

### Issue: Migrations fail

**Symptom:** Error running migrations

**Solution:**
```bash
cd backend

# Reset database
php artisan migrate:fresh

# If that fails, check specific error in:
type storage\logs\laravel.log
```

---

## 🔵 Python AI Worker Issues

### Issue: "No module named 'XXX'"

**Symptom:** Import errors when running Python worker

**Solution:**
```bash
cd ai-worker

# Make sure virtual environment is activated
venv\Scripts\activate

# Reinstall dependencies
pip install -r requirements.txt
```

---

### Issue: Tesseract not found

**Symptom:** "TesseractNotFoundError"

**Solution:**
```bash
# Install Tesseract from:
# https://github.com/UB-Mannheim/tesseract/wiki

# Update ai-worker/.env:
TESSERACT_PATH=C:\\Program Files\\Tesseract-OCR\\tesseract.exe
```

---

### Issue: OpenAI API errors

**Symptom:** "Invalid API key" or rate limit errors

**Solution:**
```bash
# Check your API key in ai-worker/.env
OPENAI_API_KEY=sk-your-actual-key-here

# Test your key:
curl https://api.openai.com/v1/models -H "Authorization: Bearer YOUR_KEY"
```

---

## 🟣 General Issues

### Issue: "Command not found" for composer/php/npm

**Symptom:** Windows doesn't recognize commands

**Solution:** Add to PATH environment variable
1. Search "Environment Variables" in Windows
2. Edit PATH
3. Add paths:
   - `C:\php` (or wherever PHP is installed)
   - `C:\Program Files\nodejs`
   - `C:\Users\YOUR_USERNAME\AppData\Roaming\Composer\vendor\bin`

---

### Issue: Nothing works, starting fresh

**Solution:** Complete reset
```bash
# Backend
cd backend
rmdir /s /q vendor
rmdir /s /q storage\framework\cache
del .env
del database\database.sqlite
composer install
copy .env.example .env
php artisan key:generate
type nul > database\database.sqlite
php artisan migrate
php artisan serve

# Frontend (in new terminal)
cd frontend
rmdir /s /q node_modules
rmdir /s /q .next
del .env.local
npm install
echo NEXT_PUBLIC_API_URL=http://localhost:8000/api > .env.local
npm run dev
```

---

## 🆘 Still Not Working?

### Check These in Order:

1. **Backend Running?**
   - Visit: http://localhost:8000/api/webhooks/health
   - Should return: `{"status":"healthy"}`

2. **Frontend Running?**
   - Visit: http://localhost:3000
   - Should show the homepage (even if there's an API error)

3. **Queue Worker Running?**
   - You should see it waiting in a terminal window
   - Without it, documents won't process

4. **Check Logs:**
   ```bash
   # Laravel errors
   type backend\storage\logs\laravel.log

   # Frontend errors - check browser console (F12)
   ```

5. **All Correct Ports?**
   - Backend: 8000
   - Frontend: 3000
   - No conflicts with other apps

---

## 📋 Quick Checklist

Before asking for help, verify:

- [ ] PHP 8.2+ installed (`php -v`)
- [ ] Composer installed (`composer -V`)
- [ ] Node.js 20+ installed (`node -v`)
- [ ] Backend .env file exists
- [ ] Frontend .env.local file exists
- [ ] Database file created (SQLite) or PostgreSQL running
- [ ] Migrations completed (`php artisan migrate`)
- [ ] All 3 processes running:
  - [ ] Backend server (8000)
  - [ ] Frontend dev server (3000)
  - [ ] Queue worker
- [ ] Checked logs for actual error messages

---

## 💡 Tips

1. **Always run backend and frontend in separate terminal windows**
2. **Keep the queue worker running while testing**
3. **Check browser console (F12) for frontend errors**
4. **Check `backend/storage/logs/laravel.log` for backend errors**
5. **When in doubt, clear caches:**
   ```bash
   cd backend
   php artisan config:clear
   php artisan cache:clear
   php artisan route:clear
   php artisan view:clear
   ```
