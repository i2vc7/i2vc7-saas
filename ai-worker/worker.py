"""Redis queue worker for processing documents"""

import asyncio
import logging
import json
from typing import Optional

import redis.asyncio as redis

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


class DocumentWorker:
    """Redis queue consumer for document processing"""

    def __init__(self):
        self.workflow = DocumentProcessingWorkflow()
        self.webhook = WebhookSender()
        self.redis_client: Optional[redis.Redis] = None

    async def start(self):
        """Start the worker"""
        logger.info("Starting document processing worker...")

        # Connect to Redis
        self.redis_client = await redis.Redis(
            host=settings.redis_host,
            port=settings.redis_port,
            password=settings.redis_password,
            db=settings.redis_db,
            decode_responses=True,
        )

        logger.info(
            f"Connected to Redis at {settings.redis_host}:{settings.redis_port}"
        )
        logger.info(f"Listening on queue: {settings.queue_name}")

        # Start consuming
        await self.consume()

    async def consume(self):
        """Consume messages from Redis queue"""

        while True:
            try:
                # Blocking pop from queue with 1 second timeout
                result = await self.redis_client.blpop(
                    settings.queue_name,
                    timeout=1
                )

                if result:
                    queue_name, message = result
                    await self.process_message(message)

            except Exception as e:
                logger.error(f"Error in consumer loop: {str(e)}")
                await asyncio.sleep(1)

    async def process_message(self, message: str):
        """Process a single message from the queue"""

        try:
            # Parse message
            data = json.loads(message)
            logger.info(f"Processing task {data.get('task_id')}")

            # Create workflow state
            state = WorkflowState(**data)

            # Run workflow
            result = await self.workflow.process(state)

            # Send webhook
            await self.webhook.send_result(result)

        except Exception as e:
            logger.error(f"Failed to process message: {str(e)}")
            logger.exception(e)

    async def shutdown(self):
        """Cleanup on shutdown"""
        if self.redis_client:
            await self.redis_client.close()
        logger.info("Worker shutdown complete")


async def main():
    """Main entry point"""
    worker = DocumentWorker()

    try:
        await worker.start()
    except KeyboardInterrupt:
        logger.info("Shutting down worker...")
        await worker.shutdown()
    except Exception as e:
        logger.error(f"Worker crashed: {str(e)}")
        logger.exception(e)
        await worker.shutdown()


if __name__ == "__main__":
    asyncio.run(main())
