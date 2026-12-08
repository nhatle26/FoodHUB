# FoodHub - Nền Tảng Đặt Đồ Ăn Đa Shop Trực Tuyến

FoodHub là một ứng dụng đặt đồ ăn trực tuyến theo mô hình đa shop (multi-vendor) được xây dựng bằng framework Laravel. Dự án cho phép nhiều cửa hàng thực phẩm cùng đăng ký kinh doanh trên một nền tảng duy nhất, đồng thời cung cấp trải nghiệm đặt món trơn tru cho khách hàng.

## 🚀 Tính năng nổi bật

### 🍔 Dành cho Khách hàng (Customer)
*   **Tìm kiếm & Khám phá:** Duyệt danh sách quán ăn, phân loại theo danh mục (Trà sữa, Đồ ăn vặt, v.v.), tìm kiếm tên quán/món ăn.
*   **Giỏ hàng thông minh:** Đặt món, thay đổi số lượng, kiểm tra chỉ đặt cùng 1 shop trong 1 lần checkout.
*   **Quản lý Đơn hàng:** Xem lịch sử đặt món, theo dõi trạng thái, hủy đơn khi chưa xác nhận.
*   **Tương tác:** Thêm shop vào danh sách "Yêu thích", viết đánh giá (Review 1-5 sao) sau khi đơn hoàn thành.
*   **Hồ sơ cá nhân:** Cập nhật thông tin liên hệ, địa chỉ giao hàng mặc định, đổi avatar.

### 🏪 Dành cho Chủ cửa hàng (Vendor/Shop)
*   **Cửa hàng trực tuyến:** Quản lý Logo, Banner, Giờ mở cửa, mô tả quán, trạng thái Đóng/Mở.
*   **Quản lý Menu:** Thêm, sửa, xóa, phân loại món ăn. Đánh dấu hết hàng tạm thời.
*   **Xử lý Đơn hàng:** Chuyển trạng thái đơn hàng (Chờ xác nhận -> Đang chuẩn bị -> Đang giao -> Đã giao), Từ chối đơn hàng.
*   **Mã giảm giá (Voucher):** Tự tạo mã giảm giá theo %, theo số tiền cố định, thiết lập điều kiện sử dụng.
*   **Thống kê:** Dashboard theo dõi doanh thu và đơn hàng trực quan.

### 👑 Dành cho Quản trị viên (Admin)
*   **Quản lý Hệ thống:** Dashboard thống kê tổng quan (User, Shop, Doanh số toàn sàn).
*   **Kiểm duyệt:** Xét duyệt tài khoản đăng ký Shop mới, khóa Shop vi phạm.
*   **Quản lý Users & Danh mục:** Thêm, sửa, xóa người dùng và danh mục thực phẩm.
*   **Báo cáo Đơn hàng:** Theo dõi toàn bộ luồng đơn hàng, chức năng **Xuất file CSV (Export)** đơn hàng toàn sàn.

## 🛠 Tech Stack

*   **Backend:** PHP ^8.3 (Laravel 12)
*   **AI Microservice:** Python 3.12+, FastAPI, scikit-learn, rank-bm25, Qdrant, OpenAI-compatible LLM
*   **Frontend:** Blade Template, Bootstrap 5 (Custom CSS), Vite, JavaScript
*   **Database:** MySQL (Production/Local), Qdrant (Vector DB), SQLite (`:memory:` cho Testing/CI)
*   **Infrastructure & CI:** Docker Compose, PHPUnit 12, Pytest, GitHub Actions CI

## 🧠 Kiến trúc AI Microservice (AI Engineer Portfolio)

```
┌─────────────────────────┐      HTTP/JSON      ┌──────────────────────────────┐
│  Laravel 12 (FoodHUB)   │ ──────────────────▶ │  FastAPI AI Service (:8001)  │
│  - AiServiceClient      │ ◀────────────────── │  - Hybrid Search (BM25+Vec)  │
│  - SQL Graceful Fallback│                     │  - Grounded RAG Chatbot      │
└─────────────────────────┘                     │  - Aspect Sentiment (ABSA)   │
                                                │  - Item-Item CF Recommender  │
                                                │  - TTL Cache & Rate Limiter  │
                                                └──────────────┬───────────────┘
                                                               │
                                                ┌──────────────▼───────────────┐
                                                │   Qdrant Vector DB (:6333)   │
                                                │   & Optional LLM API         │
                                                └──────────────────────────────┘
```

### Quyết định thiết kế (Design Decisions)
1. **Tách Python FastAPI khỏi PHP:** Tận dụng hệ sinh thái ML/NLP (`numpy`, `scikit-learn`, `rank-bm25`, `qdrant-client`) và tách biệt tài nguyên tính toán; Laravel giao tiếp qua `AiServiceClient` kèm **SQL fallback** khi AI service bảo trì.
2. **Hybrid Search (BM25 + Dense Vector + RRF):** Kết hợp tìm kiếm từ khóa BM25 với dense embedding (TF-IDF + TruncatedSVD, chuẩn hóa dấu tiếng Việt + mở rộng khái niệm ẩm thực) qua **Reciprocal Rank Fusion (RRF)**, lưu trữ trên Qdrant (có in-memory fallback cho CI).
3. **Grounded RAG chống Hallucination:** Phân tích ràng buộc cứng (ngân sách, dị ứng hải sản/đậu phộng/sữa/trứng/gluten, chế độ ăn vegan/halal/ít dầu mỡ), lọc ứng viên trước khi sinh câu trả lời, bắt buộc trích dẫn `[ID:<id>]`, và từ chối trả lời với câu hỏi ngoài thực đơn hoặc không có món phù hợp.
4. **Production Guardrails:** Tích hợp **TTL Cache** (giảm độ trễ & chi phí LLM), **Sliding-Window Rate Limiter** (`429 Too Many Requests`), và structured logging.

### Kết quả đo lường (Evaluation Benchmarks)
Chạy bằng `python ai-service/eval/run_eval.py`:

#### 1. Tìm kiếm món ăn (15 truy vấn ngữ nghĩa & từ khóa, K=5)
| Phương pháp | Precision@5 | Recall@5 | MRR | NDCG@5 |
| :--- | :---: | :---: | :---: | :---: |
| Keyword Baseline | 0.3467 | 0.9389 | 1.0000 | 0.9436 |
| BM25 | 0.3733 | 0.9833 | 1.0000 | 0.9866 |
| Dense Vector | 0.3867 | 1.0000 | 1.0000 | 0.9978 |
| **Hybrid (BM25 + Vector RRF)** | **0.3867** | **1.0000** | **1.0000** | **0.9967** |

#### 2. RAG Chatbot tư vấn món (Bộ eval 50 câu hỏi ràng buộc & ngoài luồng)
*   **Answer Accuracy (thỏa mãn ngân sách, dị ứng, chế độ ăn, từ chối đúng):** `96.0%` (48/50)
*   **Hallucination Rate:** `0.0%`
*   **Citation Validity Rate:** `100.0%`

#### 3. Gợi ý cá nhân hóa (Leave-One-Out trên lịch sử đơn, K=5)
| Mô hình | HitRate@5 | MRR@5 |
| :--- | :---: | :---: |
| Popularity Baseline | 0.2000 | 0.0700 |
| **Item-Item Collaborative Filtering** | **0.5000** (+150%) | **0.1983** (+183%) |

## 🐳 Chạy toàn bộ hệ thống bằng Docker Compose

```bash
docker compose up --build
```
- **Laravel App:** `http://localhost:8000`
- **FastAPI AI Service (Swagger):** `http://localhost:8001/docs`
- **Qdrant Dashboard:** `http://localhost:6333/dashboard`

## ⚙️ Hướng dẫn cài đặt (Local)

1. **Clone repository:**
   ```bash
   git clone <repo-url>
   cd FoodHUB
   ```

2. **Cài đặt thư viện:**
   ```bash
   composer install
   npm install
   ```

3. **Cấu hình môi trường:**
   Tạo file `.env` từ file mẫu và thiết lập kết nối MySQL của bạn:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Chạy Migration & Seeder (Tạo dữ liệu mẫu):**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Liên kết thư mục Storage (Để hiển thị ảnh upload):**
   ```bash
   php artisan storage:link
   ```

6. **Chạy ứng dụng:**
   ```bash
   php artisan serve
   ```
   Mở trình duyệt tại: `http://localhost:8000`

7. **Chạy kiểm thử (Tests):**
   ```bash
   php artisan test
   ```

### Tài khoản mẫu (sau khi chạy `--seed`)
*   **Admin:** `admin@foodhub.vn` / `password`
*   **Shop:** `hoa.tran@gmail.com` / `password`
*   **Customer:** `an.nguyen@gmail.com` / `password`

## 👥 Phân công công việc (Team 3 người)

*   **Thành viên 1 (Frontend & UX):** Cấu hình Layout Blade, Authentication UI, Trang chủ, Trang chi tiết Shop. Giỏ hàng và Checkout UI.
*   **Thành viên 2 (Vendor & Product):** Database Schema, CRUD Sản phẩm, Quản lý đơn hàng (phía Shop), Tính năng Voucher, Cài đặt thông tin Shop.
*   **Thành viên 3 (Customer & Admin):** Quản lý Giỏ hàng (Backend), Lịch sử đơn hàng, Tính năng Đánh giá, Yêu thích. Dashboard Admin, Xuất CSV, Kiểm duyệt Shop.

---
*Dự án kết thúc môn học - Nhóm phát triển FoodHUB*
