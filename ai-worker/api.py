"""FastAPI server for HTTP endpoints (alternative to Redis queue)"""

import logging
from typing import Dict, Any

from fastapi import FastAPI, HTTPException, BackgroundTasks
from pydantic import BaseModel

from config import settings
from models import WorkflowState
from workflow import DocumentProcessingWorkflow
from webhook import WebhookSender

# Configure logging
logging.basicConfig(
    level=getattr(logging, settings.log_level),
    format='%(asctime)s - %(name)s - %(levelname)s - %(message)s'
)
logger = logging.getLogger(__name__)

# Initialize FastAPI
app = FastAPI(
    title="AI Document Processing Worker",
    version="1.0.0",
)

# Initialize workflow
workflow = DocumentProcessingWorkflow()
webhook_sender = WebhookSender()


class ProcessRequest(BaseModel):
    """Request model for document processing"""
    task_id: int
    document_id: int
    file_path: str
    file_type: str
    expected_type: str | None = None
    callback_url: str | None = None
    webhook_secret: str | None = None


@app.get("/")
async def root():
    """Root endpoint"""
    return {
        "service": "AI Document Processing Worker",
        "version": "1.0.0",
        "status": "running",
    }


@app.get("/health")
async def health():
    """Health check endpoint"""
    return {
        "status": "healthy",
        "queue": settings.queue_name,
    }


@app.post("/process")
async def process_document(
    request: ProcessRequest,
    background_tasks: BackgroundTasks
) -> Dict[str, Any]:
    """
    Process a document (HTTP endpoint alternative to Redis queue)

    This endpoint accepts a document processing request and returns immediately,
    processing the document in the background and calling the webhook when done.
    """
    logger.info(f"Received processing request for task {request.task_id}")

    try:
        # Create workflow state
        state = WorkflowState(
            task_id=request.task_id,
            document_id=request.document_id,
            file_path=request.file_path,
            file_type=request.file_type,
            expected_type=request.expected_type,
        )

        # Process in background
        background_tasks.add_task(process_and_webhook, state)

        return {
            "message": "Document processing started",
            "task_id": request.task_id,
        }

    except Exception as e:
        logger.error(f"Failed to start processing: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))


@app.post("/process-sync")
async def process_document_sync(request: ProcessRequest) -> Dict[str, Any]:
    """
    Process a document synchronously (for testing)

    This endpoint processes the document and returns the result directly.
    Use the async endpoint (/process) for production.
    """
    logger.info(f"Received sync processing request for task {request.task_id}")

    try:
        # Create workflow state
        state = WorkflowState(
            task_id=request.task_id,
            document_id=request.document_id,
            file_path=request.file_path,
            file_type=request.file_type,
            expected_type=request.expected_type,
        )

        # Run workflow synchronously
        result = workflow.process_sync(state)

        return {
            "task_id": result.task_id,
            "status": "failed" if result.error else "success",
            "document_type": result.document_type,
            "confidence_score": result.confidence_score,
            "error": result.error,
        }

    except Exception as e:
        logger.error(f"Processing failed: {str(e)}")
        raise HTTPException(status_code=500, detail=str(e))


async def process_and_webhook(state: WorkflowState):
    """Background task to process document and send webhook"""
    try:
        # Run workflow
        result = await workflow.process(state)

        # Send webhook
        await webhook_sender.send_result(result)

    except Exception as e:
        logger.error(f"Background processing failed for task {state.task_id}: {e}")


if __name__ == "__main__":
    import uvicorn

    uvicorn.run(
        "api:app",
        host="0.0.0.0",
        port=8000,
        reload=True,
        log_level=settings.log_level.lower(),
    )
