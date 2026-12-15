@extends('layouts.app')

@section('title', 'FoodHUB - Giao đồ ăn tận nơi')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endsection

@section('content')
<div class="container py-4">
    
    <div class="home-banner mb-5 text-center">
        <h1 class="fw-bold text-brand mb-2">Hôm nay bạn muốn ăn gì?</h1>
        <p class="text-muted mb-4 fs-5">Khám phá hàng ngàn món ngon giao tận nơi</p>
        
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <form action="{{ route('home') }}" method="GET" class="search-box d-flex align-items-center gap-2" id="homeSearchForm">
                    @if(request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    <i class="fas fa-search search-leading-icon"></i>
                    <input type="text" name="search" id="homeSearchInput" value="{{ request('search') }}" class="form-control" placeholder="Tìm quán ăn hoặc mô tả món (VD: món nóng cay ngày mưa)...">
                    <button type="button" class="btn btn-ai-search" id="aiSemanticSearchBtn" title="Tìm món bằng AI">
                        <i class="fas fa-wand-magic-sparkles"></i>
                        <span class="d-none d-sm-inline ms-1">Tìm AI</span>
                    </button>
                    <button class="btn btn-brand search-submit-btn" type="submit">Tìm</button>
                </form>
                <div class="search-quick-chips mt-3">
                    <span class="text-muted small me-1">Gợi ý AI:</span>
                    <button type="button" class="quick-ai-chip" data-query="món nóng, cay, ít dầu mỡ cho ngày mưa">🌧 Ngày mưa nóng cay</button>
                    <button type="button" class="quick-ai-chip" data-query="món chay thanh đạm dưới 40k">🥗 Món chay &lt; 40k</button>
                    <button type="button" class="quick-ai-chip" data-query="trà sữa giải nhiệt ngày nắng">🧋 Giải nhiệt</button>
                </div>
            </div>
        </div>
    </div>

    <div id="aiSearchResultsSection" class="mb-5 d-none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0"><i class="fas fa-wand-magic-sparkles text-brand me-2"></i>Kết quả tìm món bằng AI</h4>
            <button type="button" class="btn btn-sm btn-light rounded-pill" id="aiSearchClearBtn">Đóng</button>
        </div>
        <div id="aiSearchGrid" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4"></div>
    </div>

    @auth
    <div id="aiRecommendSection" class="mb-5 d-none">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0"><i class="fas fa-heart text-brand me-2"></i>Gợi ý riêng cho bạn (AI)</h4>
            <span class="badge bg-light text-dark border" id="aiRecommendStrategy"></span>
        </div>
        <div id="aiRecommendGrid" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4"></div>
    </div>
    @endauth

    <div class="category-section-header">
        <h4 class="fw-bold mb-0">Khám phá danh mục</h4>
        <div class="category-nav-controls">
            <button type="button" class="cat-nav-btn" id="catScrollLeft" aria-label="Trượt danh mục sang trái">
                <i class="fas fa-chevron-left"></i>
            </button>
            <button type="button" class="cat-nav-btn" id="catScrollRight" aria-label="Trượt danh mục sang phải">
                <i class="fas fa-chevron-right"></i>
            </button>
        </div>
    </div>
    
    <div class="category-wrapper mb-5" id="categorySlider">
        <a href="{{ route('home', ['search' => request('search')]) }}" class="category-item {{ !request('category') ? 'active' : '' }}">
            <div class="category-icon-box">
                <i class="fas fa-th-large"></i>
            </div>
            <span>Tất cả</span>
        </a>

        @if(isset($categories))
            @php
                $iconMap = [
                    'icons/trasua.png' => 'fas fa-mug-hot',
                    'icons/doanvat.png' => 'fas fa-cookie-bite',
                    'icons/fastfood.png' => 'fas fa-hamburger',
                    'icons/com.png' => 'fas fa-box',
                    'icons/banhmi.png' => 'fas fa-hotdog',
                    'icons/trangmieng.png' => 'fas fa-ice-cream',
                    'icons/bunpho.png' => 'fas fa-bowl-rice',
                    'icons/pizza.png' => 'fas fa-pizza-slice',
                    'icons/cafe.png' => 'fas fa-coffee',
                    'icons/haisan.png' => 'fas fa-fish',
                    'icons/comtam.png' => 'fas fa-utensils',
                    'icons/chay.png' => 'fas fa-leaf',
                    'icons/nuocep.png' => 'fas fa-glass-martini-alt',
                    'icons/mi.png' => 'fas fa-bacon',
                    'icons/banhngot.png' => 'fas fa-birthday-cake',
                    'icons/nuong.png' => 'fas fa-fire',
                    'icons/garan.png' => 'fas fa-drumstick-bite',
                    'icons/salad.png' => 'fas fa-carrot',
                ];
            @endphp
            @foreach($categories as $category)
            <a href="{{ route('home', ['category' => $category->id, 'search' => request('search')]) }}" class="category-item {{ request('category') == $category->id ? 'active' : '' }}">
                <div class="category-icon-box">
                    @php
                        $faIcon = $iconMap[$category->icon] ?? 'fas fa-utensils';
                    @endphp
                    <i class="{{ $faIcon }}"></i>
                </div>
                <span>{{ $category->name }}</span>
            </a>
            @endforeach
        @endif
    </div>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <h4 class="fw-bold mb-0">
                @if(request('search'))
                    Kết quả cho: <span class="text-brand">"{{ request('search') }}"</span>
                @elseif(!empty($areaFilterActive) && !empty($activeArea))
                    Quán ngon tại <span class="text-brand">{{ $activeArea }}</span>
                @else
                    Quán ngon gần bạn
                @endif
            </h4>

            @auth
                @if(!empty($savedArea))
                    @if(!empty($areaFilterActive))
                        <a href="{{ route('home', array_filter(['search' => request('search'), 'category' => request('category')])) }}"
                           class="btn btn-sm btn-brand rounded-pill px-3">
                            <i class="fas fa-location-dot me-1"></i> Khu vực của bạn: {{ $savedArea }} <i class="fas fa-times ms-1"></i>
                        </a>
                    @else
                        <a href="{{ route('home', array_filter(['search' => request('search'), 'category' => request('category'), 'my_area' => 1])) }}"
                           class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="fas fa-location-dot me-1"></i> Lọc theo khu vực của bạn ({{ $savedArea }})
                        </a>
                    @endif
                @else
                    <a href="{{ route('profile') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                        <i class="fas fa-location-dot me-1"></i> Thêm địa chỉ để lọc quán gần bạn
                    </a>
                @endif
            @endauth
        </div>
        <a href="{{ route('home') }}" class="text-brand text-decoration-none fw-semibold">Xem tất cả <i class="fas fa-angle-right ms-1"></i></a>
    </div>

    @if(isset($shops) && $shops->count() > 0)
        <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4 mb-5">
            @foreach($shops as $shop)
            <div class="col">
                <a href="{{ route('shop.show', $shop->id) }}" class="text-decoration-none text-dark">
                    <div class="card shop-card h-100">
                        <div class="position-relative">
                            @php
                                $coverImg = $shop->details->cover_image ?? null;
                                $imgUrl = 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=400&q=80';
                                if ($coverImg) {
                                    $imgUrl = str_starts_with($coverImg, 'http') ? $coverImg : asset('storage/' . preg_replace('/^\/?(storage\/)?/', '', $coverImg));
                                }
                            @endphp
                            <img src="{{ $imgUrl }}" class="card-img-top" alt="{{ $shop->name }}" style="height: 200px; object-fit: cover;">
                            
                            <div class="badge-rating">
                                <i class="fas fa-star me-1"></i> {{ $shop->rating ?? '4.8' }}
                            </div>
                            
                            <div class="badge-promo">
                                Giảm 20%
                            </div>
                        </div>
                        <div class="card-body p-3">
                            <h5 class="card-title text-truncate">{{ $shop->name }}</h5>
                            <p class="card-text text-muted small mb-2 text-truncate">
                                {{ $shop->category ? $shop->category->name : 'Nhiều món ngon' }}
                            </p>
                            
                            <hr class="my-2 opacity-10">
                            
                            <div class="shop-info-meta d-flex justify-content-between">
                                <span><i class="fas fa-motorcycle me-1 text-muted"></i> 15-20 Phút</span>
                                <span><i class="fas fa-map-marker-alt me-1 text-muted"></i> 2.5 km</span>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center">
            {{ $shops->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="text-center py-5 my-5">
            <i class="fas fa-search-minus fa-4x text-muted opacity-25 mb-3"></i>
            <h5 class="text-muted fw-normal">Không tìm thấy quán ăn phù hợp</h5>
            <a href="{{ route('home') }}" class="btn btn-outline-brand rounded-pill mt-3 px-4">Xóa bộ lọc</a>
        </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const slider = document.getElementById('categorySlider');
            const leftBtn = document.getElementById('catScrollLeft');
            const rightBtn = document.getElementById('catScrollRight');
            if (!slider) return;

            leftBtn?.addEventListener('click', () => {
                slider.scrollBy({ left: -320, behavior: 'smooth' });
            });

            rightBtn?.addEventListener('click', () => {
                slider.scrollBy({ left: 320, behavior: 'smooth' });
            });

            // AI Semantic Search
            const aiBtn = document.getElementById('aiSemanticSearchBtn');
            const aiInput = document.getElementById('homeSearchInput');
            const aiSec = document.getElementById('aiSearchResultsSection');
            const aiGrid = document.getElementById('aiSearchGrid');
            const aiClear = document.getElementById('aiSearchClearBtn');

            const renderDishCard = (item, badgeText) => {
                const imgSrc = item.image || 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=500&q=80';
                return `
                <div class="col">
                    <a href="/shop/${item.shop_id}" class="text-decoration-none text-dark">
                        <div class="card shop-card h-100 overflow-hidden">
                            <div class="position-relative">
                                <img src="${imgSrc}" class="card-img-top" alt="${item.name}" style="height: 150px; object-fit: cover;">
                                <span class="badge-rating" style="background: rgba(255,255,255,0.95); color: #ff5a36;">
                                    ${Number(item.price).toLocaleString('vi-VN')}₫
                                </span>
                                <span class="badge-promo">${badgeText}</span>
                            </div>
                            <div class="card-body p-3">
                                <h6 class="fw-bold mb-1 text-truncate">${item.name}</h6>
                                <div class="text-muted small text-truncate"><i class="fas fa-store me-1 text-brand"></i>${item.shop_name || 'FoodHUB Shop'}</div>
                            </div>
                        </div>
                    </a>
                </div>
            `;
            };

            aiBtn?.addEventListener('click', async () => {
                const q = (aiInput?.value || '').trim() || 'món nóng, cay, ít dầu mỡ cho ngày mưa';
                if (aiInput && !aiInput.value.trim()) aiInput.value = q;
                runAiSearch(q);
            });

            const runAiSearch = async (q) => {
                aiSec?.classList.remove('d-none');
                aiGrid.innerHTML = '<div class="col-12 d-flex align-items-center gap-3 py-3 text-muted"><div class="uiverse-loader"></div><span>Đang tìm món phù hợp bằng Hybrid AI...</span></div>';
                try {
                    const res = await fetch(`{{ route('ai.search') }}?query=${encodeURIComponent(q)}&top_k=4&mode=hybrid`);
                    const data = await res.json();
                    const hits = data.results || [];
                    aiGrid.innerHTML = hits.length
                        ? hits.map(h => renderDishCard(h, h.matched_reason || data.mode || 'AI')).join('')
                        : '<div class="col-12 text-muted">Không tìm thấy món phù hợp.</div>';
                } catch {
                    aiGrid.innerHTML = '<div class="col-12 text-danger">Không thể kết nối AI service.</div>';
                }
            };

            document.querySelectorAll('.quick-ai-chip').forEach(chip => {
                chip.addEventListener('click', () => {
                    const q = chip.dataset.query;
                    if (aiInput) aiInput.value = q;
                    runAiSearch(q);
                });
            });

            aiClear?.addEventListener('click', () => aiSec?.classList.add('d-none'));

            // Personalized AI Recommendations (logged-in user)
            const recSec = document.getElementById('aiRecommendSection');
            const recGrid = document.getElementById('aiRecommendGrid');
            const recStrat = document.getElementById('aiRecommendStrategy');
            if (recSec && recGrid) {
                fetch(`{{ route('ai.recommendations') }}?top_k=4`)
                    .then(r => r.ok ? r.json() : null)
                    .then(data => {
                        if (!data || !data.results || data.results.length === 0) return;
                        recSec.classList.remove('d-none');
                        if (recStrat) recStrat.textContent = data.strategy_used === 'item_cf' ? 'Collaborative Filtering' : 'Phổ biến';
                        recGrid.innerHTML = data.results.map(item => renderDishCard(item, 'Gợi ý AI')).join('');
                    })
                    .catch(() => {});
            }
        });
    </script>
</div>
@endsection