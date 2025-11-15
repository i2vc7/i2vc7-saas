"""Webhook sender to notify Laravel API"""

import logging
import hmac
import hashlib
import json
from typing import Dict, Any

import httpx

from config import settings
from models import ClassificationResult, WorkflowState

logger = logging.getLogger(__name__)


class WebhookSender:
    """Send results back to Laravel API"""

    def __init__(self):
        self.api_url = settings.laravel_api_url
        self.webhook_secret = settings.webhook_secret

    async def send_result(self, state: WorkflowState) -> bool:
        """
        Send classification result to Laravel webhook

        Args:
            state: Final workflow state

        Returns:
            True if successful, False otherwise
        """
        logger.info(f"Sending webhook for task {state.task_id}")

        try:
            # Build result payload
            result = self._build_result(state)

            # Send webhook
            success = await self._send_webhook(result)

            if success:
                logger.info(f"Webhook sent successfully for task {state.task_id}")
            else:
                logger.error(f"Webhook failed for task {state.task_id}")

            return success

        except Exception as e:
            logger.error(f"Webhook error for task {state.task_id}: {str(e)}")
            return False

    def _build_result(self, state: WorkflowState) -> ClassificationResult:
        """Build classification result from workflow state"""

        if state.error:
            return ClassificationResult(
                task_id=state.task_id,
                status="failed",
                error_message=state.error,
            )

        return ClassificationResult(
            task_id=state.task_id,
            status="success",
            document_type=state.document_type,
            confidence_score=state.confidence_score,
            extracted_text={
                "text": state.extracted_text[:1000] if state.extracted_text else None,
                "page_count": state.page_count,
            },
            extracted_data=state.extracted_data,
            metadata=state.metadata,
        )

    async def _send_webhook(self, result: ClassificationResult) -> bool:
        """Send webhook to Laravel API"""

        url = f"{self.api_url}/webhooks/classification"

        # Convert to dict
        payload = result.model_dump()

        # Create signature
        signature = self._create_signature(json.dumps(payload))

        headers = {
            "Content-Type": "application/json",
            "X-Webhook-Signature": signature,
        }

        try:
            async with httpx.AsyncClient() as client:
                response = await client.post(
                    url,
                    json=payload,
                    headers=headers,
                    timeout=30.0,
                )

                if response.status_code == 200:
                    logger.debug(f"Webhook response: {response.json()}")
                    return True
                else:
                    logger.error(
                        f"Webhook failed with status {response.status_code}: "
                        f"{response.text}"
                    )
                    return False

        except Exception as e:
            logger.error(f"Webhook request failed: {str(e)}")
            return False

    def _create_signature(self, payload: str) -> str:
        """Create HMAC signature for webhook"""

        signature = hmac.new(
            self.webhook_secret.encode(),
            payload.encode(),
            hashlib.sha256
        ).hexdigest()

        return signature
