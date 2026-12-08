import math
from collections import defaultdict

import numpy as np

from app.schemas import InteractionRecord, ProductDocument, RecommendHit


class RecommenderEngine:
    """Popularity baseline vs Item-Item Collaborative Filtering with cold-start fallback."""

    def __init__(self) -> None:
        self._products: dict[int, ProductDocument] = {}
        self._interactions: list[InteractionRecord] = []

    def set_catalog(self, products: list[ProductDocument]) -> None:
        self._products = {p.id: p for p in products}

    def set_interactions(self, interactions: list[InteractionRecord]) -> None:
        self._interactions = list(interactions)

    def recommend_popularity(
        self,
        top_k: int = 5,
        exclude_ids: set[int] | None = None,
    ) -> list[RecommendHit]:
        exclude_ids = exclude_ids or set()
        candidates = [p for pid, p in self._products.items() if pid not in exclude_ids]
        ranked = sorted(
            candidates,
            key=lambda p: (p.total_sold * 0.7 + p.rating_avg * 40.0),
            reverse=True,
        )
        return [
            RecommendHit(
                product_id=p.id,
                shop_id=p.shop_id,
                shop_name=p.shop_name,
                name=p.name,
                price=p.price,
                score=round(float(p.total_sold * 0.7 + p.rating_avg * 40.0), 4),
                strategy_used="popularity",
            )
            for p in ranked[:top_k]
        ]

    def recommend_collaborative(
        self,
        user_id: int,
        top_k: int = 5,
        interactions_override: list[InteractionRecord] | None = None,
        exclude_seen: bool = True,
    ) -> tuple[list[RecommendHit], str]:
        records = interactions_override if interactions_override is not None else self._interactions
        if not records or not self._products:
            return self.recommend_popularity(top_k=top_k), "popularity_fallback"

        user_items: dict[int, dict[int, float]] = defaultdict(dict)
        for rec in records:
            if rec.product_id in self._products:
                user_items[rec.user_id][rec.product_id] = (
                    user_items[rec.user_id].get(rec.product_id, 0.0) + rec.weight
                )

        target_history = user_items.get(user_id)
        if not target_history:
            return self.recommend_popularity(top_k=top_k), "popularity_cold_start"

        product_ids = sorted(self._products.keys())
        pid_to_idx = {pid: idx for idx, pid in enumerate(product_ids)}
        user_ids = sorted(user_items.keys())
        uid_to_idx = {uid: idx for idx, uid in enumerate(user_ids)}

        mat = np.zeros((len(user_ids), len(product_ids)), dtype=np.float32)
        for uid, items in user_items.items():
            u_idx = uid_to_idx[uid]
            for pid, weight in items.items():
                mat[u_idx, pid_to_idx[pid]] = weight

        # Item-Item Cosine Similarity
        item_norms = np.linalg.norm(mat, axis=0, keepdims=True)
        item_norms[item_norms == 0] = 1.0
        norm_mat = mat / item_norms
        sim_matrix = norm_mat.T @ norm_mat  # (n_items, n_items)
        np.fill_diagonal(sim_matrix, 0.0)

        target_vec = mat[uid_to_idx[user_id]]
        raw_scores = sim_matrix @ target_vec

        seen = set(target_history.keys()) if exclude_seen else set()
        scored: list[tuple[ProductDocument, float]] = []
        for pid, idx in pid_to_idx.items():
            if pid in seen:
                continue
            cf_score = float(raw_scores[idx])
            doc = self._products[pid]
            # Small popularity tie-breaker for zero-similarity items
            pop_tie = 0.01 * math.log1p(doc.total_sold)
            scored.append((doc, cf_score + pop_tie))

        scored.sort(key=lambda x: x[1], reverse=True)
        if not scored or scored[0][1] <= 0.05:
            return self.recommend_popularity(top_k=top_k, exclude_ids=seen), "popularity_fallback"

        return (
            [
                RecommendHit(
                    product_id=doc.id,
                    shop_id=doc.shop_id,
                    shop_name=doc.shop_name,
                    name=doc.name,
                    price=doc.price,
                    score=round(score, 4),
                    strategy_used="item_cf",
                )
                for doc, score in scored[:top_k]
            ],
            "item_cf",
        )
