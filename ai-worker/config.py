"""Configuration management for AI Worker"""

from pydantic_settings import BaseSettings
from typing import Optional


class Settings(BaseSettings):
    """Application settings loaded from environment variables"""

    # AI Model - Choose one: OpenAI or Ollama
    # OpenAI (paid)
    openai_api_key: Optional[str] = None
    openai_model: str = "gpt-4"

    # Ollama (free, local)
    ollama_base_url: str = "http://localhost:11434"
    ollama_model: str = "llama3.2"  # or mistral, phi, etc.
    use_ollama: bool = True  # Set to False to use OpenAI instead

    # Redis
    redis_host: str = "localhost"
    redis_port: int = 6379
    redis_password: Optional[str] = None
    redis_db: int = 0

    # PostgreSQL
    postgres_host: str = "localhost"
    postgres_port: int = 5432
    postgres_db: str = "accounting_saas"
    postgres_user: str = "postgres"
    postgres_password: str = ""

    # Pinecone (optional)
    pinecone_api_key: Optional[str] = None
    pinecone_environment: Optional[str] = None
    pinecone_index_name: str = "document-embeddings"

    # Laravel API
    laravel_api_url: str = "http://localhost:8000/api"
    webhook_secret: str

    # Worker
    queue_name: str = "document-processing"
    max_workers: int = 4
    log_level: str = "INFO"

    # OCR
    tesseract_path: Optional[str] = None
    poppler_path: Optional[str] = None

    class Config:
        env_file = ".env"
        case_sensitive = False


# Global settings instance
settings = Settings()
