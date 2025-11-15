"""LangGraph workflow for document processing"""

import logging
from typing import Dict, Any

from langgraph.graph import StateGraph, END

from models import WorkflowState
from nodes import OCRNode, EmbeddingNode, ClassificationNode, ExtractionNode

logger = logging.getLogger(__name__)


class DocumentProcessingWorkflow:
    """LangGraph workflow for processing documents"""

    def __init__(self):
        # Initialize nodes
        self.ocr_node = OCRNode()
        self.embedding_node = EmbeddingNode()
        self.classification_node = ClassificationNode()
        self.extraction_node = ExtractionNode()

        # Build workflow graph
        self.graph = self._build_graph()

    def _build_graph(self) -> StateGraph:
        """Build the LangGraph workflow"""

        # Create state graph
        workflow = StateGraph(WorkflowState)

        # Add nodes
        workflow.add_node("ocr", self.ocr_node)
        workflow.add_node("embedding", self.embedding_node)
        workflow.add_node("classification", self.classification_node)
        workflow.add_node("extraction", self.extraction_node)

        # Define workflow edges
        workflow.set_entry_point("ocr")

        # OCR -> Check for errors
        workflow.add_conditional_edges(
            "ocr",
            self._check_error,
            {
                "continue": "embedding",
                "error": END,
            }
        )

        # Embedding -> Classification
        workflow.add_conditional_edges(
            "embedding",
            self._check_error,
            {
                "continue": "classification",
                "error": END,
            }
        )

        # Classification -> Extraction
        workflow.add_conditional_edges(
            "classification",
            self._check_error,
            {
                "continue": "extraction",
                "error": END,
            }
        )

        # Extraction -> End
        workflow.add_edge("extraction", END)

        # Compile the graph
        return workflow.compile()

    def _check_error(self, state: WorkflowState) -> str:
        """Check if there's an error in the state"""
        return "error" if state.error else "continue"

    async def process(self, state: WorkflowState) -> WorkflowState:
        """
        Process a document through the workflow

        Args:
            state: Initial workflow state

        Returns:
            Final workflow state
        """
        logger.info(f"Starting workflow for task {state.task_id}")

        try:
            # Run the workflow
            result = await self.graph.ainvoke(state)

            logger.info(
                f"Workflow completed for task {state.task_id} - "
                f"Type: {result.get('document_type')}, "
                f"Confidence: {result.get('confidence_score')}"
            )

            return result

        except Exception as e:
            logger.error(f"Workflow failed for task {state.task_id}: {str(e)}")
            state.error = str(e)
            return state

    def process_sync(self, state: WorkflowState) -> WorkflowState:
        """
        Synchronous version of process

        Args:
            state: Initial workflow state

        Returns:
            Final workflow state
        """
        logger.info(f"Starting workflow for task {state.task_id}")

        try:
            # Run the workflow synchronously
            result = self.graph.invoke(state)

            logger.info(
                f"Workflow completed for task {state.task_id} - "
                f"Type: {result.get('document_type')}, "
                f"Confidence: {result.get('confidence_score')}"
            )

            return result

        except Exception as e:
            logger.error(f"Workflow failed for task {state.task_id}: {str(e)}")
            state.error = str(e)
            return state
