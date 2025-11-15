"""Extraction Node - Extract structured data from documents"""

import logging
from typing import Dict, Any, List
import json

from langchain_openai import ChatOpenAI
from langchain.prompts import ChatPromptTemplate

from models import WorkflowState, DocumentType
from config import settings

logger = logging.getLogger(__name__)


class ExtractionNode:
    """Extract structured data from documents using LLM"""

    def __init__(self):
        self.llm = ChatOpenAI(
            model="gpt-4",
            temperature=0,
            openai_api_key=settings.openai_api_key
        )

        self.extraction_schemas = {
            DocumentType.INVOICE: [
                "invoice_number", "invoice_date", "due_date",
                "vendor_name", "vendor_address", "vendor_tax_id",
                "total_amount", "tax_amount", "currency",
                "line_items", "payment_terms"
            ],
            DocumentType.RECEIPT: [
                "receipt_number", "date", "merchant_name",
                "merchant_address", "total_amount", "tax_amount",
                "payment_method", "currency", "line_items"
            ],
            DocumentType.PURCHASE_ORDER: [
                "po_number", "date", "vendor_name",
                "delivery_address", "total_amount", "currency",
                "line_items", "delivery_date"
            ],
            DocumentType.EXPENSE_REPORT: [
                "report_number", "employee_name", "employee_id",
                "department", "report_date", "total_amount",
                "currency", "expense_items", "purpose"
            ],
        }

    def __call__(self, state: WorkflowState) -> Dict[str, Any]:
        """
        Extract structured data from document

        Args:
            state: Current workflow state

        Returns:
            Updated state with extracted data
        """
        logger.info(f"Extracting data for {state.document_type}")

        try:
            if not state.extracted_text:
                raise ValueError("No extracted text available")

            if not state.document_type:
                raise ValueError("Document type not classified")

            # Get extraction schema for this document type
            fields = self.extraction_schemas.get(
                DocumentType(state.document_type),
                []
            )

            if not fields:
                logger.info(f"No extraction schema for {state.document_type}")
                return {
                    "extracted_data": [],
                    "metadata": {
                        **state.metadata,
                        "extraction_completed": True,
                        "extraction_skipped": True,
                    },
                }

            # Extract data
            extracted_data = self._extract_fields(
                state.extracted_text,
                state.document_type,
                fields
            )

            logger.info(f"Extracted {len(extracted_data)} fields")

            return {
                "extracted_data": extracted_data,
                "metadata": {
                    **state.metadata,
                    "extraction_completed": True,
                    "fields_extracted": len(extracted_data),
                },
            }

        except Exception as e:
            logger.error(f"Extraction failed: {str(e)}")
            return {
                "error": f"Extraction failed: {str(e)}",
            }

    def _extract_fields(
        self,
        text: str,
        document_type: str,
        fields: List[str]
    ) -> List[Dict[str, Any]]:
        """Extract specific fields from document text"""

        prompt = ChatPromptTemplate.from_messages([
            ("system", f"""You are a data extraction expert for {document_type} documents.
Extract the following fields from the document text:
{', '.join(fields)}

Respond with a JSON array of objects, each containing:
{{
    "field_name": "<field_name>",
    "field_value": "<extracted_value>",
    "field_type": "<string|number|date|array>",
    "confidence": <float 0-1>
}}

If a field is not found or unclear, omit it from the response.
For line_items or array fields, provide the value as a JSON array."""),
            ("human", "Document text:\n\n{text}")
        ])

        chain = prompt | self.llm
        response = chain.invoke({"text": text[:4000]})

        # Parse response
        return self._parse_extraction_response(response.content)

    def _parse_extraction_response(self, content: str) -> List[Dict[str, Any]]:
        """Parse LLM extraction response"""

        try:
            # Extract JSON from response
            if "```json" in content:
                content = content.split("```json")[1].split("```")[0].strip()
            elif "```" in content:
                content = content.split("```")[1].split("```")[0].strip()

            data = json.loads(content)

            # Ensure it's a list
            if not isinstance(data, list):
                data = [data]

            # Validate and clean data
            cleaned_data = []
            for item in data:
                if isinstance(item, dict) and "field_name" in item:
                    cleaned_data.append({
                        "field_name": item["field_name"],
                        "field_value": str(item.get("field_value", "")),
                        "field_type": item.get("field_type", "string"),
                        "confidence": float(item.get("confidence", 0.7)),
                    })

            return cleaned_data

        except Exception as e:
            logger.warning(f"Failed to parse extraction response: {e}")
            return []
