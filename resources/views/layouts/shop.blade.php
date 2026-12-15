<!DOCTYPE html>
<html lang="vi" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Shop Dashboard') - FoodHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/shop.css') }}">
    <style>
        :root {
            --ux-surface: #FFFFFF;
            --ux-surface-2: #F5F3EF;
            --ux-ink: #16151B;
            --ux-ink-2: #57535F;
            --ux-ink-3: #8E8A97;
            --ux-line: rgba(22,21,27,.09);
            --ux-line-2: rgba(22,21,27,.17);
            --ux-accent: #f97316;
            --ux-accent-ink: #FFFFFF;
            --ux-shadow: rgba(40,30,80,.10);
            --ux-shadow-strong: rgba(40,30,80,.24);
            --ux-ease: cubic-bezier(.2,.8,.2,1);
            --ux-spring: cubic-bezier(.34,1.45,.64,1);
        }
        html, body {
            height: auto !important;
            min-height: 100vh;
            background: #F4F2EE !important;
        }
        .shop-container {
            display: flex !important;
            min-height: 100vh !important;
            height: auto !important;
            overflow: visible !important;
            align-items: stretch;
        }
        .u417-wrap {
            --ux-surface: #FFFFFF;
            --ux-surface-2: #F5F3EF;
            --ux-ink: #16151B;
            --ux-ink-2: #57535F;
            --ux-ink-3: #8E8A97;
            --ux-line: rgba(22,21,27,.09);
            --ux-line-2: rgba(22,21,27,.17);
            --ux-accent: #f97316;
            --ux-accent-ink: #FFFFFF;
            --ux-shadow: rgba(40,30,80,.10);
            --ux-shadow-strong: rgba(40,30,80,.24);
            position: sticky;
            top: 0;
            height: 100vh;
            padding: 14px 0 14px 14px;
            flex-shrink: 0;
            z-index: 100;
        }
        .u417-sb {
            position: relative;
            width: 244px;
            height: 100%;
            display: flex;
            flex-direction: column;
            padding: 14px 10px;
            border-radius: 22px;
            background: var(--ux-surface);
            box-shadow: 0 0 0 1px var(--ux-line), 0 1px 2px var(--ux-shadow), 0 20px 40px -24px var(--ux-shadow-strong);
            transition: width .55s cubic-bezier(.3,1.3,.45,1);
        }
        .u417-wrap.is-rail .u417-sb {
            width: 68px;
        }
        .u417-hd {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 40px;
            padding-left: 8px;
            margin-bottom: 12px;
            flex-shrink: 0;
        }
        .u417-mk {
            display: grid;
            place-items: center;
            width: 32px;
            height: 32px;
            flex: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #f97316, #ef4444);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.22), 0 4px 10px rgba(249,115,22,.25);
        }
        .u417-mk svg {
            width: 17px;
            height: 17px;
            fill: none;
            stroke: #fff;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .u417-lb {
            white-space: nowrap;
            overflow: hidden;
            transition: opacity .28s var(--ux-ease) .1s, transform .4s var(--ux-ease) .08s;
        }
        .u417-wrap.is-rail .u417-lb {
            opacity: 0;
            transform: translateX(-8px);
            pointer-events: none;
            transition: opacity .14s, transform .22s;
        }
        .u417-hd b {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: -.03em;
            color: var(--ux-ink);
        }
        .u417-hd b span {
            color: var(--ux-accent);
        }
        .u417-nav {
            position: relative;
            margin: 0;
            padding: 0;
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }
        .u417-pl {
            position: absolute;
            left: 0;
            right: 0;
            top: 0;
            height: 42px;
            border-radius: 12px;
            background: var(--ux-surface-2);
            box-shadow: inset 0 0 0 1px var(--ux-line);
            transform: translateY(var(--py, 0px));
            transition: transform .5s cubic-bezier(.3,1.45,.5,1);
            pointer-events: none;
        }
        .u417-it {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 42px;
            padding: 0 10px 0 14px;
            border-radius: 12px;
            color: var(--ux-ink-3);
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            transition: color .2s;
            cursor: pointer;
        }
        .u417-it:hover {
            color: var(--ux-ink);
        }
        .u417-it[aria-current="page"] {
            color: var(--ux-ink);
        }
        .u417-it svg {
            width: 19px;
            height: 19px;
            flex: none;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.7;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .4s var(--ux-spring), color .2s;
        }
        .u417-it[aria-current="page"] svg {
            color: var(--ux-accent);
        }
        .u417-it:active svg {
            transform: scale(.86);
        }
        .u417-it .u417-lb {
            flex: 1;
        }
        .u417-it:focus-visible,
        .u417-tg:focus-visible {
            outline: 2px solid var(--ux-accent);
            outline-offset: 2px;
        }
        .u417-tg {
            position: absolute;
            right: -12px;
            top: 22px;
            z-index: 2;
            display: grid;
            place-items: center;
            width: 24px;
            height: 24px;
            border: 0;
            border-radius: 50%;
            background: var(--ux-surface);
            box-shadow: 0 0 0 1px var(--ux-line-2), 0 2px 6px -2px var(--ux-shadow-strong);
            color: var(--ux-ink-2);
            cursor: pointer;
            transition: transform .45s cubic-bezier(.3,1.6,.5,1), color .2s;
        }
        .u417-tg:hover {
            color: var(--ux-ink);
            transform: scale(1.12);
        }
        .u417-tg svg {
            width: 12px;
            height: 12px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
            transition: transform .5s cubic-bezier(.3,1.6,.5,1);
        }
        .u417-wrap.is-rail .u417-tg svg {
            transform: rotate(180deg);
        }
        .u417-ft {
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid var(--ux-line);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .u417-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 5px;
            overflow: hidden;
        }
        .u417-av {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, #f97316, #ea580c);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 0.9rem;
            flex: none;
        }
        .u417-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            height: 38px;
            padding: 0 12px;
            border-radius: 11px;
            background: rgba(239,68,68,.08);
            border: 1px solid rgba(239,68,68,.2);
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .18s ease, color .18s ease;
        }
        .u417-logout:hover {
            background: rgba(239,68,68,.15);
        }
        .u417-wrap.is-rail .u417-logout {
            padding: 0;
        }
        .u417-wrap.is-rail .u417-logout .u417-lb {
            display: none;
        }
        .shop-main {
            margin-left: 0 !important;
            flex: 1;
            min-width: 0;
            height: auto !important;
            min-height: 100vh;
            overflow-x: hidden;
        }
        .shop-header {
            background: transparent !important;
            border-bottom: 0 !important;
            box-shadow: none !important;
            padding: 24px 28px 8px !important;
        }
        .shop-content {
            padding: 16px 28px 28px !important;
            overflow-y: visible !important;
        }
        @media (max-width: 1199.98px) {
            .u417-wrap {
                width: 82px;
                padding: 12px 0 12px 12px;
            }
            .u417-wrap:not(.is-rail) .u417-sb {
                position: fixed;
                left: 12px;
                top: 12px;
                bottom: 12px;
                height: auto;
                z-index: 1050;
                box-shadow: 0 0 0 1px var(--ux-line), 0 24px 48px -12px rgba(15, 23, 42, 0.28);
            }
            .shop-header { padding: 18px 20px 8px !important; }
            .shop-content { padding: 14px 20px 24px !important; }
        }
        @media (prefers-reduced-motion: reduce) {
            .u417-sb, .u417-pl, .u417-lb, .u417-tg svg, *, *::before, *::after {
                transition-duration: 0.001ms !important;
                animation-duration: 0.001ms !important;
            }
        }
    </style>
</head>
<body>
    @php
        $shopDisplayName = Auth::user()->customer->full_name ?? (Auth::user()->shop->name ?? Auth::user()->email);
    @endphp
    <div class="shop-container">
        <div class="u417-wrap" id="shopSidebarWrap">
            <aside class="u417-sb" id="shopSidebar" aria-label="Điều hướng cửa hàng">
                <div class="u417-hd">
                    <span class="u417-mk" aria-hidden="true">
                        <svg viewBox="0 0 17 17">
                            <path d="M3.7 10.8a4.8 4.8 0 0 1 9.6 0"/>
                            <path d="M2.2 13.8h12.6"/>
                        </svg>
                    </span>
                    <b class="u417-lb">FoodHub<span>Shop</span></b>
                </div>

                <ul class="u417-nav" id="shopSidebarNav">
                    <li class="u417-pl" id="shopNavPill" aria-hidden="true"></li>
                    <li>
                        <a class="u417-it" href="{{ route('shop.dashboard') }}" @if(request()->routeIs('shop.dashboard')) aria-current="page" @endif title="Tổng quan">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3 8.2 9 3.2l6 5V15h-3.8v-3.8H6.8V15H3z"/></svg>
                            <span class="u417-lb">Tổng quan</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('shop.orders.index') }}" @if(request()->routeIs('shop.orders.*')) aria-current="page" @endif title="Đơn hàng">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M4.2 2.8h9.6v12.4l-1.6-1.1-1.6 1.1-1.6-1.1-1.6 1.1-1.6-1.1-1.6 1.1z"/><path d="M6.6 6.5h4.8M6.6 9.5h4.8"/></svg>
                            <span class="u417-lb">Đơn hàng</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('shop.products.index') }}" @if(request()->routeIs('shop.products.*')) aria-current="page" @endif title="Sản phẩm">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M4.5 6.2h9l-.9 8.6H5.4L4.5 6.2Z"/><path d="M6.8 6.2V4.8a2.2 2.2 0 0 1 4.4 0v1.4"/></svg>
                            <span class="u417-lb">Sản phẩm</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('shop.revenue') }}" @if(request()->routeIs('shop.revenue')) aria-current="page" @endif title="Doanh thu">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M3.2 14.5h11.6"/><path d="M4.5 11.2 7.8 8l2.5 2.2 3.5-4.4"/></svg>
                            <span class="u417-lb">Doanh thu</span>
                        </a>
                    </li>
                    <li>
                        <a class="u417-it" href="{{ route('shop.settings') }}" @if(request()->routeIs('shop.settings')) aria-current="page" @endif title="Cài đặt">
                            <svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="9" r="2.3"/><path d="M9 2.6v1.8M9 13.6v1.8M2.6 9h1.8M13.6 9h1.8M4.5 4.5l1.3 1.3M12.2 12.2l1.3 1.3M4.5 13.5l1.3-1.3M12.2 5.8l1.3-1.3"/></svg>
                            <span class="u417-lb">Cài đặt</span>
                        </a>
                    </li>
                </ul>

                <button class="u417-tg" id="shopSidebarToggle" type="button" aria-expanded="true" aria-controls="shopSidebar" aria-label="Thu gọn thanh điều hướng">
                    <svg viewBox="0 0 12 12" aria-hidden="true"><path d="M7.5 2.5 4 6l3.5 3.5"/></svg>
                </button>

                <div class="u417-ft">
                    <div class="u417-user">
                        <div class="u417-av">{{ strtoupper(substr($shopDisplayName, 0, 1)) }}</div>
                        <div class="u417-lb" style="min-width:0;">
                            <div style="font-weight:700;font-size:13px;color:var(--ux-ink);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $shopDisplayName }}</div>
                            <div style="font-size:11.5px;color:var(--ux-ink-3);text-transform:uppercase;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Auth::user()->role ?? 'shop' }}</div>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="u417-logout" title="Đăng xuất">
                            <svg viewBox="0 0 18 18" style="width:16px;height:16px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none;" aria-hidden="true">
                                <path d="M7 15H4.2a1.2 1.2 0 0 1-1.2-1.2V4.2A1.2 1.2 0 0 1 4.2 3H7"/><path d="M11.5 12.5 15 9l-3.5-3.5M15 9H7"/>
                            </svg>
                            <span class="u417-lb">Đăng xuất</span>
                        </button>
                    </form>
                </div>
            </aside>
        </div>

        <!-- Main Area -->
        <main class="shop-main">
            <header class="shop-header">
                <div class="header-title d-flex align-items-center gap-3">
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>
            </header>

            <div class="shop-content">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const sbWrap = document.getElementById('shopSidebarWrap');
            const sbToggle = document.getElementById('shopSidebarToggle');
            const sbPill = document.getElementById('shopNavPill');
            const sbItems = Array.from(document.querySelectorAll('#shopSidebarNav .u417-it'));

            if (sbWrap && sbToggle && sbPill && sbItems.length) {
                const activeItem = sbItems.find(a => a.getAttribute('aria-current') === 'page') || sbItems[0];

                function positionPill(animate) {
                    if (!animate) sbPill.style.transition = 'none';
                    sbPill.style.setProperty('--py', activeItem.parentNode.offsetTop + 'px');
                    if (!animate) {
                        void sbPill.offsetWidth;
                        sbPill.style.transition = '';
                    }
                }

                function setRail(isRail, persist) {
                    sbWrap.classList.toggle('is-rail', isRail);
                    sbToggle.setAttribute('aria-expanded', String(!isRail));
                    sbToggle.setAttribute('aria-label', isRail ? 'Mở rộng thanh điều hướng' : 'Thu gọn thanh điều hướng');
                    if (persist) {
                        try { localStorage.setItem('foodhub_shop_rail', isRail ? '1' : '0'); } catch (_) {}
                    }
                }

                let savedRail = null;
                try { savedRail = localStorage.getItem('foodhub_shop_rail'); } catch (_) {}
                if (savedRail === '1' || (savedRail === null && window.innerWidth < 1200)) {
                    setRail(true, false);
                }

                positionPill(false);

                sbToggle.addEventListener('click', function () {
                    setRail(!sbWrap.classList.contains('is-rail'), true);
                });

                sbItems.forEach(function (item, idx) {
                    item.addEventListener('keydown', function (e) {
                        const targetIdx = e.key === 'ArrowDown' ? idx + 1 : e.key === 'ArrowUp' ? idx - 1 : null;
                        if (targetIdx === null || !sbItems[targetIdx]) return;
                        e.preventDefault();
                        sbItems[targetIdx].focus();
                    });
                });

                window.addEventListener('resize', function () {
                    positionPill(false);
                });
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
