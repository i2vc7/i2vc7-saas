"""Classification Node - Classify document type using LLM"""

import logging
from typing import Dict, Any
import json

from langchain.prompts import ChatPromptTemplate

from models import WorkflowState, DocumentType
from config import settings

logger = logging.getLogger(__name__)


class ClassificationNode:
    """Classify document type using OpenAI or Ollama"""

    def __init__(self):
        # Choose LLM based on configuration
        if settings.use_ollama:
            from langchain_community.llms import Ollama
            logger.info(f"Using Ollama with model: {settings.ollama_model}")
            self.llm = Ollama(
                model=settings.ollama_model,
                base_url=settings.ollama_base_url,
                temperature=0
            )
        else:
            from langchain_openai import ChatOpenAI
            logger.info(f"Using OpenAI with model: {settings.openai_model}")
            if not settings.openai_api_key:
                raise ValueError("OpenAI API key is required when use_ollama=False")
            self.llm = ChatOpenAI(
                model=settings.openai_model,
                temperature=0,
                openai_api_key=settings.openai_api_key
            )

        self.prompt = ChatPromptTemplate.from_messages([
            ("system", """You are a document classification expert for accounting and financial documents.
Classify the following document into one of these categories:
- invoice: An invoice or bill for goods/services
- receipt: A payment receipt or proof of purchase
- purchase_order: A purchase order document
- expense_report: An expense report or reimbursement request
- bank_statement: A bank or financial statement
- payroll: Payroll documents or pay stubs
- contract: Contracts or agreements
- other: Any other document type

Respond with a JSON object containing:
{{
    "document_type": "<type>",
    "confidence": <float 0-1>,
    "reasoning": "<brief explanation>"
}}"""),
            ("human", "Document text:\n\n{text}")
        ])

    def __call__(self, state: WorkflowState) -> Dict[str, Any]:
        """
        Classify document type

        Args:
            state: Current workflow state

        Returns:
            Updated state with classification
        """
        logger.info("Classifying document")

        try:
            if not state.extracted_text:
                raise ValueError("No extracted text available for classification")

            # Use first 3000 chars for classification to save tokens
            text_sample = state.extracted_text[:3000]

            # Run classification
            chain = self.prompt | self.llm
            response = chain.invoke({"text": text_sample})

            # Parse response
            result = self._parse_response(response.content)

            logger.info(
                f"Classification: {result['document_type']} "
                f"(confidence: {result['confidence']:.2f})"
            )

            return {
                "document_type": result["document_type"],
                "confidence_score": result["confidence"],
                "metadata": {
                    **state.metadata,
                    "classification_reasoning": result.get("reasoning"),
                    "classification_completed": True,
                },
            }

        except Exception as e:
            logger.error(f"Classification failed: {str(e)}")
            return {
                "error": f"Classification failed: {str(e)}",
            }

    def _parse_response(self, content: str) -> Dict[str, Any]:
        """Parse LLM response"""

        try:
            # Try to parse as JSON
            if "```json" in content:
                # Extract JSON from markdown code block
                content = content.split("```json")[1].split("```")[0].strip()
            elif "```" in content:
                content = content.split("```")[1].split("```")[0].strip()

            result = json.loads(content)

            # Validate document type
            doc_type = result.get("document_type", "other")
            if doc_type not in [t.value for t in DocumentType]:
                doc_type = "other"

            return {
                "document_type": doc_type,
                "confidence": float(result.get("confidence", 0.5)),
                "reasoning": result.get("reasoning", ""),
            }

        except Exception as e:
            logger.warning(f"Failed to parse classification response: {e}")
            return {
                "document_type": "other",
                "confidence": 0.3,
                "reasoning": f"Parse error: {str(e)}",
            }
