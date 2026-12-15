@extends('layouts.app')

@section('title', 'FoodHUB - Giao đồ ăn tận nơi')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        /* Lucian UX/UI Prompt #429 · MIT License (c) 2026 Seokwoooo */
        :root {
            --u429-surface: #FFFFFF;
            --u429-surface-2: #F5F3EF;
            --u429-surface-3: #EAE7E1;
            --u429-ink: #16151B;
            --u429-ink-2: #57535F;
            --u429-ink-3: #8E8A97;
            --u429-line: rgba(22, 21, 27, .09);
            --u429-line-2: rgba(22, 21, 27, .17);
            --u429-accent: #f43f26;
            --u429-accent-soft: rgba(244, 63, 38, .12);
            --u429-shadow-strong: rgba(40, 30, 80, .25);
            --u429-ease: cubic-bezier(.2, .8, .2, 1);
        }
        :root[data-bs-theme="dark"],
        :root[data-theme="dark"] {
            --u429-surface: #13141C;
            --u429-surface-2: #1A1B25;
            --u429-surface-3: #252632;
            --u429-ink: #F4F0E8;
            --u429-ink-2: rgba(244, 240, 232, .68);
            --u429-ink-3: rgba(244, 240, 232, .42);
            --u429-line: rgba(255, 255, 255, .08);
            --u429-line-2: rgba(255, 255, 255, .16);
            --u429-accent: #ff6b4a;
            --u429-accent-soft: rgba(255, 107, 74, .16);
            --u429-shadow-strong: rgba(0, 0, 0, .72);
        }
        .u429 { position: relative; width: 100%; text-align: left; }
        .u429-kb {
            flex: none;
            height: 24px;
            padding: 0 7px;
            border-radius: 7px;
            display: grid;
            place-items: center;
            background: var(--u429-surface-2);
            box-shadow: inset 0 0 0 1px var(--u429-line);
            font: inherit;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--u429-ink-3);
        }
        .u429-dd {
            position: absolute;
            left: 0;
            right: 0;
            top: calc(100% + 8px);
            padding: 6px;
            border-radius: 16px;
            background: var(--u429-surface);
            box-shadow: 0 0 0 1px var(--u429-line-2), 0 22px 44px -18px var(--u429-shadow-strong);
            transform-origin: 50% 0;
            opacity: 0;
            transform: translateY(-8px) scale(.96);
            visibility: hidden;
            z-index: 1060;
            transition: opacity .16s var(--u429-ease), transform .2s var(--u429-ease), visibility 0s linear .2s;
        }
        .u429.is-open .u429-dd {
            opacity: 1;
            transform: none;
            visibility: visible;
            transition: opacity .18s var(--u429-ease), transform .5s cubic-bezier(.3, 1.4, .5, 1), visibility 0s;
        }
        .u429-pill {
            position: absolute;
            left: 6px;
            right: 6px;
            top: 6px;
            height: 40px;
            border-radius: 10px;
            background: color-mix(in srgb, var(--u429-ink) 7%, transparent);
            transform: translateY(var(--py, 0px));
            opacity: var(--po, 0);
            pointer-events: none;
            transition: transform .45s cubic-bezier(.3, 1.5, .5, 1), opacity .15s;
        }
        .u429-lb { position: relative; }
        .u429-o {
            position: relative;
            display: flex;
            align-items: center;
            gap: 11px;
            height: 40px;
            padding: 0 10px;
            border-radius: 10px;
            cursor: pointer;
            color: var(--u429-ink-2);
        }
        .u429.is-open .u429-o {
            animation: u429-row .45s cubic-bezier(.3, 1.4, .5, 1) both;
            animation-delay: calc(var(--i, 0) * 35ms);
        }
        @keyframes u429-row { from { opacity: 0; transform: translateY(-6px); } }
        .u429-o[aria-selected="true"] { color: var(--u429-ink); }
        .u429-ic {
            flex: none;
            width: 26px;
            height: 26px;
            border-radius: 8px;
            display: grid;
            place-items: center;
            background: var(--u429-surface-2);
            color: var(--u429-ink-2);
        }
        .u429-ic svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.9; stroke-linecap: round; stroke-linejoin: round; }
        .u429-ic.is-av { border-radius: 50%; background: var(--u429-accent-soft); color: var(--u429-accent); font-size: 11px; font-weight: 700; }
        .u429-t { flex: 1; min-width: 0; font-size: 13.5px; font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .u429-t mark { background: none; color: var(--u429-accent); font-weight: 700; padding: 0; }
        .u429-m { flex: none; font-size: 11.5px; color: var(--u429-ink-3); }
        .u429-en {
            flex: none;
            width: 20px;
            height: 20px;
            border-radius: 6px;
            display: grid;
            place-items: center;
            box-shadow: inset 0 0 0 1px var(--u429-line-2);
            font-size: 11px;
            color: var(--u429-ink-3);
            opacity: 0;
            transform: scale(.6);
            transition: opacity .15s, transform .35s cubic-bezier(.34, 1.7, .5, 1);
        }
        .u429-o[aria-selected="true"] .u429-en { opacity: 1; transform: none; }
        .u429-no { padding: 10px 12px; font-size: 13px; color: var(--u429-ink-3); }
        .u429-live { position: absolute; width: 1px; height: 1px; overflow: hidden; clip-path: inset(50%); white-space: nowrap; }
        @media (prefers-reduced-motion: reduce) {
            .u429, .u429 * { animation-duration: .001ms !important; transition-duration: .001ms !important; }
        }
        .home-cat-sidebar {
            position: sticky;
            top: 84px;
            background: var(--surface-bg, #ffffff);
            border: 1px solid var(--border-crisp, #e2e8f0);
            border-radius: 20px;
            padding: 16px;
            box-shadow: var(--shadow-crisp);
        }
        .home-cat-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            max-height: calc(100vh - 180px);
            overflow-y: auto;
            padding-right: 2px;
        }
        .home-cat-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 10px;
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-strong, #0f172a);
            font-size: 13.5px;
            font-weight: 600;
            transition: background-color .18s ease, color .18s ease, transform .18s ease;
        }
        .home-cat-link:hover {
            background: var(--brand-light, #fff3f1);
            color: var(--brand-color, #f43f26);
            transform: translateX(2px);
        }
        .home-cat-link.active {
            background: var(--brand-color, #f43f26);
            color: #ffffff;
        }
        .home-cat-link .home-cat-ic {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            display: grid;
            place-items: center;
            flex: none;
            background: var(--surface-subtle, #f8fafc);
            color: var(--brand-color, #f43f26);
            font-size: 14px;
        }
        .home-cat-link.active .home-cat-ic {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }
        @media (max-width: 991.98px) {
            .home-cat-sidebar { position: static; }
            .home-cat-list {
                flex-direction: row;
                flex-wrap: nowrap;
                overflow-x: auto;
                max-height: none;
                padding-bottom: 4px;
            }
            .home-cat-link { flex: none; white-space: nowrap; }
        }
    </style>
@endsection

@section('content')
<div class="container py-4">
    
    <div class="home-banner mb-5 text-center">
        <h1 class="fw-bold text-brand mb-2">Hôm nay bạn muốn ăn gì?</h1>
        <p class="text-muted mb-4 fs-5">Khám phá hàng ngàn món ngon giao tận nơi</p>
        
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="u429" id="homeSearchU429">
                    <form action="{{ route('home') }}" method="GET" class="search-box d-flex align-items-center gap-2" id="homeSearchForm">
                        @if(request('category'))
                            <input type="hidden" name="category" value="{{ request('category') }}">
                        @endif
                        <i class="fas fa-search search-leading-icon"></i>
                        <input
                            type="text"
                            name="search"
                            id="homeSearchInput"
                            value="{{ request('search') }}"
                            class="form-control"
                            role="combobox"
                            aria-expanded="false"
                            aria-autocomplete="list"
                            autocomplete="off"
                            spellcheck="false"
                            placeholder="Tìm quán ăn hoặc mô tả món (VD: món nóng cay ngày mưa)..."
                        >
                        <kbd class="u429-kb d-none d-md-grid" aria-hidden="true"></kbd>
                        <button type="button" class="btn btn-ai-search" id="aiSemanticSearchBtn" title="Tìm món bằng AI">
                            <i class="fas fa-wand-magic-sparkles"></i>
                            <span class="d-none d-sm-inline ms-1">Tìm AI</span>
                        </button>
                        <button class="btn btn-brand search-submit-btn" type="submit">Tìm</button>
                    </form>
                    <div class="u429-dd"><i class="u429-pill" aria-hidden="true"></i><div class="u429-lb" role="listbox"></div></div>
                    <p class="u429-live" role="status"></p>
                </div>
                <div class="search-quick-chips mt-3">
                    <span class="text-muted small me-1">Gợi ý AI:</span>
                    <button type="button" class="quick-ai-chip" data-query="món nóng, cay, ít dầu mỡ cho ngày mưa">🌧 Ngày mưa nóng cay</button>
                    <button type="button" class="quick-ai-chip" data-query="món chay thanh đạm dưới 40k">🥗 Món chay &lt; 40k</button>
                    <button type="button" class="quick-ai-chip" data-query="trà sữa giải nhiệt ngày nắng">🥤 Giải nhiệt</button>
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

    <div class="row g-4 align-items-start">
        <aside class="col-lg-3">
            <div class="home-cat-sidebar">
                <h5 class="fw-bold mb-3">Khám phá danh mục</h5>
                <div class="home-cat-list">
                    <a href="{{ route('home', ['search' => request('search')]) }}" class="home-cat-link {{ !request('category') ? 'active' : '' }}">
                        <span class="home-cat-ic"><i class="fas fa-th-large"></i></span>
                        <span>Tất cả</span>
                    </a>
                    @if(isset($categories))
                        @foreach($categories as $category)
                            @php $faIcon = $iconMap[$category->icon] ?? 'fas fa-utensils'; @endphp
                            <a href="{{ route('home', ['category' => $category->id, 'search' => request('search')]) }}" class="home-cat-link {{ request('category') == $category->id ? 'active' : '' }}">
                                <span class="home-cat-ic"><i class="{{ $faIcon }}"></i></span>
                                <span class="text-truncate">{{ $category->name }}</span>
                            </a>
                        @endforeach
                    @endif
                </div>
            </div>
        </aside>

        <div class="col-lg-9">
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
                <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-4 mb-5">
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
                    {{ $shops->appends(request()->query())->links() }}
                </div>
            @else
                <div class="text-center py-5 my-5">
                    <i class="fas fa-search-minus fa-4x text-muted opacity-25 mb-3"></i>
                    <h5 class="text-muted fw-normal">Không tìm thấy quán ăn phù hợp</h5>
                    <a href="{{ route('home') }}" class="btn btn-outline-brand rounded-pill mt-3 px-4">Xóa bộ lọc</a>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Lucian #429 Search Combobox
            (function () {
                const root = document.getElementById('homeSearchU429');
                if (!root) return;
                const input = root.querySelector('#homeSearchInput');
                const kbd = root.querySelector('.u429-kb');
                const pill = root.querySelector('.u429-pill');
                const lb = root.querySelector('.u429-lb');
                const live = root.querySelector('.u429-live');
                const dd = root.querySelector('.u429-dd');
                const mac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent || '');
                const uid = 'u429' + Math.random().toString(36).slice(2, 7);
                lb.id = uid + 'lb';
                input.setAttribute('aria-controls', lb.id);
                if (kbd) kbd.textContent = mac ? '⌘K' : 'Ctrl K';

                const DATA = @json($searchSuggestions ?? []);
                const ICONS = {
                    cat: '<path d="M4 6h16M4 12h10M4 18h14"/>',
                    shop: '<path d="M3 9l1.5-5h15L21 9a2.5 2.5 0 0 1-4.5 1.5 2.5 2.5 0 0 1-4.5 0 2.5 2.5 0 0 1-4.5 0A2.5 2.5 0 0 1 3 9Z"/><path d="M5 11.5V20h14v-8.5"/>'
                };
                let list = [], act = -1;

                const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
                const hl = (s, t) => {
                    const i = s.toLowerCase().indexOf(t);
                    return i < 0 ? esc(s) : esc(s.slice(0, i)) + '<mark>' + esc(s.slice(i, i + t.length)) + '</mark>' + esc(s.slice(i + t.length));
                };
                const setOpen = (v) => {
                    root.classList.toggle('is-open', v);
                    input.setAttribute('aria-expanded', v ? 'true' : 'false');
                    if (!v) input.removeAttribute('aria-activedescendant');
                };
                const paint = (jump) => {
                    lb.querySelectorAll('.u429-o').forEach((o, i) => o.setAttribute('aria-selected', i === act ? 'true' : 'false'));
                    if (jump) { pill.style.transition = 'none'; void pill.offsetWidth; }
                    pill.style.setProperty('--py', (Math.max(0, act) * 40) + 'px');
                    pill.style.setProperty('--po', act >= 0 ? 1 : 0);
                    if (jump) { void pill.offsetWidth; pill.style.transition = ''; }
                    if (act >= 0) input.setAttribute('aria-activedescendant', uid + act);
                    else input.removeAttribute('aria-activedescendant');
                };
                const render = () => {
                    const t = input.value.trim().toLowerCase();
                    if (!t) { list = []; setOpen(false); return; }
                    list = DATA
                        .filter((d) => d.title.toLowerCase().includes(t) || (d.meta || '').toLowerCase().includes(t))
                        .sort((a, b) => (a.title.toLowerCase().startsWith(t) ? 0 : 1) - (b.title.toLowerCase().startsWith(t) ? 0 : 1))
                        .slice(0, 5);
                    lb.innerHTML = list.length ? list.map((d, i) => {
                        const ic = d.type === 'shop'
                            ? `<span class="u429-ic is-av" aria-hidden="true">${esc(d.title.charAt(0).toUpperCase())}</span>`
                            : `<span class="u429-ic" aria-hidden="true"><svg viewBox="0 0 24 24">${ICONS.cat}</svg></span>`;
                        return `<div class="u429-o" role="option" id="${uid}${i}" aria-selected="false" style="--i:${i}">${ic}<span class="u429-t">${hl(d.title, t)}</span><span class="u429-m">${esc(d.meta || '')}</span><span class="u429-en" aria-hidden="true">↵</span></div>`;
                    }).join('') : '<div class="u429-no">Không có quán/danh mục khớp — nhấn Enter để tìm hoặc "Tìm AI"</div>';

                    const was = root.classList.contains('is-open');
                    setOpen(true);
                    if (!was) Array.from(lb.children).forEach((o) => { o.style.animation = 'none'; void o.offsetWidth; o.style.animation = ''; });
                    act = list.length ? 0 : -1;
                    paint(true);
                    live.textContent = list.length ? `${list.length} gợi ý` : 'Không có gợi ý';
                };
                const choose = (i) => {
                    const d = list[i];
                    if (!d) return;
                    setOpen(false);
                    if (d.url) window.location.href = d.url;
                };

                input.addEventListener('input', render);
                input.addEventListener('click', () => { if (!root.classList.contains('is-open') && input.value.trim()) render(); });
                input.addEventListener('keydown', (e) => {
                    const open = root.classList.contains('is-open');
                    if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && list.length) {
                        e.preventDefault();
                        if (!open) { render(); return; }
                        act = (act + (e.key === 'ArrowDown' ? 1 : -1) + list.length) % list.length;
                        paint(false);
                    } else if (e.key === 'Enter' && open && act >= 0) {
                        e.preventDefault();
                        choose(act);
                    } else if (e.key === 'Escape' && open) {
                        e.preventDefault();
                        e.stopPropagation();
                        setOpen(false);
                    }
                });
                document.addEventListener('keydown', (e) => {
                    if ((e.metaKey || e.ctrlKey) && (e.key === 'k' || e.key === 'K')) {
                        e.preventDefault();
                        input.focus({ preventScroll: true });
                        input.select();
                    }
                });
                dd.addEventListener('mousedown', (e) => e.preventDefault());
                lb.addEventListener('pointermove', (e) => {
                    const o = e.target.closest('.u429-o');
                    if (!o) return;
                    const i = Array.prototype.indexOf.call(lb.children, o);
                    if (i !== act) { act = i; paint(false); }
                });
                lb.addEventListener('click', (e) => {
                    const o = e.target.closest('.u429-o');
                    if (o) choose(Array.prototype.indexOf.call(lb.children, o));
                });
                root.addEventListener('focusout', (e) => {
                    if (e.relatedTarget && !root.contains(e.relatedTarget)) setOpen(false);
                });
            })();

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
                        ? hits.map(h => renderDishCard(h, 'Gợi ý AI')).join('')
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