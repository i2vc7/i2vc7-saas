# AI Worker - Document Processing with LangGraph

This is the AI worker component for the Intelligent Accounting Document Processing SaaS platform. It uses LangGraph to orchestrate an agentic workflow for processing financial documents.

## Features

- **OCR Processing**: Extract text from PDFs and images using Tesseract
- **Embeddings**: Create vector embeddings for semantic search
- **Classification**: Classify documents using GPT-4
- **Data Extraction**: Extract structured data from documents
- **Webhook Integration**: Send results back to Laravel API

## Architecture

The worker implements a LangGraph state machine with the following nodes:

```
Start → OCR → Embedding → Classification → Extraction → End
```

Each node can fail gracefully, with errors propagated through the state.

## Installation

1. Install Python dependencies:
```bash
pip install -r requirements.txt
```

2. Install system dependencies:
```bash
# Ubuntu/Debian
sudo apt-get install tesseract-ocr poppler-utils

# macOS
brew install tesseract poppler
```

3. Configure environment:
```bash
cp .env.example .env
# Edit .env with your configuration
```

## Usage

### Option 1: Redis Queue Worker (Recommended for Production)

Start the worker to consume jobs from Redis:

```bash
python worker.py
```

The worker will listen for messages on the Redis queue and process them asynchronously.

### Option 2: FastAPI HTTP Server

Start the HTTP API server:

```bash
python api.py
# or
uvicorn api:app --host 0.0.0.0 --port 8000
```

Endpoints:
- `GET /health` - Health check
- `POST /process` - Process document asynchronously (returns immediately, sends webhook when done)
- `POST /process-sync` - Process document synchronously (for testing)

## Configuration

All configuration is via environment variables in `.env`:

| Variable | Description | Default |
|----------|-------------|---------|
| `OPENAI_API_KEY` | OpenAI API key | Required |
| `REDIS_HOST` | Redis server host | localhost |
| `REDIS_PORT` | Redis server port | 6379 |
| `LARAVEL_API_URL` | Laravel API base URL | http://localhost:8000/api |
| `WEBHOOK_SECRET` | Shared secret for webhook signatures | Required |
| `QUEUE_NAME` | Redis queue name | document-processing |

## Document Types Supported

- Invoice
- Receipt
- Purchase Order
- Expense Report
- Bank Statement
- Payroll
- Contract
- Other

## Development

Run tests:
```bash
pytest
```

Run with debug logging:
```bash
LOG_LEVEL=DEBUG python worker.py
```

## Docker

Build and run with Docker:
```bash
docker build -t ai-worker .
docker run -e OPENAI_API_KEY=xxx ai-worker
```

## License

Proprietary
