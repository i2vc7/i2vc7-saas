"""Data models for the AI worker"""

from typing import Optional, Dict, List, Any
from pydantic import BaseModel
from enum import Enum


class DocumentType(str, Enum):
    """Document type enumeration"""
    INVOICE = "invoice"
    RECEIPT = "receipt"
    PURCHASE_ORDER = "purchase_order"
    EXPENSE_REPORT = "expense_report"
    BANK_STATEMENT = "bank_statement"
    PAYROLL = "payroll"
    CONTRACT = "contract"
    OTHER = "other"


class WorkflowState(BaseModel):
    """State object passed between LangGraph nodes"""

    # Input
    task_id: int
    document_id: int
    file_path: str
    file_type: str
    expected_type: Optional[str] = None

    # OCR Output
    extracted_text: Optional[str] = None
    page_count: Optional[int] = None

    # Embedding Output
    embeddings: Optional[List[float]] = None

    # Classification Output
    document_type: Optional[DocumentType] = None
    confidence_score: Optional[float] = None

    # Extraction Output
    extracted_data: Optional[List[Dict[str, Any]]] = None

    # Metadata
    metadata: Dict[str, Any] = {}

    # Error handling
    error: Optional[str] = None

    class Config:
        use_enum_values = True


class ExtractedField(BaseModel):
    """Extracted data field"""
    field_name: str
    field_value: Any
    field_type: str = "string"
    confidence: Optional[float] = None


class ClassificationResult(BaseModel):
    """Final classification result to send to Laravel"""
    task_id: int
    status: str  # "success" or "failed"
    document_type: Optional[str] = None
    confidence_score: Optional[float] = None
    extracted_text: Optional[Dict[str, Any]] = None
    extracted_data: Optional[List[Dict[str, Any]]] = None
    metadata: Optional[Dict[str, Any]] = None
    error_message: Optional[str] = None
