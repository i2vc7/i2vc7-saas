# 🚀 START HERE - Easiest Way to Get Running

## What You Need Installed

1. **PHP 8.2+** → [Download Here](https://windows.php.net/download/) (Choose "Thread Safe" ZIP)
2. **Composer** → [Download Here](https://getcomposer.org/download/)
3. **Node.js 20+** → [Download Here](https://nodejs.org/) (Choose LTS version)

**How to check if installed:**
```bash
php -v
composer -V
node -v
```

---

## 🎯 Super Quick Start (3 Steps)

### Step 1: Start Backend

**Double-click this file:** `start-backend.bat`

Or manually:
```bash
cd backend
composer install
copy .env.example .env
type nul > database\database.sqlite
php artisan key:generate
php artisan migrate
php artisan serve
```

✅ **Success:** You should see "Laravel development server started"
🌐 **URL:** http://localhost:8000

---

### Step 2: Start Frontend

**Open NEW terminal window**

**Double-click this file:** `start-frontend.bat`

Or manually:
```bash
cd frontend
npm install
echo NEXT_PUBLIC_API_URL=http://localhost:8000/api > .env.local
npm run dev
```

✅ **Success:** You should see "Ready in X.Xs"
🌐 **URL:** http://localhost:3000

---

### Step 3: Start Queue Worker

**Open ANOTHER NEW terminal window**

**Double-click this file:** `start-queue.bat`

Or manually:
```bash
cd backend
php artisan queue:work
```

✅ **Success:** You should see "Processing: ..." messages when documents are uploaded

---

## ✅ Test It Works

1. Open your browser: **http://localhost:3000**
2. You should see the homepage
3. Try creating an account

---

## 📊 What Should Be Running

You need **3 terminal windows** running:

```
Terminal 1: Backend Server  (port 8000)
┌─────────────────────────────────────┐
│ Laravel development server started  │
│ http://127.0.0.1:8000              │
└─────────────────────────────────────┘

Terminal 2: Frontend Dev Server (port 3000)
┌─────────────────────────────────────┐
│ Ready in 3.2s                       │
│ Local: http://localhost:3000        │
└─────────────────────────────────────┘

Terminal 3: Queue Worker
┌─────────────────────────────────────┐
│ [date] Processing: ...              │
│ [date] Processed: ...               │
└─────────────────────────────────────┘
```

---

## ⚠️ Common Problems

### Backend won't start?

**Check:** Is port 8000 already in use?
```bash
# Use different port:
php artisan serve --port=8001

# Update frontend .env.local:
NEXT_PUBLIC_API_URL=http://localhost:8001/api
```

### Frontend shows errors?

**Check:** Is backend running on port 8000?
```bash
# Test by visiting:
http://localhost:8000/api/webhooks/health

# Should return JSON like:
{"status":"healthy","timestamp":"..."}
```

### Composer install stuck?

**Wait:** First time takes 5-10 minutes on Windows. Let it finish.

### More Issues?

See `TROUBLESHOOTING.md` for detailed solutions.

---

## 🎉 What's Working Now

After these 3 steps, you have:

✅ User authentication (register/login)
✅ Document upload
✅ Database storage
✅ Queue system
✅ API backend

---

## ❌ What's NOT Working Yet

The AI document processing won't work until you:
1. Set up the Python AI worker
2. Add OpenAI API key
3. Install Tesseract OCR

**Don't need AI processing right now?** You can skip it and test the rest of the system!

---

## 📚 Next Steps

- **For full AI setup:** See `ai-worker/README.md`
- **For detailed setup:** See `SETUP-LOCAL.md`
- **For troubleshooting:** See `TROUBLESHOOTING.md`
- **For architecture:** See `ARCHITECTURE.md`

---

## 🆘 Need Help?

1. Check if all 3 processes are running
2. Check browser console for errors (F12)
3. Check `backend/storage/logs/laravel.log`
4. See `TROUBLESHOOTING.md`

---

## 🎨 Screenshots

### Backend Running:
```
$ php artisan serve
Starting Laravel development server: http://127.0.0.1:8000
[Wed Jan 10 10:00:00 2024] PHP 8.2.0 Development Server (http://127.0.0.1:8000) started
```

### Frontend Running:
```
$ npm run dev
  ▲ Next.js 15.1.0
  - Local:        http://localhost:3000
  - Network:      http://192.168.1.100:3000

 ✓ Ready in 3.2s
```

### Queue Worker Running:
```
$ php artisan queue:work
[2024-01-10 10:00:00][1] Processing: App\Jobs\ProcessDocumentJob
[2024-01-10 10:00:05][1] Processed:  App\Jobs\ProcessDocumentJob
```

---

**That's it! You're ready to develop! 🚀**
