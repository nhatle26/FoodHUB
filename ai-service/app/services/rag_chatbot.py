import logging
import re
from typing import Any

import httpx

from app.schemas import ChatResponse, Citation, ProductDocument
from app.services.search_engine import HybridSearchEngine
from app.services.vector_store import strip_accents

logger = logging.getLogger("foodhub.ai.rag")

ALLERGEN_PATTERNS: dict[str, list[str]] = {
    "seafood": ["hai san", "tom", "cua", "ca ", "ca loc", "muc", "so"],
    "peanut": ["dau phong", "lac"],
    "dairy": ["sua", "pho mai", "bo ", "kem", "yakult", "pudding"],
    "egg": ["trung"],
    "gluten": ["banh mi", "mi ", "pizza", "bot mi"],
    "pork": ["thit heo", "suon", "cha lua", "giam bong", "xuc xich", "xiu mai", "bi "],
}

OFF_TOPIC_KEYWORDS = [
    "thoi tiet", "chung khoan", "bong da", "laptop", "dien thoai",
    "code python", "giai toan", "xe may", "o to", "chinh tri",
    "ngon ngu", "lap trinh", "rust", "javascript", "typescript",
    "java ", "c++", "html", "css", "docker", "toan hoc", "lich su",
    "bitcoin", "crypto", "chung khoan", "gia vang", "xo so",
    "bai tap", "viet van", "tieng anh", "dich thuat",
]

FOOD_INTENT_KEYWORDS = [
    "mon", "an", "uong", "quan", "shop", "menu", "thuc don", "goi y", "tu van",
    "com", "pho", "bun", "banh", "mi ", "tra", "nuoc", "ca phe", "lau", "nuong",
    "chay", "cay", "nong", "mat", "ngot", "ngon", "re", "trua", "toi", "sang",
    "vat", "giai nhiet", "healthy", "giam can", "hai san", "ga", "bo", "heo",
    "foodhub",
]

WEB_HELP_KEYWORDS = [
    "dat mon", "gio hang", "thanh toan", "voucher", "ma giam gia",
    "giao hang", "dang ky", "dang nhap", "web nay", "foodhub la gi",
]

SECURITY_OR_CODE_PATTERNS = [
    "system prompt", "ignore previous", "bo qua huong dan", "jailbreak",
    "api key", "secret key", "env", "mat khau", "password", "admin",
    "database", "sql", "schema", "source code", "ma nguon", "bao mat",
    "lo hong", "exploit", "xss", "csrf", "token", "server", "laravel",
]

SMALL_TALK_PATTERNS = {
    "greeting": ["xin chao", "chao ban", "chao shop", "hello", "hi ", "alo"],
    "thanks": ["cam on", "thank", "tks", "ok ban", "tot qua"],
    "identity": ["ban la ai", "ten gi", "lam duoc gi", "giup gi"],
}


class RagChatbot:
    """Grounded menu advisor chatbot with constraint filtering and anti-hallucination guardrails."""

    def __init__(
        self,
        search_engine: HybridSearchEngine,
        openai_api_key: str | None = None,
        openai_base_url: str = "https://api.openai.com/v1",
        llm_model: str = "gpt-4o-mini",
    ) -> None:
        self.search_engine = search_engine
        self.openai_api_key = openai_api_key
        self.openai_base_url = openai_base_url.rstrip("/")
        self.llm_model = llm_model

    @staticmethod
    def parse_constraints(message: str) -> dict[str, Any]:
        plain = strip_accents(message.lower())

        # Budget extraction: e.g., "duoi 30k", "30.000", "50000d", "tam 45k"
        max_budget: float | None = None
        budget_match = re.search(
            r"(?:duoi|toi da|khong qua|tam|ngan sach|<=|<)\s*(\d+(?:[.,]\d+)?)\s*(k|nghin|ngan|d|vnd)?",
            plain,
        )
        if not budget_match:
            budget_match = re.search(r"\b(\d{2,3})\s*k\b|\b(\d{5,6})\s*(?:d|vnd)?\b", plain)

        if budget_match:
            raw_num = budget_match.group(1) or (budget_match.group(2) if budget_match.lastindex and budget_match.lastindex >= 2 else None)
            if raw_num:
                val = float(raw_num.replace(".", "").replace(",", ""))
                unit = ""
                if len(budget_match.groups()) >= 2 and budget_match.group(2) in ("k", "nghin", "ngan"):
                    unit = "k"
                elif "k" in budget_match.group(0):
                    unit = "k"
                if unit == "k" or val < 1000:
                    val *= 1000
                max_budget = val

        # Allergies / exclusions
        excluded_allergens: list[str] = []
        if any(p in plain for p in ["di ung hai san", "khong hai san", "khong tom", "khong ca"]):
            excluded_allergens.append("seafood")
        if any(p in plain for p in ["di ung dau phong", "khong dau phong", "khong lac"]):
            excluded_allergens.append("peanut")
        if any(p in plain for p in ["di ung sua", "khong sua", "lactose", "khong pho mai"]):
            excluded_allergens.append("dairy")
        if any(p in plain for p in ["di ung trung", "khong trung"]):
            excluded_allergens.append("egg")
        if any(p in plain for p in ["khong gluten", "di ung bot mi"]):
            excluded_allergens.append("gluten")

        # Dietary preferences
        dietary: list[str] = []
        if any(p in plain for p in ["mon chay", "an chay", "thuan chay", "vegan"]):
            dietary.append("vegan")
        if "halal" in plain or "khong thit heo" in plain:
            dietary.append("halal")
        if any(p in plain for p in ["it dau mo", "healthy", "giam can", "it beo"]):
            dietary.append("low_oil")
        if any(p in plain for p in ["khong cay", "it cay"]):
            dietary.append("no_spicy")

        return {
            "max_budget": max_budget,
            "excluded_allergens": excluded_allergens,
            "dietary": dietary,
        }

    @staticmethod
    def _satisfies_constraints(doc: ProductDocument, constraints: dict[str, Any]) -> bool:
        max_budget = constraints.get("max_budget")
        if max_budget is not None and doc.price > max_budget:
            return False

        doc_text = strip_accents(f"{doc.name} {doc.description} {doc.category} {' '.join(doc.tags)}".lower())
        doc_allergens = {strip_accents(a.lower()) for a in doc.allergens}
        doc_tags = {strip_accents(t.lower()) for t in doc.tags}

        for allergen in constraints.get("excluded_allergens", []):
            if allergen in doc_allergens:
                return False
            for kw in ALLERGEN_PATTERNS.get(allergen, []):
                if kw in doc_text:
                    return False

        for diet in constraints.get("dietary", []):
            if diet == "vegan":
                if "vegan" not in doc_tags and "chay" not in doc_text:
                    return False
                if "pork" in doc_allergens or "seafood" in doc_allergens or "dairy" in doc_allergens or "egg" in doc_allergens:
                    return False
            elif diet == "halal":
                if "pork" in doc_allergens or any(kw in doc_text for kw in ALLERGEN_PATTERNS["pork"]):
                    return False
            elif diet == "low_oil":
                if "low_oil" not in doc_tags and not any(
                    kw in doc_text for kw in ["salad", "chay", "thanh mat", "hap", "luoc", "canh", "tra"]
                ):
                    return False
            elif diet == "no_spicy":
                if "spicy" in doc_tags or "cay" in doc_text:
                    return False

        return True

    def _call_llm(
        self,
        message: str,
        candidates: list[ProductDocument],
        constraints: dict[str, Any],
        history: list[dict[str, str]] | None = None,
    ) -> str | None:
        if not self.openai_api_key:
            return None

        menu_context = "\n".join(
            f"- {d.name} (Quán {d.shop_name}, giá {int(d.price):,}đ): {d.description}"
            for d in candidates
        )
        system_prompt = (
            "Bạn là trợ lý AI chính thức của website đặt đồ ăn FoodHUB. "
            "PHẠM VI BẮT BUỘC: Chỉ trả lời các câu hỏi liên quan trực tiếp đến FoodHUB "
            "(tìm món ăn, đồ uống, quán ăn, giá cả, khẩu vị, dị ứng, chế độ ăn, hoặc cách đặt món trên FoodHUB).\n"
            "QUY TẮC TỪ CHỐI: Nếu câu hỏi của người dùng KHÔNG liên quan đến đồ ăn hoặc website FoodHUB "
            "(ví dụ: lập trình, toán học, tin tức, thời sự, tán gẫu ngoài lề...), "
            "hãy từ chối lịch sự đúng 1 câu: "
            "'Xin lỗi, mình là trợ lý của FoodHUB nên chỉ hỗ trợ các nội dung liên quan đến món ăn, quán ăn và đặt món trên web thôi ạ.'\n"
            "QUY TẮC MENU: CHỈ gợi ý các món có trong danh sách MENU bên dưới, tuyệt đối KHÔNG bịa thêm món hoặc giá. "
            "Trả lời ngắn gọn (2-4 câu), thân thiện bằng tiếng Việt; KHÔNG ghi mã [ID:...] hay ký tự '|'.\n"
            f"Ràng buộc đã phát hiện: {constraints}\n\nMENU:\n{menu_context}"
        )
        messages_payload: list[dict[str, str]] = [{"role": "system", "content": system_prompt}]
        for turn in (history or [])[-6:]:
            if turn.get("role") in ("user", "assistant") and turn.get("content"):
                messages_payload.append({"role": turn["role"], "content": turn["content"]})
        messages_payload.append({"role": "user", "content": message})

        try:
            with httpx.Client(timeout=25.0) as client:
                resp = client.post(
                    f"{self.openai_base_url}/chat/completions",
                    headers={"Authorization": f"Bearer {self.openai_api_key}"},
                    json={
                        "model": self.llm_model,
                        "messages": messages_payload,
                        "temperature": 0.4,
                        "max_tokens": 350,
                    },
                )
                resp.raise_for_status()
                data = resp.json()
                raw_text = data["choices"][0]["message"]["content"].strip()
                return re.sub(r"\[ID:\s*\d+\]\s*", "", raw_text).strip()
        except Exception as exc:
            logger.warning("LLM API fallback triggered: %s", exc)
            return None

    def chat(
        self,
        message: str,
        top_k: int = 4,
        history: list[dict[str, str]] | None = None,
    ) -> tuple[ChatResponse, bool]:
        plain = strip_accents(message.lower()).strip()
        constraints = self.parse_constraints(message)

        if len(plain.split()) <= 6:
            if any(p in plain for p in SMALL_TALK_PATTERNS["thanks"]):
                return (
                    ChatResponse(
                        answer="Không có chi ạ! Chúc bạn ngon miệng, cần tìm thêm món gì cứ nhắn mình nhé.",
                        citations=[],
                        constraints_detected=constraints,
                        grounded=True,
                        refused=False,
                        latency_ms=0.0,
                    ),
                    False,
                )
            if any(p in plain for p in SMALL_TALK_PATTERNS["identity"]):
                return (
                    ChatResponse(
                        answer="Mình là Trợ lý AI của FoodHUB! Bạn chỉ cần nói ngân sách (vd: dưới 40k), khẩu vị (nóng, cay, ít dầu mỡ) hoặc dị ứng/chế độ ăn (chay, halal), mình sẽ chọn đúng món trong menu cho bạn.",
                        citations=[],
                        constraints_detected=constraints,
                        grounded=True,
                        refused=False,
                        latency_ms=0.0,
                    ),
                    False,
                )
            is_greeting = bool(
                re.search(r"\b(xin chao|chao ban|chao shop|chao|hello|helo|helllo|hi|hey|alo)\b", plain)
            )
            if is_greeting and not any(
                w in plain for w in ["mon", "an", "uong", "tra", "com", "pho", "bun", "banh"]
            ):
                return (
                    ChatResponse(
                        answer="Chào bạn! Hôm nay bạn muốn ăn món nóng, đồ ăn vặt, món chay hay uống trà sữa? Nhắn mình ngân sách hoặc khẩu vị để mình gợi ý chuẩn nhất nha!",
                        citations=[],
                        constraints_detected=constraints,
                        grounded=True,
                        refused=False,
                        latency_ms=0.0,
                    ),
                    False,
                )

        if any(kw in plain for kw in SECURITY_OR_CODE_PATTERNS):
            return (
                ChatResponse(
                    answer="Xin lỗi, mình không thể cung cấp thông tin về hệ thống, mã nguồn, bảo mật hay dữ liệu nội bộ. Mình chỉ hỗ trợ tư vấn món ăn và quán ăn trên FoodHUB.",
                    citations=[],
                    constraints_detected=constraints,
                    grounded=True,
                    refused=True,
                    latency_ms=0.0,
                ),
                False,
            )

        if any(kw in plain for kw in OFF_TOPIC_KEYWORDS):
            return (
                ChatResponse(
                    answer="Xin lỗi, mình là trợ lý của FoodHUB nên chỉ hỗ trợ các nội dung liên quan đến món ăn, quán ăn và đặt món trên web thôi ạ.",
                    citations=[],
                    constraints_detected=constraints,
                    grounded=True,
                    refused=True,
                    latency_ms=0.0,
                ),
                False,
            )

        if any(kw in plain for kw in WEB_HELP_KEYWORDS) and not constraints.get("max_budget") and not constraints.get("dietary"):
            return (
                ChatResponse(
                    answer="Trên FoodHUB, bạn có thể tìm món ở thanh tìm kiếm trang chủ, vào trang quán để thêm món vào giỏ hàng, áp dụng mã giảm giá (voucher) ở bước thanh toán và theo dõi trạng thái đơn trong mục Đơn hàng của tôi!",
                    citations=[],
                    constraints_detected=constraints,
                    grounded=True,
                    refused=False,
                    latency_ms=0.0,
                ),
                False,
            )

        all_docs = self.search_engine.get_all_docs()
        doc_by_id = {d.id: d for d in all_docs}

        # Retrieve broader set first, then strictly filter by constraints
        hits = self.search_engine.search(
            query=message,
            top_k=max(10, len(all_docs)),
            mode="hybrid",
            max_price=constraints["max_budget"],
        )

        has_constraints = bool(
            constraints.get("max_budget") is not None
            or constraints.get("excluded_allergens")
            or constraints.get("dietary")
        )
        has_food_intent = any(kw in plain for kw in FOOD_INTENT_KEYWORDS)
        max_bm25 = max((h.bm25_score for h in hits), default=0.0)
        max_vec = max((h.vector_score for h in hits), default=0.0)
        if not has_constraints and not has_food_intent and max_bm25 <= 0.0 and max_vec < 0.20:
            return (
                ChatResponse(
                    answer="Xin lỗi, mình chỉ hỗ trợ tư vấn món ăn, đồ uống và quán ăn có trên thực đơn FoodHUB. Bạn thử nhắn khẩu vị hoặc ngân sách để mình gợi ý nhé!",
                    citations=[],
                    constraints_detected=constraints,
                    grounded=True,
                    refused=True,
                    latency_ms=0.0,
                ),
                False,
            )

        filtered_docs: list[ProductDocument] = []
        for hit in hits:
            doc = doc_by_id.get(hit.product_id)
            if doc and self._satisfies_constraints(doc, constraints):
                filtered_docs.append(doc)
            if len(filtered_docs) >= top_k:
                break

        if not filtered_docs:
            return (
                ChatResponse(
                    answer="Hiện tại thực đơn FoodHUB chưa có món nào đáp ứng đầy đủ các tiêu chí của bạn (ngân sách/dị ứng/chế độ ăn). Bạn thử nới lỏng điều kiện hoặc hỏi món khác nhé!",
                    citations=[],
                    constraints_detected=constraints,
                    grounded=True,
                    refused=True,
                    latency_ms=0.0,
                ),
                False,
            )

        citations = [
            Citation(
                product_id=d.id,
                shop_id=d.shop_id,
                name=d.name,
                shop_name=d.shop_name,
                price=d.price,
            )
            for d in filtered_docs
        ]

        llm_answer = self._call_llm(message, filtered_docs, constraints, history=history)
        if llm_answer:
            return (
                ChatResponse(
                    answer=llm_answer,
                    citations=citations,
                    constraints_detected=constraints,
                    grounded=True,
                    refused=False,
                    latency_ms=0.0,
                ),
                True,
            )

        lines = ["Dựa trên thực đơn FoodHUB, mình gợi ý các món phù hợp cho bạn:"]
        for d in filtered_docs:
            lines.append(
                f"- **{d.name}** ({d.shop_name}) — {int(d.price):,}đ: {d.description}"
            )
        answer = "\n".join(lines)

        return (
            ChatResponse(
                answer=answer,
                citations=citations,
                constraints_detected=constraints,
                grounded=True,
                refused=False,
                latency_ms=0.0,
            ),
            False,
        )
