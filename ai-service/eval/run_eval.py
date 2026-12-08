import json
import math
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT))

from app.schemas import InteractionRecord, ProductDocument
from app.services.rag_chatbot import RagChatbot
from app.services.recommender import RecommenderEngine
from app.services.search_engine import HybridSearchEngine
from app.services.vector_store import VectorStore

SEARCH_BENCHMARK = [
    {"query": "món nóng, cay, ít dầu mỡ cho ngày mưa", "relevant": [23, 9, 21, 22]},
    {"query": "trà sữa đường đen", "relevant": [1, 19]},
    {"query": "đồ uống giải nhiệt ngày nắng ít calo", "relevant": [4, 20]},
    {"query": "món chay thanh đạm ít dầu mỡ", "relevant": [23, 24, 25]},
    {"query": "bữa sáng nhanh gọn bánh mì", "relevant": [15, 16, 17]},
    {"query": "cơm tấm sườn nướng", "relevant": [6, 7]},
    {"query": "đồ ăn vặt cay cay giá rẻ", "relevant": [10, 11, 12]},
    {"query": "món ăn healthy giảm cân salad", "relevant": [24, 25, 8]},
    {"query": "phở bò nước dùng thanh ấm bụng", "relevant": [21]},
    {"query": "bún bò huế cay nồng", "relevant": [22]},
    {"query": "cà phê sữa đá buổi sáng", "relevant": [5]},
    {"query": "món gà luộc rau sống", "relevant": [8]},
    {"query": "trà đào cam sả không sữa", "relevant": [4]},
    {"query": "bắp xào bơ nóng hổi", "relevant": [14]},
    {"query": "trà sữa oolong pudding", "relevant": [18]},
]


def dcg_at_k(relevances: list[int], k: int) -> float:
    return sum(rel / math.log2(idx + 2) for idx, rel in enumerate(relevances[:k]))


def eval_search(engine: HybridSearchEngine, k: int = 5) -> dict:
    modes = ["keyword", "bm25", "vector", "hybrid"]
    report: dict[str, dict[str, float]] = {}

    for mode in modes:
        precisions, recalls, mrrs, ndcgs = [], [], [], []
        for case in SEARCH_BENCHMARK:
            rel_set = set(case["relevant"])
            hits = engine.search(case["query"], top_k=k, mode=mode)
            pred_ids = [h.product_id for h in hits]

            hit_flags = [1 if pid in rel_set else 0 for pid in pred_ids]
            precisions.append(sum(hit_flags) / k)
            recalls.append(sum(hit_flags) / len(rel_set))

            rr = 0.0
            for idx, flag in enumerate(hit_flags, start=1):
                if flag:
                    rr = 1.0 / idx
                    break
            mrrs.append(rr)

            ideal = sorted([1] * min(len(rel_set), k) + [0] * max(0, k - len(rel_set)), reverse=True)
            idcg = dcg_at_k(ideal, k)
            ndcgs.append(dcg_at_k(hit_flags, k) / idcg if idcg > 0 else 0.0)

        n = len(SEARCH_BENCHMARK)
        report[mode] = {
            f"precision@{k}": round(sum(precisions) / n, 4),
            f"recall@{k}": round(sum(recalls) / n, 4),
            "mrr": round(sum(mrrs) / n, 4),
            f"ndcg@{k}": round(sum(ndcgs) / n, 4),
        }
    return report


def eval_rag(chatbot: RagChatbot, catalog_by_id: dict[int, ProductDocument]) -> dict:
    eval_path = ROOT / "eval" / "rag_eval_50.json"
    cases = json.loads(eval_path.read_text(encoding="utf-8"))

    correct = 0
    hallucinations = 0
    valid_citations = 0
    total_citations = 0

    for case in cases:
        resp, _ = chatbot.chat(case["query"], top_k=4)
        should_refuse = case["should_refuse"]

        if should_refuse:
            if resp.refused and not resp.citations:
                correct += 1
            else:
                hallucinations += 1
            continue

        if resp.refused or not resp.citations:
            continue

        case_ok = True
        for cit in resp.citations:
            total_citations += 1
            doc = catalog_by_id.get(cit.product_id)
            if doc is None or doc.name != cit.name:
                hallucinations += 1
                case_ok = False
                continue
            valid_citations += 1

            if case["max_budget"] is not None and doc.price > case["max_budget"]:
                case_ok = False
            doc_allergens = set(doc.allergens)
            if any(a in doc_allergens for a in case["forbidden_allergens"]):
                case_ok = False
            if "vegan" in case["required_diet"] and "vegan" not in doc.tags:
                case_ok = False
            if "halal" in case["required_diet"] and "pork" in doc_allergens:
                case_ok = False
            if "low_oil" in case["required_diet"] and "low_oil" not in doc.tags:
                case_ok = False

        if case_ok:
            correct += 1

    total = len(cases)
    return {
        "total_questions": total,
        "answer_accuracy": round(correct / total, 4),
        "hallucination_rate": round(hallucinations / total, 4),
        "citation_validity_rate": round(valid_citations / total_citations, 4) if total_citations else 1.0,
    }


def eval_recommender(recommender: RecommenderEngine, interactions: list[InteractionRecord], k: int = 5) -> dict:
    # Leave-one-out on users with >= 3 interactions
    by_user: dict[int, list[InteractionRecord]] = {}
    for rec in interactions:
        by_user.setdefault(rec.user_id, []).append(rec)

    eval_users = {uid: recs for uid, recs in by_user.items() if len(recs) >= 3}
    results = {}

    for strategy in ["popularity", "collaborative"]:
        hits, mrrs = [], []
        for uid, recs in eval_users.items():
            holdout = recs[-1].product_id
            train_records = [
                r for r in interactions
                if not (r.user_id == uid and r.product_id == holdout)
            ]
            if strategy == "popularity":
                seen = {r.product_id for r in recs[:-1]}
                preds = recommender.recommend_popularity(top_k=k, exclude_ids=seen)
            else:
                preds, _ = recommender.recommend_collaborative(
                    user_id=uid, top_k=k, interactions_override=train_records, exclude_seen=True
                )
            pred_ids = [p.product_id for p in preds]
            hit = 1 if holdout in pred_ids else 0
            hits.append(hit)
            rr = 1.0 / (pred_ids.index(holdout) + 1) if hit else 0.0
            mrrs.append(rr)

        n = len(eval_users)
        results[strategy] = {
            "eval_users": n,
            f"hit_rate@{k}": round(sum(hits) / n, 4),
            f"mrr@{k}": round(sum(mrrs) / n, 4),
        }
    return results


def main() -> None:
    raw = json.loads((ROOT / "data" / "seed_catalog.json").read_text(encoding="utf-8"))
    products = [ProductDocument(**p) for p in raw["products"]]
    interactions = [InteractionRecord(**i) for i in raw["interactions"]]
    catalog_by_id = {p.id: p for p in products}

    vs = VectorStore()
    engine = HybridSearchEngine(vs)
    engine.index(products)

    chatbot = RagChatbot(engine)
    rec_engine = RecommenderEngine()
    rec_engine.set_catalog(products)
    rec_engine.set_interactions(interactions)

    summary = {
        "search_eval": eval_search(engine, k=5),
        "rag_eval_50": eval_rag(chatbot, catalog_by_id),
        "recommender_eval": eval_recommender(rec_engine, interactions, k=5),
    }

    out_path = ROOT / "eval" / "eval_results.json"
    out_path.write_text(json.dumps(summary, indent=2, ensure_ascii=False), encoding="utf-8")
    print(json.dumps(summary, indent=2, ensure_ascii=False))


if __name__ == "__main__":
    main()
