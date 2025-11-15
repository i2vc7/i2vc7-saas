"""OCR Node - Extract text from documents"""

import logging
from pathlib import Path
from typing import Dict, Any

import pytesseract
from pdf2image import convert_from_path
from PIL import Image
from PyPDF2 import PdfReader

from models import WorkflowState
from config import settings

logger = logging.getLogger(__name__)


class OCRNode:
    """Extract text from documents using OCR"""

    def __init__(self):
        if settings.tesseract_path:
            pytesseract.pytesseract.tesseract_cmd = settings.tesseract_path

    def __call__(self, state: WorkflowState) -> Dict[str, Any]:
        """
        Extract text from document

        Args:
            state: Current workflow state

        Returns:
            Updated state with extracted text
        """
        logger.info(f"OCR processing document: {state.file_path}")

        try:
            file_path = Path(state.file_path)

            if not file_path.exists():
                raise FileNotFoundError(f"File not found: {file_path}")

            # Determine file type and extract text
            if state.file_type == "application/pdf":
                extracted_text, page_count = self._extract_from_pdf(file_path)
            elif state.file_type.startswith("image/"):
                extracted_text, page_count = self._extract_from_image(file_path)
            else:
                raise ValueError(f"Unsupported file type: {state.file_type}")

            logger.info(
                f"OCR completed - Pages: {page_count}, "
                f"Characters: {len(extracted_text)}"
            )

            return {
                "extracted_text": extracted_text,
                "page_count": page_count,
                "metadata": {
                    **state.metadata,
                    "ocr_completed": True,
                    "character_count": len(extracted_text),
                },
            }

        except Exception as e:
            logger.error(f"OCR failed: {str(e)}")
            return {
                "error": f"OCR failed: {str(e)}",
            }

    def _extract_from_pdf(self, file_path: Path) -> tuple[str, int]:
        """Extract text from PDF using PyPDF2 and OCR fallback"""

        try:
            # First try to extract text directly from PDF
            reader = PdfReader(file_path)
            page_count = len(reader.pages)

            text_parts = []
            for page in reader.pages:
                text = page.extract_text()
                if text.strip():
                    text_parts.append(text)

            # If we got good text, return it
            if text_parts and len(' '.join(text_parts)) > 100:
                return ' '.join(text_parts), page_count

            # Otherwise, use OCR
            logger.info("PDF text extraction insufficient, using OCR")
            return self._ocr_pdf_images(file_path)

        except Exception as e:
            logger.warning(f"PDF text extraction failed, using OCR: {e}")
            return self._ocr_pdf_images(file_path)

    def _ocr_pdf_images(self, file_path: Path) -> tuple[str, int]:
        """Convert PDF pages to images and OCR them"""

        images = convert_from_path(
            file_path,
            poppler_path=settings.poppler_path
        )

        text_parts = []
        for i, image in enumerate(images):
            logger.debug(f"OCR processing page {i + 1}/{len(images)}")
            text = pytesseract.image_to_string(image)
            if text.strip():
                text_parts.append(text)

        return ' '.join(text_parts), len(images)

    def _extract_from_image(self, file_path: Path) -> tuple[str, int]:
        """Extract text from image using OCR"""

        image = Image.open(file_path)
        text = pytesseract.image_to_string(image)

        return text, 1
