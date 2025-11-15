# Intelligent Accounting SaaS - System Architecture

## 📋 Project Overview

**Name:** SmartAccounting AI
**Purpose:** Automated accounting document processing for SMEs using AI-powered classification and data extraction

## 🏗️ System Architecture

### High-Level Flow
```
User Upload → Laravel API → Redis Queue → Python AI Worker → LangGraph Processing → Results → Dashboard
```

### Component Breakdown

#### 1. **Frontend (Next.js 14)**
- **Framework:** React 18 + Next.js 14 App Router
- **Styling:** TailwindCSS + ShadCN UI Components
- **State Management:** Zustand
- **API Client:** Axios with SWR for caching
- **Auth:** JWT in HTTP-only cookies

**Pages:**
- `/login` - Authentication
- `/register` - User registration
- `/dashboard` - Main dashboard with task overview
- `/upload` - Document upload interface
- `/review` - Human review for low-confidence results
- `/settings` - User/company settings
- `/documents` - Document history

#### 2. **Backend (Laravel 11 API)**

**Core Responsibilities:**
- User authentication (Sanctum)
- File upload management
- Task queue orchestration
- Database operations
- Real-time updates (WebSockets/Pusher)

**Controllers:**
- `AuthController` - Register, login, logout, refresh
- `UploadController` - Handle document uploads, validation
- `TaskController` - Task CRUD, status updates
- `DocumentController` - Document retrieval, metadata
- `ClassificationController` - Classification results, review
- `WebhookController` - Receive AI worker results

**Key Models:**
- User
- Company
- Document
- Task
- Classification
- Vendor
- ExpenseCategory
- AuditLog

#### 3. **AI Worker (Python 3.11 + LangGraph)**

**Framework:** LangGraph for agentic workflows

**Workflow Nodes:**
1. **OCRNode** - Extract text from PDFs/images (Tesseract/AWS Textract)
2. **PreprocessNode** - Clean and normalize extracted text
3. **EmbedNode** - Generate embeddings (OpenAI/Sentence Transformers)
4. **ClassifyNode** - Classify document type
5. **ExtractNode** - Extract structured data (amounts, dates, vendor info)
6. **ValidateNode** - Validate extracted data
7. **SaveNode** - POST results to Laravel API
8. **NotifyNode** - Trigger notifications

**LangGraph State:**
```python
{
    "task_id": str,
    "document_path": str,
    "raw_text": str,
    "embeddings": List[float],
    "classification": dict,
    "extracted_data": dict,
    "confidence_score": float,
    "requires_review": bool,
    "errors": List[str]
}
```

#### 4. **Database Schema (PostgreSQL)**

**Core Tables:**

```sql
users
  - id, name, email, password, company_id, role, created_at, updated_at

companies
  - id, name, tax_id, industry, settings (jsonb), created_at, updated_at

documents
  - id, company_id, user_id, filename, file_path, file_type, file_size
  - status, upload_date, processed_date, created_at, updated_at

tasks
  - id, document_id, type, status (pending/processing/completed/failed)
  - priority, attempts, error_message, started_at, completed_at
  - created_at, updated_at

classifications
  - id, task_id, document_id, document_type
  - confidence_score, requires_review, reviewed_by, reviewed_at
  - metadata (jsonb), created_at, updated_at

extracted_data
  - id, classification_id, field_name, field_value, confidence
  - created_at, updated_at

vendors
  - id, company_id, name, tax_id, email, phone, address
  - created_at, updated_at

expense_categories
  - id, company_id, name, code, parent_id, created_at, updated_at

audit_logs
  - id, user_id, action, model_type, model_id, changes (jsonb)
  - ip_address, user_agent, created_at
```

#### 5. **Infrastructure**

**Docker Services:**
- `nginx` - Reverse proxy with SSL
- `laravel-app` - PHP-FPM backend
- `nextjs-app` - Frontend application
- `postgres` - Database
- `redis` - Queue & cache
- `ai-worker` - Python worker
- `queue-worker` - Laravel queue processor

**Volumes:**
- `postgres_data` - Database persistence
- `uploads` - Document storage
- `logs` - Application logs

## 🔄 Data Flow

### Document Upload Flow
```
1. User uploads document via Next.js
2. Next.js sends file to Laravel API (/api/upload)
3. Laravel validates and stores file
4. Laravel creates Document and Task records
5. Task pushed to Redis queue
6. Laravel returns task_id to frontend
7. Frontend polls for status or receives WebSocket update
```

### AI Processing Flow
```
1. Python worker polls Redis queue
2. Worker retrieves task details from Laravel API
3. LangGraph workflow executes:
   - OCR → Extract text
   - Embed → Generate embeddings
   - Classify → Determine document type
   - Extract → Pull structured data
   - Validate → Check confidence scores
4. Worker POSTs results to Laravel webhook
5. Laravel updates Task and creates Classification
6. If confidence < threshold, flag for review
7. WebSocket notification sent to frontend
8. User sees result in dashboard
```

### Human Review Flow
```
1. Low-confidence classifications appear in /review
2. User reviews and corrects data
3. Frontend sends correction to Laravel
4. Laravel updates classification and extracted_data
5. System learns from correction (future enhancement)
```

## 🔒 Security

- **Authentication:** Laravel Sanctum with SPA token authentication
- **File Upload:** Whitelist extensions, max size, virus scanning
- **API:** Rate limiting, CORS configuration
- **Database:** Encrypted sensitive fields
- **Secrets:** Environment variables, never committed
- **SSL/TLS:** Required for all connections

## 📊 Monitoring & Logging

- **Application Logs:** Laravel Log facade
- **Error Tracking:** Sentry integration
- **Performance:** New Relic/DataDog
- **Queue Monitoring:** Laravel Horizon
- **Database:** Query logging for optimization

## 🚀 Deployment

**Environment Stages:**
- **Development:** Local Docker
- **Staging:** Hetzner Cloud (testing)
- **Production:** Hetzner Cloud (live)

**CI/CD Pipeline:**
1. GitHub push triggers workflow
2. Run tests (PHPUnit, Pest, Pytest)
3. Build Docker images
4. Push to registry
5. Deploy to server
6. Run migrations
7. Health check

## 📈 Scalability Considerations

- **Horizontal Scaling:** Multiple AI worker instances
- **Database:** Read replicas for reporting
- **Caching:** Redis for sessions, API responses
- **Queue:** Separate queues for priority tasks
- **Storage:** S3-compatible for documents (MinIO/Hetzner)
- **CDN:** Static assets via CDN

## 🔧 Configuration

**Environment Variables:**

**.env (Laravel):**
```
APP_NAME="SmartAccounting AI"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.smartaccounting.com

DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=smartaccounting
DB_USERNAME=postgres
DB_PASSWORD=<secure>

REDIS_HOST=redis
REDIS_PASSWORD=<secure>
REDIS_PORT=6379

QUEUE_CONNECTION=redis

AI_WORKER_URL=http://ai-worker:8000
AI_WORKER_SECRET=<secure>

SANCTUM_STATEFUL_DOMAINS=app.smartaccounting.com
SESSION_DOMAIN=.smartaccounting.com
```

**.env.local (Next.js):**
```
NEXT_PUBLIC_API_URL=https://api.smartaccounting.com
NEXT_PUBLIC_WS_URL=wss://api.smartaccounting.com
```

**Python Worker:**
```
OPENAI_API_KEY=<key>
LARAVEL_API_URL=https://api.smartaccounting.com
LARAVEL_API_SECRET=<secure>
REDIS_URL=redis://redis:6379
```

## 📝 API Endpoints

### Authentication
- `POST /api/register` - Create account
- `POST /api/login` - Login
- `POST /api/logout` - Logout
- `GET /api/user` - Get current user

### Documents
- `POST /api/documents/upload` - Upload document
- `GET /api/documents` - List documents
- `GET /api/documents/{id}` - Get document details
- `DELETE /api/documents/{id}` - Delete document

### Tasks
- `GET /api/tasks` - List tasks
- `GET /api/tasks/{id}` - Get task status
- `POST /api/tasks/{id}/cancel` - Cancel task

### Classifications
- `GET /api/classifications` - List classifications
- `GET /api/classifications/review` - Get pending reviews
- `PUT /api/classifications/{id}/review` - Submit review
- `GET /api/classifications/stats` - Get statistics

### Webhooks (Internal)
- `POST /api/webhooks/ai-result` - Receive AI worker results

## 🎯 Success Metrics

- **Accuracy:** >95% classification accuracy
- **Processing Time:** <30 seconds per document
- **Throughput:** 1000+ documents/hour
- **Uptime:** 99.9% availability
- **User Satisfaction:** Review rate <5%
