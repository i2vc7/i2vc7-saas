"""Embedding Node - Create vector embeddings from text"""

import logging
from typing import Dict, Any

from langchain_openai import OpenAIEmbeddings

from models import WorkflowState
from config import settings

logger = logging.getLogger(__name__)


class EmbeddingNode:
    """Create embeddings for document text"""

    def __init__(self):
        self.embeddings = OpenAIEmbeddings(
            openai_api_key=settings.openai_api_key
        )

    def __call__(self, state: WorkflowState) -> Dict[str, Any]:
        """
        Create embeddings from extracted text

        Args:
            state: Current workflow state

        Returns:
            Updated state with embeddings
        """
        logger.info("Creating embeddings")

        try:
            if not state.extracted_text:
                raise ValueError("No extracted text available for embedding")

            # Truncate text if too long (OpenAI has token limits)
            text = state.extracted_text[:8000]

            # Create embedding
            embedding_vector = self.embeddings.embed_query(text)

            logger.info(f"Embedding created - Dimensions: {len(embedding_vector)}")

            # TODO: Store in vector database (Pinecone or pgvector)
            # await self._store_embedding(state.document_id, embedding_vector, text)

            return {
                "embeddings": embedding_vector,
                "metadata": {
                    **state.metadata,
                    "embedding_dimensions": len(embedding_vector),
                    "embedding_completed": True,
                },
            }

        except Exception as e:
            logger.error(f"Embedding failed: {str(e)}")
            return {
                "error": f"Embedding failed: {str(e)}",
            }

    async def _store_embedding(
        self,
        document_id: int,
        embedding: list,
        text: str
    ) -> None:
        """Store embedding in vector database (placeholder)"""

        # Example for Pinecone:
        # import pinecone
        # pinecone.init(
        #     api_key=settings.pinecone_api_key,
        #     environment=settings.pinecone_environment
        # )
        # index = pinecone.Index(settings.pinecone_index_name)
        # index.upsert([(str(document_id), embedding, {"text": text})])

        # Example for pgvector:
        # async with asyncpg.create_pool(...) as pool:
        #     await pool.execute(
        #         "INSERT INTO document_embeddings (document_id, embedding, text) "
        #         "VALUES ($1, $2, $3)",
        #         document_id, embedding, text
        #     )

        pass
