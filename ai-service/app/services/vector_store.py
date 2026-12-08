import logging
import re
import unicodedata
from typing import Any

import numpy as np
from sklearn.decomposition import TruncatedSVD
from sklearn.feature_extraction.text import TfidfVectorizer

from app.schemas import ProductDocument

logger = logging.getLogger("foodhub.ai.vector")

CONCEPT_EXPANSIONS: dict[str, str] = {
    "ngay mua": "nong hoi am bung nuoc dung sup pho bun canh",
    "nong": "nong hoi am bung vua thoi",
    "cay": "cay ot sa te tieu nong dam da",
    "it dau mo": "thanh mat luoc hap rau salad chay khong chien nhe bung",
    "healthy": "thanh mat it dau mo rau cu salad chay tuoi",
    "giam can": "it calo thanh mat salad chay rau",
    "ngot": "ngot beo tra sua che banh mat",
    "giai nhiet": "mat lanh tra trai cay yakult dua oi dao cam sa",
    "ngay nang": "mat lanh giai nhiet tra trai cay da",
    "chay": "chay thuan chay vegan rau cu nam dau hu",
    "vegan": "chay thuan chay rau cu khong thit khong sua",
    "halal": "halal ga bo hai san chay khong thit heo",
    "an sang": "banh mi pho com tam ca phe nhanh gon",
    "an vat": "banh trang tron xuc xich trung cut khoai tay bap xao",
    "sinh vien": "gia re tiet kiem ngon bo re",
}


def strip_accents(text: str) -> str:
    text = text.replace("đ", "d").replace("Đ", "D")
    nfkd = unicodedata.normalize("NFKD", text)
    return "".join(ch for ch in nfkd if not unicodedata.combining(ch))


def normalize_text(text: str) -> str:
    lowered = text.lower().strip()
    plain = strip_accents(lowered)
    combined = f"{lowered} {plain}"
    return re.sub(r"\s+", " ", combined).strip()


def expand_query_concepts(query: str) -> str:
    plain_q = strip_accents(query.lower())
    expansions = [normalize_text(query)]
    for trigger, extra in CONCEPT_EXPANSIONS.items():
        if trigger in plain_q:
            expansions.append(extra)
    return " ".join(expansions)


def build_product_text(doc: ProductDocument) -> str:
    parts = [
        doc.name,
        doc.description,
        doc.category,
        doc.product_group,
        doc.shop_name,
        " ".join(doc.tags),
        " ".join(doc.review_snippets),
    ]
    return normalize_text(" ".join(p for p in parts if p))


class VectorStore:
    """Dense vector index using TF-IDF + SVD embeddings, backed by Qdrant or in-memory store."""

    def __init__(self, qdrant_url: str | None = None, collection_name: str = "foodhub_products") -> None:
        self.qdrant_url = qdrant_url
        self.collection_name = collection_name
        self._vectorizer: TfidfVectorizer | None = None
        self._svd: TruncatedSVD | None = None
        self._embeddings: np.ndarray | None = None
        self._docs: list[ProductDocument] = []
        self._qdrant_client: Any = None

        if qdrant_url:
            try:
                from qdrant_client import QdrantClient

                self._qdrant_client = QdrantClient(url=qdrant_url, timeout=3.0)
                logger.info("Connected to Qdrant at %s", qdrant_url)
            except Exception as exc:
                logger.warning("Qdrant unavailable (%s), falling back to in-memory vector index.", exc)
                self._qdrant_client = None

    def index(self, docs: list[ProductDocument]) -> int:
        self._docs = list(docs)
        if not docs:
            self._embeddings = np.zeros((0, 1), dtype=np.float32)
            return 0

        corpus = [build_product_text(doc) for doc in docs]
        self._vectorizer = TfidfVectorizer(
            ngram_range=(1, 2),
            sublinear_tf=True,
            min_df=1,
        )
        tfidf_matrix = self._vectorizer.fit_transform(corpus)

        n_components = min(64, max(2, min(tfidf_matrix.shape) - 1))
        if tfidf_matrix.shape[0] >= 3 and tfidf_matrix.shape[1] >= 3:
            self._svd = TruncatedSVD(n_components=n_components, random_state=42)
            dense = self._svd.fit_transform(tfidf_matrix)
        else:
            self._svd = None
            dense = tfidf_matrix.toarray()

        norms = np.linalg.norm(dense, axis=1, keepdims=True)
        norms[norms == 0] = 1.0
        self._embeddings = (dense / norms).astype(np.float32)

        if self._qdrant_client is not None:
            self._sync_qdrant(docs, self._embeddings)

        return len(docs)

    def _sync_qdrant(self, docs: list[ProductDocument], vectors: np.ndarray) -> None:
        try:
            from qdrant_client.models import Distance, PointStruct, VectorParams

            dim = vectors.shape[1]
            self._qdrant_client.recreate_collection(
                collection_name=self.collection_name,
                vectors_config=VectorParams(size=dim, distance=Distance.COSINE),
            )
            points = [
                PointStruct(
                    id=doc.id,
                    vector=vectors[idx].tolist(),
                    payload={"product_id": doc.id, "shop_id": doc.shop_id, "price": doc.price},
                )
                for idx, doc in enumerate(docs)
            ]
            self._qdrant_client.upsert(collection_name=self.collection_name, points=points)
        except Exception as exc:
            logger.warning("Failed syncing to Qdrant (%s); using in-memory index.", exc)

    def embed_query(self, query: str) -> np.ndarray:
        if self._vectorizer is None:
            return np.zeros((1,), dtype=np.float32)
        expanded = expand_query_concepts(query)
        vec = self._vectorizer.transform([expanded])
        if self._svd is not None:
            dense = self._svd.transform(vec)[0]
        else:
            dense = vec.toarray()[0]
        norm = float(np.linalg.norm(dense))
        if norm > 0:
            dense = dense / norm
        return dense.astype(np.float32)

    def search_scores(self, query: str) -> dict[int, float]:
        if self._embeddings is None or not self._docs:
            return {}
        q_vec = self.embed_query(query)
        if q_vec.shape[0] != self._embeddings.shape[1]:
            return {doc.id: 0.0 for doc in self._docs}

        if self._qdrant_client is not None:
            try:
                hits = self._qdrant_client.search(
                    collection_name=self.collection_name,
                    query_vector=q_vec.tolist(),
                    limit=len(self._docs),
                )
                return {int(hit.id): float(max(0.0, hit.score)) for hit in hits}
            except Exception:
                pass

        sims = self._embeddings @ q_vec
        return {
            doc.id: float(max(0.0, sims[idx]))
            for idx, doc in enumerate(self._docs)
        }
