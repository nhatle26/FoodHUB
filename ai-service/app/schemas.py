from typing import Any, Literal
from pydantic import BaseModel, Field


class ProductDocument(BaseModel):
    id: int
    shop_id: int
    shop_name: str = ""
    category: str = ""
    name: str
    description: str = ""
    price: float
    product_group: str = ""
    total_sold: int = 0
    rating_avg: float = 0.0
    tags: list[str] = Field(default_factory=list)
    allergens: list[str] = Field(default_factory=list)
    review_snippets: list[str] = Field(default_factory=list)


class IndexProductsRequest(BaseModel):
    products: list[ProductDocument]


class SearchRequest(BaseModel):
    query: str = Field(..., min_length=1, max_length=300)
    top_k: int = Field(default=5, ge=1, le=20)
    mode: Literal["hybrid", "bm25", "vector", "keyword"] = "hybrid"
    max_price: float | None = Field(default=None, ge=0)


class SearchHit(BaseModel):
    product_id: int
    shop_id: int
    shop_name: str
    name: str
    description: str
    price: float
    category: str
    score: float
    bm25_score: float = 0.0
    vector_score: float = 0.0
    matched_reason: str = ""


class SearchResponse(BaseModel):
    query: str
    mode: str
    latency_ms: float
    cached: bool = False
    results: list[SearchHit]


class ChatHistoryItem(BaseModel):
    role: Literal["user", "assistant"]
    content: str = Field(..., min_length=1, max_length=500)


class ChatRequest(BaseModel):
    user_id: int | None = None
    message: str = Field(..., min_length=1, max_length=500)
    top_k: int = Field(default=4, ge=1, le=10)
    history: list[ChatHistoryItem] = Field(default_factory=list)


class Citation(BaseModel):
    product_id: int
    shop_id: int = 0
    name: str
    shop_name: str
    price: float


class ChatResponse(BaseModel):
    answer: str
    citations: list[Citation]
    constraints_detected: dict[str, Any]
    grounded: bool
    refused: bool = False
    cached: bool = False
    latency_ms: float


class ReviewItem(BaseModel):
    id: int | None = None
    rating: int = Field(ge=1, le=5)
    comment: str = ""


class ReviewAnalyticsRequest(BaseModel):
    shop_id: int | None = None
    reviews: list[ReviewItem]


class AspectDetail(BaseModel):
    aspect: str
    sentiment: Literal["positive", "negative", "neutral", "not_mentioned"]
    confidence: float


class ReviewAnalysisResult(BaseModel):
    review_id: int | None
    rating: int
    overall_sentiment: Literal["positive", "negative", "neutral"]
    aspects: dict[str, Literal["positive", "negative", "neutral", "not_mentioned"]]


class AspectSummary(BaseModel):
    positive: int = 0
    negative: int = 0
    neutral: int = 0
    not_mentioned: int = 0
    positive_rate: float = 0.0


class ReviewAnalyticsResponse(BaseModel):
    shop_id: int | None
    total_reviews: int
    overall_positive_rate: float
    aspect_summary: dict[str, AspectSummary]
    reviews: list[ReviewAnalysisResult]


class InteractionRecord(BaseModel):
    user_id: int
    product_id: int
    weight: float = 1.0


class RecommendRequest(BaseModel):
    user_id: int
    top_k: int = Field(default=5, ge=1, le=20)
    strategy: Literal["collaborative", "popularity"] = "collaborative"
    interactions: list[InteractionRecord] | None = None


class RecommendHit(BaseModel):
    product_id: int
    shop_id: int
    shop_name: str
    name: str
    price: float
    score: float
    strategy_used: str


class RecommendResponse(BaseModel):
    user_id: int
    strategy_used: str
    results: list[RecommendHit]
