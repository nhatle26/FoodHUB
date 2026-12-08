import math
from rank_bm25 import BM25Okapi

from app.schemas import ProductDocument, SearchHit
from app.services.vector_store import (
    VectorStore,
    build_product_text,
    expand_query_concepts,
    normalize_text,
    strip_accents,
)


class HybridSearchEngine:
    """Supports keyword baseline, BM25, dense vector, and Hybrid (RRF + attribute boost) search."""

    def __init__(self, vector_store: VectorStore) -> None:
        self.vector_store = vector_store
        self._docs: list[ProductDocument] = []
        self._doc_by_id: dict[int, ProductDocument] = {}
        self._bm25: BM25Okapi | None = None
        self._tokenized_corpus: list[list[str]] = []

    def index(self, docs: list[ProductDocument]) -> int:
        self._docs = list(docs)
        self._doc_by_id = {doc.id: doc for doc in docs}
        self._tokenized_corpus = [build_product_text(doc).split() for doc in docs]
        self._bm25 = BM25Okapi(self._tokenized_corpus) if docs else None
        self.vector_store.index(docs)
        return len(docs)

    def get_all_docs(self) -> list[ProductDocument]:
        return list(self._docs)

    def _keyword_scores(self, query: str) -> dict[int, float]:
        q_plain = strip_accents(query.lower()).strip()
        tokens = [t for t in q_plain.split() if len(t) >= 2]
        scores: dict[int, float] = {}
        for doc in self._docs:
            haystack = strip_accents(f"{doc.name} {doc.description} {doc.category} {doc.shop_name}".lower())
            if q_plain and q_plain in haystack:
                scores[doc.id] = 1.0
            elif tokens:
                matched = sum(1 for tok in tokens if tok in haystack)
                scores[doc.id] = matched / len(tokens)
            else:
                scores[doc.id] = 0.0
        return scores

    def _bm25_scores(self, query: str) -> dict[int, float]:
        if self._bm25 is None or not self._docs:
            return {}
        q_tokens = expand_query_concepts(query).split()
        raw = self._bm25.get_scores(q_tokens)
        max_score = float(max(raw)) if len(raw) and max(raw) > 0 else 1.0
        return {
            doc.id: float(max(0.0, raw[idx]) / max_score)
            for idx, doc in enumerate(self._docs)
        }

    def search(
        self,
        query: str,
        top_k: int = 5,
        mode: str = "hybrid",
        max_price: float | None = None,
    ) -> list[SearchHit]:
        if not self._docs:
            return []

        candidates = [
            doc for doc in self._docs
            if max_price is None or doc.price <= max_price
        ]
        if not candidates:
            return []

        if mode == "keyword":
            kw_scores = self._keyword_scores(query)
            ranked = sorted(candidates, key=lambda d: kw_scores.get(d.id, 0.0), reverse=True)
            return [
                self._to_hit(doc, kw_scores.get(doc.id, 0.0), 0.0, 0.0, "Exact/token keyword match")
                for doc in ranked[:top_k]
                if kw_scores.get(doc.id, 0.0) > 0
            ]

        bm25_scores = self._bm25_scores(query)
        vec_scores = self.vector_store.search_scores(query)

        if mode == "bm25":
            ranked = sorted(candidates, key=lambda d: bm25_scores.get(d.id, 0.0), reverse=True)
            return [
                self._to_hit(doc, bm25_scores.get(doc.id, 0.0), bm25_scores.get(doc.id, 0.0), 0.0, "BM25 lexical match")
                for doc in ranked[:top_k]
            ]

        if mode == "vector":
            ranked = sorted(candidates, key=lambda d: vec_scores.get(d.id, 0.0), reverse=True)
            return [
                self._to_hit(doc, vec_scores.get(doc.id, 0.0), 0.0, vec_scores.get(doc.id, 0.0), "Semantic vector similarity")
                for doc in ranked[:top_k]
            ]

        # Hybrid: Reciprocal Rank Fusion (RRF) + weighted score fusion
        bm25_rank = {
            doc.id: rank
            for rank, doc in enumerate(sorted(candidates, key=lambda d: bm25_scores.get(d.id, 0.0), reverse=True), start=1)
        }
        vec_rank = {
            doc.id: rank
            for rank, doc in enumerate(sorted(candidates, key=lambda d: vec_scores.get(d.id, 0.0), reverse=True), start=1)
        }

        k_rrf = 30.0
        scored: list[tuple[ProductDocument, float]] = []
        for doc in candidates:
            rrf = (1.0 / (k_rrf + bm25_rank[doc.id])) + (1.0 / (k_rrf + vec_rank[doc.id]))
            weighted = 0.45 * bm25_scores.get(doc.id, 0.0) + 0.55 * vec_scores.get(doc.id, 0.0)
            pop_tiebreak = 0.02 * math.log1p(doc.total_sold) / 10.0
            final_score = round(0.5 * rrf * 20.0 + 0.5 * weighted + pop_tiebreak, 4)
            scored.append((doc, final_score))

        scored.sort(key=lambda item: item[1], reverse=True)
        return [
            self._to_hit(
                doc,
                score,
                round(bm25_scores.get(doc.id, 0.0), 4),
                round(vec_scores.get(doc.id, 0.0), 4),
                "Hybrid BM25 + Vector (RRF)",
            )
            for doc, score in scored[:top_k]
        ]

    @staticmethod
    def _to_hit(
        doc: ProductDocument,
        score: float,
        bm25_score: float,
        vector_score: float,
        reason: str,
    ) -> SearchHit:
        return SearchHit(
            product_id=doc.id,
            shop_id=doc.shop_id,
            shop_name=doc.shop_name,
            name=doc.name,
            description=doc.description,
            price=doc.price,
            category=doc.category,
            score=round(score, 4),
            bm25_score=round(bm25_score, 4),
            vector_score=round(vector_score, 4),
            matched_reason=reason,
        )
