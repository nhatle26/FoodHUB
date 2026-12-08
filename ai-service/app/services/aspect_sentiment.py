from app.schemas import AspectSummary, ReviewAnalysisResult, ReviewAnalyticsResponse, ReviewItem
from app.services.vector_store import strip_accents

ASPECT_KEYWORDS: dict[str, list[str]] = {
    "taste": ["ngon", "dam da", "thom", "beo", "gion", "deo", "chua", "ngot", "man", "vi ", "nuoc dung", "nuoc mam", "topping", "nguoi", "do "],
    "price": ["gia", "re", "dat", "hop ly", "dang tien", "sinh vien", "phan hoi it", "hoi it"],
    "service": ["phuc vu", "shop", "dong goi", "dong hop", "boc kin", "nhiet tinh", "chu dao", "xu ly", "doi sang", "het "],
    "delivery": ["giao", "shipper", "ship", "nhanh", "dung gio", "dung hen", "tre", "cham", "duong giao"],
}

POSITIVE_WORDS = [
    "ngon", "tuyet", "het say", "dam da", "thom", "gion", "deo", "vua mieng",
    "dang tien", "hop ly", "re", "nhanh", "can than", "dung gio", "dung hen",
    "chuan", "tuyet voi", "xuat sac", "sieu ngon", "cuc pham", "on", "tot",
]

NEGATIVE_WORDS = [
    "nguoi", "man", "hoi it", "het ", "huy", "cham", "tre", "te", "do", "khong ngon",
    "mac", "dat", "cung", "tan", "do ", "nham", "thieu", "bi do", "kho chiu",
]


class AspectSentimentAnalyzer:
    """Vietnamese Aspect-Based Sentiment Analysis for food delivery reviews."""

    @staticmethod
    def _classify_snippet(snippet: str, rating: int) -> str:
        pos_hits = sum(1 for w in POSITIVE_WORDS if w in snippet)
        neg_hits = sum(1 for w in NEGATIVE_WORDS if w in snippet)
        if pos_hits > neg_hits:
            return "positive"
        if neg_hits > pos_hits:
            return "negative"
        if rating >= 4:
            return "positive"
        if rating <= 2:
            return "negative"
        return "neutral"

    def analyze_review(self, item: ReviewItem) -> ReviewAnalysisResult:
        plain = strip_accents(item.comment.lower())
        clauses = [c.strip() for c in plain.replace("!", ".").replace(",", ".").split(".") if c.strip()]

        aspects: dict[str, str] = {}
        for aspect, kws in ASPECT_KEYWORDS.items():
            matched_clauses = [c for c in clauses if any(kw in c for kw in kws)]
            if not matched_clauses:
                aspects[aspect] = "not_mentioned"
            else:
                combined = " ".join(matched_clauses)
                aspects[aspect] = self._classify_snippet(combined, item.rating)

        pos_count = sum(1 for v in aspects.values() if v == "positive")
        neg_count = sum(1 for v in aspects.values() if v == "negative")
        if pos_count > neg_count or (pos_count == neg_count and item.rating >= 4):
            overall = "positive"
        elif neg_count > pos_count or item.rating <= 2:
            overall = "negative"
        else:
            overall = "neutral"

        return ReviewAnalysisResult(
            review_id=item.id,
            rating=item.rating,
            overall_sentiment=overall,
            aspects=aspects,  # type: ignore[arg-type]
        )

    def analyze_batch(self, shop_id: int | None, reviews: list[ReviewItem]) -> ReviewAnalyticsResponse:
        results = [self.analyze_review(r) for r in reviews]
        total = len(results)
        overall_pos = sum(1 for r in results if r.overall_sentiment == "positive")

        summary: dict[str, AspectSummary] = {}
        for aspect in ASPECT_KEYWORDS:
            pos = sum(1 for r in results if r.aspects[aspect] == "positive")
            neg = sum(1 for r in results if r.aspects[aspect] == "negative")
            neu = sum(1 for r in results if r.aspects[aspect] == "neutral")
            nm = sum(1 for r in results if r.aspects[aspect] == "not_mentioned")
            mentioned = pos + neg + neu
            summary[aspect] = AspectSummary(
                positive=pos,
                negative=neg,
                neutral=neu,
                not_mentioned=nm,
                positive_rate=round(pos / mentioned, 4) if mentioned > 0 else 0.0,
            )

        return ReviewAnalyticsResponse(
            shop_id=shop_id,
            total_reviews=total,
            overall_positive_rate=round(overall_pos / total, 4) if total > 0 else 0.0,
            aspect_summary=summary,
            reviews=results,
        )
