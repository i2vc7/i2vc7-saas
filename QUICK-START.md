# Quick Start Guide - Accounting SaaS

## Prerequisites

Before you begin, make sure you have the following installed:

- **PHP 8.2+** (with extensions: zip, pdo_sqlite, mbstring, fileinfo)
- **Composer** (PHP package manager)
- **Node.js 18+** and **npm**
- **Docker Desktop** (for AI Worker with Ollama)
- **Python 3.11+** (for AI Worker local development)

## Quick Setup (Windows)

### Option 1: Automated Setup (Recommended)

1. **Run the setup script:**
   ```batch
   setup-all.bat
   ```
   This will:
   - Install all backend and frontend dependencies
   - Run database migrations
   - Pull the Ollama AI model (llama3.2 - FREE!)

2. **Start all services:**
   ```batch
   start-all.bat
   ```
   This will start:
   - Laravel backend (http://localhost:8000)
   - Next.js frontend (http://localhost:3000)
   - AI Worker with Ollama (http://localhost:11434)
   - Queue worker for processing

3. **Access the application:**
   - Open your browser to: **http://localhost:3000**

4. **Stop all services:**
   ```batch
   stop-all.bat
   ```

### Option 2: Manual Setup

1. **Install Backend Dependencies:**
   ```batch
   cd backend
   composer install
   php artisan migrate
   ```

2. **Install Frontend Dependencies:**
   ```batch
   cd frontend
   npm install
   ```

3. **Start AI Worker with Ollama:**
   ```batch
   docker-compose -f docker-compose.ai-worker.yml up -d

   # Pull the free AI model (llama3.2)
   docker exec ollama ollama pull llama3.2
   ```

4. **Start Backend:**
   ```batch
   cd backend
   php artisan serve --port=8000

   # In another terminal, start queue worker
   php artisan queue:work
   ```

5. **Start Frontend:**
   ```batch
   cd frontend
   npm run dev
   ```

## Using the Application

### 1. Register an Account
- Go to http://localhost:3000/register
- Create your company account (first user becomes admin)

### 2. Upload Documents
- Navigate to Documents section
- Upload accounting documents (invoices, receipts, etc.)
- Supported formats: PDF, PNG, JPG, DOCX

### 3. AI Processing
The system will automatically:
- Extract text from documents (OCR)
- Classify document type (invoice, receipt, etc.)
- Extract structured data (amounts, dates, vendors)
- Flag low-confidence items for review

### 4. Review Classifications
- Check pending reviews for low-confidence classifications
- Verify and correct extracted data
- Approve classifications

## Architecture

### Tech Stack
- **Backend:** Laravel 11 (PHP 8.2+)
- **Frontend:** Next.js 15.1 + React 19 + TypeScript
- **Database:** SQLite (local) / PostgreSQL (production)
- **Queue:** Database queue (local) / Redis (production)
- **AI Model:** Ollama (llama3.2) - **100% FREE, runs locally!**
- **Document Processing:** Python with LangChain

### How It Works

1. **Document Upload**
   - User uploads document via frontend
   - Laravel stores file and creates task
   - Task queued for processing

2. **AI Processing (Ollama)**
   - Python AI worker picks up task from queue
   - Extracts text using OCR (Tesseract + PyPDF2)
   - Classifies document using Ollama (llama3.2)
   - Extracts structured data
   - Sends results back to Laravel via webhook

3. **Review & Validation**
   - Low confidence items flagged for review
   - Users can verify and correct data
   - Audit trail maintained

## Configuration

### Switching from Ollama to OpenAI

If you want to use OpenAI instead of the free Ollama model:

1. Edit `ai-worker/.env`:
   ```env
   USE_OLLAMA=false
   OPENAI_API_KEY=sk-your-key-here
   OPENAI_MODEL=gpt-4
   ```

2. Restart AI worker

### Supported Ollama Models

You can use any Ollama model. To change:

1. Edit `ai-worker/.env`:
   ```env
   OLLAMA_MODEL=mistral
   # or llama3.2, phi3, codellama, etc.
   ```

2. Pull the model:
   ```batch
   docker exec ollama ollama pull mistral
   ```

3. Restart AI worker

### Available Models (All FREE!)
- **llama3.2** (recommended) - Best balance
- **mistral** - Fast and accurate
- **phi3** - Lightweight
- **llama2** - Older but reliable
- **codellama** - For code-heavy documents

## Troubleshooting

### Docker not starting
- Make sure Docker Desktop is running
- Check port 11434 is not in use

### Backend errors
- Check `backend/storage/logs/laravel.log`
- Make sure database file exists: `backend/database/database.sqlite`

### Frontend errors
- Clear npm cache: `npm cache clean --force`
- Delete `node_modules` and run `npm install` again

### AI Worker not processing
- Check Docker logs: `docker-compose -f docker-compose.ai-worker.yml logs ai-worker`
- Make sure Ollama is running: `docker exec ollama ollama list`
- Check queue worker is running

### Queue not processing
- Make sure queue worker is running: `php artisan queue:work`
- Check queue table in database

## Development

### Project Structure
```
├── backend/              # Laravel 11 API
│   ├── app/
│   │   ├── Models/       # Database models
│   │   ├── Http/Controllers/Api/  # API controllers
│   │   └── Http/Requests/         # Form validation
│   ├── database/migrations/       # Database schema
│   └── routes/api.php            # API routes
│
├── frontend/             # Next.js 15 + React 19
│   ├── src/
│   │   ├── app/          # Next.js pages
│   │   ├── lib/          # API client
│   │   ├── store/        # Zustand state
│   │   └── types/        # TypeScript types
│   └── public/           # Static assets
│
└── ai-worker/            # Python AI processing
    ├── nodes/            # LangGraph nodes
    ├── config.py         # Configuration
    ├── workflow.py       # LangGraph workflow
    └── worker.py         # Queue consumer
```

### API Documentation

Key endpoints:

- **Auth:** `/api/auth/*` (register, login, logout)
- **Documents:** `/api/documents` (CRUD, upload, download)
- **Tasks:** `/api/tasks` (list, retry, cancel)
- **Classifications:** `/api/classifications` (review, verify)
- **Webhooks:** `/api/webhooks/classification` (AI worker callback)

See `backend/routes/api.php` for complete API documentation.

## Production Deployment

For production deployment with Docker:

```batch
docker-compose up -d
```

This uses the full docker-compose.yml with:
- PostgreSQL database
- Redis cache and queue
- Nginx reverse proxy
- SSL support

## Support

For issues or questions:
1. Check logs (backend, frontend, AI worker)
2. Review troubleshooting section
3. Check GitHub issues

## License

Open source - build amazing things!
