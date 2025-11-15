# Intelligent Accounting Document Processing SaaS

## 🚀 Description
This is a **production-ready SaaS platform** for automated accounting document processing using AI. It combines **Laravel 11 (API backend)**, **Next.js 15.1 (React frontend)**, and **Python 3.11 with LangGraph (AI worker)** to create an intelligent system that processes, classifies, and extracts data from financial documents.

## 🏗️ Stack & Features

### Backend (Laravel 11)
- **Framework:** Laravel 11 with PHP 8.2
- **Authentication:** Laravel Sanctum (API token-based auth)
- **Database:** PostgreSQL 15 with Eloquent ORM
- **Queue System:** Redis-based job queuing
- **API:** RESTful API with form request validation
- **Events & Listeners:** Event-driven architecture
- **SoftDeletes:** Data retention pattern

### Frontend (Next.js 15.1)
- **Framework:** Next.js 15.1 with App Router
- **UI:** TailwindCSS + Radix UI components
- **State Management:** Zustand
- **Data Fetching:** React Query (TanStack Query)
- **HTTP Client:** Axios
- **TypeScript:** Full type safety

### AI Worker (Python 3.11)
- **Framework:** LangGraph for agentic workflows
- **LLM:** OpenAI GPT-4 for classification and extraction
- **OCR:** Tesseract for text extraction
- **Vector DB:** Pinecone or pgvector for embeddings
- **Queue:** Redis consumer for async processing
- **API:** FastAPI for HTTP endpoints

### Infrastructure
- **Containerization:** Docker + docker-compose
- **Web Server:** Nginx reverse proxy
- **Database:** PostgreSQL 15
- **Cache/Queue:** Redis 7
- **Deployment:** Hetzner cloud ready

---

## 🎯 Key Features

### Document Processing
- **Upload** PDF, images (PNG, JPG), and Office documents
- **OCR** text extraction from scanned documents
- **Classification** using GPT-4 into 8 document types
- **Data Extraction** structured fields from invoices, receipts, etc.
- **Human-in-the-Loop** review for low-confidence results
- **Duplicate Detection** via SHA-256 hashing

### Multi-Tenancy
- Company-based data isolation
- Role-based access control (Admin, Reviewer, User)
- Per-company settings and configuration

### Real-Time Updates
- WebSocket/Pusher integration for live notifications
- Task progress tracking
- Queue monitoring

### Audit Trail
- Complete audit logs for all actions
- Track data corrections and reviews
- IP address and user agent logging

---

## 🛠️ Installation & Setup

### Option 1: Docker (Recommended)

1. **Clone the repository**
```bash
git clone https://github.com/your-repo/accounting-saas.git
cd accounting-saas
```

2. **Configure environment**
```bash
cp .env.production.example .env
# Edit .env with your configuration
```

3. **Start services**
```bash
docker-compose up -d
```

4. **Run migrations**
```bash
docker-compose exec backend php artisan migrate
```

5. **Access the application**
- Frontend: http://localhost:3000
- Backend API: http://localhost/api

### Option 2: Local Development

#### Backend (Laravel)
```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

#### Frontend (Next.js)
```bash
cd frontend
npm install
cp src/.env.example .env.local
npm run dev
```

#### AI Worker (Python)
```bash
cd ai-worker
pip install -r requirements.txt
cp .env.example .env
python worker.py  # or python api.py for HTTP mode
```

---

## 🏗️ Project Structure

```
.
├── backend/                 # Laravel 11 API Backend
│   ├── app/
│   │   ├── Models/         # Eloquent models
│   │   ├── Http/Controllers/Api/  # API controllers
│   │   ├── Jobs/           # Queue jobs
│   │   ├── Events/         # Event classes
│   │   └── Listeners/      # Event listeners
│   ├── database/migrations/  # Database schema
│   ├── routes/api.php      # API routes
│   └── config/
│
├── frontend/               # Next.js 15.1 Frontend
│   ├── src/
│   │   ├── app/           # Next.js pages
│   │   ├── components/    # React components
│   │   ├── lib/          # API client & utilities
│   │   ├── store/        # Zustand stores
│   │   └── types/        # TypeScript definitions
│   └── package.json
│
├── ai-worker/             # Python AI Worker
│   ├── nodes/            # LangGraph workflow nodes
│   │   ├── ocr_node.py
│   │   ├── embedding_node.py
│   │   ├── classification_node.py
│   │   └── extraction_node.py
│   ├── workflow.py       # Main LangGraph workflow
│   ├── worker.py         # Redis queue consumer
│   ├── api.py           # FastAPI server
│   └── webhook.py       # Laravel webhook sender
│
├── nginx/                # Nginx configuration
│   └── conf.d/
├── docker-compose.yml    # Docker orchestration
└── ARCHITECTURE.md      # Detailed architecture docs
```

---

## 📊 Workflow

1. **Upload**: User uploads document via frontend
2. **Store**: Laravel saves file and creates task
3. **Queue**: Task dispatched to Redis queue
4. **Process**: Python AI worker consumes task:
   - OCR: Extract text from document
   - Embed: Create vector embeddings
   - Classify: Determine document type
   - Extract: Pull structured data fields
5. **Webhook**: AI worker sends results to Laravel
6. **Review**: Low-confidence results flagged for human review
7. **Notify**: User receives real-time notification

---

## 🔧 Configuration

### Environment Variables

See `.env.production.example` for all configuration options.

Key variables:
- `OPENAI_API_KEY`: Your OpenAI API key
- `DB_*`: PostgreSQL connection details
- `REDIS_*`: Redis connection details
- `FRONTEND_URL`: Next.js frontend URL
- `AI_WORKER_WEBHOOK_SECRET`: Shared secret for webhooks

### Deployment

See `ARCHITECTURE.md` for detailed deployment instructions including:
- SSL certificate setup
- Database backups
- Scaling considerations
- Monitoring setup

---

## 📝 License

Proprietary - All rights reserved

---

## 🤝 Contributing

This is a private project. For authorized contributors, please follow the development guidelines in `ARCHITECTURE.md`.

