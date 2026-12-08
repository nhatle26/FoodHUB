import json
import time
from contextlib import asynccontextmanager
from pathlib import Path

from fastapi import FastAPI, HTTPException, Request

from app.config import configure_logging, get_settings
from app.core.cache_ratelimit import SlidingWindowRateLimiter, TTLCache
from app.schemas import (
    ChatRequest,
    ChatResponse,
    IndexProductsRequest,
    InteractionRecord,
    ProductDocument,
    RecommendRequest,
    RecommendResponse,
    ReviewAnalyticsRequest,
    ReviewAnalyticsResponse,
    SearchRequest,
    SearchResponse,
)
from app.services.aspect_sentiment import AspectSentimentAnalyzer
from app.services.rag_chatbot import RagChatbot
from app.services.recommender import RecommenderEngine
from app.services.search_engine import HybridSearchEngine
from app.services.vector_store import VectorStore

settings = get_settings()
logger = configure_logging(settings.log_level)

DATA_PATH = Path(__file__).resolve().parent.parent / "data" / "seed_catalog.json"

vector_store = VectorStore(qdrant_url=settings.qdrant_url, collection_name=settings.qdrant_collection)
search_engine = HybridSearchEngine(vector_store=vector_store)
rag_chatbot = RagChatbot(
    search_engine=search_engine,
    openai_api_key=settings.openai_api_key,
    openai_base_url=settings.openai_base_url,
    llm_model=settings.llm_model,
)
aspect_analyzer = AspectSentimentAnalyzer()
recommender = RecommenderEngine()

cache = TTLCache(ttl_seconds=settings.cache_ttl_seconds)
rate_limiter = SlidingWindowRateLimiter(
    max_requests=settings.rate_limit_requests,
    window_seconds=settings.rate_limit_window_seconds,
)


def load_seed_data() -> None:
    if not DATA_PATH.exists():
        logger.warning("Seed catalog not found at %s", DATA_PATH)
        return
    raw = json.loads(DATA_PATH.read_text(encoding="utf-8"))
    products = [ProductDocument(**p) for p in raw.get("products", [])]
    interactions = [InteractionRecord(**i) for i in raw.get("interactions", [])]
    count = search_engine.index(products)
    recommender.set_catalog(products)
    recommender.set_interactions(interactions)
    logger.info("Indexed %d products and %d interactions from seed catalog.", count, len(interactions))


@asynccontextmanager
async def lifespan(_app: FastAPI):
    load_seed_data()
    yield


app = FastAPI(title=settings.app_name, version="1.0.0", lifespan=lifespan)


@app.get("/health")
def health() -> dict:
    return {
        "status": "ok",
        "service": settings.app_name,
        "indexed_products": len(search_engine.get_all_docs()),
        "cache_hits": cache.hits,
        "cache_misses": cache.misses,
    }


@app.post("/index/products")
def index_products(payload: IndexProductsRequest) -> dict:
    count = search_engine.index(payload.products)
    recommender.set_catalog(payload.products)
    cache.clear()
    logger.info("Re-indexed %d products via API.", count)
    return {"indexed": count}


@app.post("/search", response_model=SearchResponse)
def search_products(payload: SearchRequest) -> SearchResponse:
    started = time.perf_counter()
    cache_key = TTLCache.make_key(
        "search",
        f"{payload.mode}:{payload.top_k}:{payload.max_price}:{payload.query.lower()}",
    )
    cached_hits = cache.get(cache_key)
    if cached_hits is not None:
        return SearchResponse(
            query=payload.query,
            mode=payload.mode,
            latency_ms=round((time.perf_counter() - started) * 1000, 2),
            cached=True,
            results=cached_hits,
        )

    hits = search_engine.search(
        query=payload.query,
        top_k=payload.top_k,
        mode=payload.mode,
        max_price=payload.max_price,
    )
    cache.set(cache_key, hits)
    latency_ms = round((time.perf_counter() - started) * 1000, 2)
    logger.info("Search mode=%s query=%r hits=%d latency_ms=%.2f", payload.mode, payload.query, len(hits), latency_ms)
    return SearchResponse(
        query=payload.query,
        mode=payload.mode,
        latency_ms=latency_ms,
        cached=False,
        results=hits,
    )


@app.post("/rag/chat", response_model=ChatResponse)
def rag_chat(payload: ChatRequest, request: Request) -> ChatResponse:
    client_key = str(payload.user_id or (request.client.host if request.client else "anonymous"))
    allowed, retry_after = rate_limiter.allow(client_key)
    if not allowed:
        raise HTTPException(
            status_code=429,
            detail=f"Rate limit exceeded. Retry after {retry_after}s.",
            headers={"Retry-After": str(retry_after)},
        )

    started = time.perf_counter()
    history_dicts = [h.model_dump() for h in payload.history]
    cache_key = TTLCache.make_key(
        "rag",
        f"{payload.top_k}:{len(history_dicts)}:{payload.message.strip().lower()}",
    )
    cached_resp = cache.get(cache_key) if not history_dicts else None
    if cached_resp is not None:
        return cached_resp.model_copy(
            update={"cached": True, "latency_ms": round((time.perf_counter() - started) * 1000, 2)}
        )

    response, used_llm = rag_chatbot.chat(
        message=payload.message,
        top_k=payload.top_k,
        history=history_dicts,
    )
    latency_ms = round((time.perf_counter() - started) * 1000, 2)
    response = response.model_copy(update={"latency_ms": latency_ms})
    cache.set(cache_key, response)
    logger.info(
        "RAG chat user=%s used_llm=%s refused=%s citations=%d latency_ms=%.2f",
        client_key,
        used_llm,
        response.refused,
        len(response.citations),
        latency_ms,
    )
    return response


@app.post("/analytics/reviews", response_model=ReviewAnalyticsResponse)
def analyze_reviews(payload: ReviewAnalyticsRequest) -> ReviewAnalyticsResponse:
    return aspect_analyzer.analyze_batch(shop_id=payload.shop_id, reviews=payload.reviews)


@app.post("/recommend", response_model=RecommendResponse)
def recommend_products(payload: RecommendRequest) -> RecommendResponse:
    if payload.strategy == "popularity":
        hits = recommender.recommend_popularity(top_k=payload.top_k)
        strategy_used = "popularity"
    else:
        hits, strategy_used = recommender.recommend_collaborative(
            user_id=payload.user_id,
            top_k=payload.top_k,
            interactions_override=payload.interactions,
        )
    return RecommendResponse(
        user_id=payload.user_id,
        strategy_used=strategy_used,
        results=hits,
    )
