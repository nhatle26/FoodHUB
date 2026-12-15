<nav class="navbar navbar-expand-lg foodhub-navbar sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <i class="fas fa-hamburger me-2 text-brand"></i> Food<span>Hub</span>
        </a>

        <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <div class="d-flex align-items-center gap-3 ms-auto mt-3 mt-lg-0">
                @auth
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('customer.orders.index') }}" class="position-relative text-dark text-decoration-none me-1" title="Đơn hàng của tôi">
                            <i class="fas fa-receipt fs-5"></i>
                        </a>
                    @endif

                    @php
                        $avatarUrl = Auth::user()->customer?->avatar ?? (Auth::user()->shop?->details?->logo ?? null);
                        $displayName = Auth::user()->customer?->full_name ?? (Auth::user()->shop?->name ?? Auth::user()->email);
                    @endphp

                    @once
                        <style>
                            /* Lucian UX/UI Prompt #408 · MIT License (c) 2026 Seokwoooo */
                            :root {
                                --u408-surface: #FFFFFF;
                                --u408-surface-2: #F5F3EF;
                                --u408-ink: #16151B;
                                --u408-ink-2: #57535F;
                                --u408-ink-3: #8E8A97;
                                --u408-line: rgba(22, 21, 27, .09);
                                --u408-accent: #f43f26;
                                --u408-mint: #119C72;
                                --u408-danger: #D93A55;
                                --u408-shadow: rgba(40, 30, 80, .14);
                                --u408-shadow-strong: rgba(40, 30, 80, .3);
                                --u408-ease: cubic-bezier(.2, .8, .2, 1);
                                --u408-spring: cubic-bezier(.34, 1.45, .64, 1);
                            }
                            :root[data-bs-theme="dark"],
                            :root[data-theme="dark"] {
                                --u408-surface: #13141C;
                                --u408-surface-2: #1A1B25;
                                --u408-ink: #F4F0E8;
                                --u408-ink-2: rgba(244, 240, 232, .68);
                                --u408-ink-3: rgba(244, 240, 232, .42);
                                --u408-line: rgba(255, 255, 255, .08);
                                --u408-accent: #ff6b4a;
                                --u408-mint: #7EE8C0;
                                --u408-danger: #FF7D8C;
                                --u408-shadow: rgba(0, 0, 0, .45);
                                --u408-shadow-strong: rgba(0, 0, 0, .72);
                            }
                            .u408 { position: relative; display: inline-flex; align-items: center; }
                            .u408-w { position: relative; display: inline-flex; align-items: center; }
                            .u408-av {
                                position: relative;
                                width: 42px;
                                height: 42px;
                                padding: 0;
                                border: 0;
                                border-radius: 50%;
                                background: #FFE1CC;
                                overflow: hidden;
                                cursor: pointer;
                                box-shadow: 0 0 0 0 transparent;
                                transition: box-shadow .3s, transform .45s var(--u408-spring);
                            }
                            .u408-av:hover { transform: scale(1.05); }
                            .u408-av:active { transform: scale(.94); transition-duration: .3s, .1s; }
                            .u408-av[aria-expanded="true"] {
                                box-shadow: 0 0 0 2.5px var(--u408-surface), 0 0 0 4.5px var(--u408-accent);
                            }
                            .u408-av:focus-visible { outline: 2px solid var(--u408-accent); outline-offset: 3px; }
                            .u408-av img,
                            .u408-av svg { display: block; width: 100%; height: 100%; object-fit: cover; }
                            .u408-dot {
                                position: absolute;
                                right: -1px;
                                bottom: 0;
                                width: 11px;
                                height: 11px;
                                border-radius: 50%;
                                background: var(--u408-mint);
                                box-shadow: 0 0 0 2.5px var(--u408-surface);
                                pointer-events: none;
                            }
                            .u408-m {
                                position: absolute;
                                right: 0;
                                top: calc(100% + 12px);
                                width: 236px;
                                padding: 6px;
                                border-radius: 16px;
                                background: var(--u408-surface);
                                box-shadow: inset 0 0 0 1px var(--u408-line), 0 22px 44px -18px var(--u408-shadow-strong), 0 4px 12px -6px var(--u408-shadow);
                                transform-origin: calc(100% - 21px) -16px;
                                transform: scale(.16);
                                opacity: 0;
                                visibility: hidden;
                                z-index: 1080;
                                transition: transform .28s var(--u408-ease), opacity .2s, visibility 0s .28s;
                            }
                            .u408-m::before {
                                content: "";
                                position: absolute;
                                right: 16px;
                                top: -5px;
                                width: 10px;
                                height: 10px;
                                border-radius: 2px;
                                background: var(--u408-surface);
                                box-shadow: -1px -1px 0 0 var(--u408-line);
                                transform: rotate(45deg);
                            }
                            .u408.is-open .u408-m {
                                transform: none;
                                opacity: 1;
                                visibility: visible;
                                transition: transform .55s var(--u408-spring), opacity .15s, visibility 0s;
                            }
                            .u408-m > * {
                                position: relative;
                                opacity: 0;
                                transform: translateY(-6px);
                                transition: opacity .15s, transform .35s var(--u408-spring);
                            }
                            .u408.is-open .u408-m > * {
                                opacity: 1;
                                transform: none;
                                transition-delay: calc(70ms + var(--i, 0) * 35ms);
                            }
                            .u408-hd { display: flex; flex-direction: column; gap: 2px; padding: 8px 10px 10px; }
                            .u408-hd b { font-size: 14px; font-weight: 650; letter-spacing: -.01em; color: var(--u408-ink); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                            .u408-hd span { font-size: 12px; color: var(--u408-ink-3); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
                            .u408-it {
                                display: flex;
                                align-items: center;
                                gap: 10px;
                                width: 100%;
                                height: 36px;
                                padding: 0 10px;
                                border: 0;
                                border-radius: 10px;
                                background: none;
                                font-size: 13.5px;
                                font-weight: 500;
                                color: var(--u408-ink);
                                text-align: left;
                                text-decoration: none;
                                cursor: pointer;
                            }
                            .u408-it:hover, .u408-it:focus-visible { background: var(--u408-surface-2); color: var(--u408-ink); outline: none; }
                            .u408-it svg { width: 18px; height: 18px; flex: none; fill: none; stroke: var(--u408-ink-2); stroke-width: 1.6; stroke-linecap: round; stroke-linejoin: round; }
                            .u408-it.is-out { color: var(--u408-danger); }
                            .u408-it.is-out svg { stroke: var(--u408-danger); }
                            .u408-it.is-out:hover, .u408-it.is-out:focus-visible { background: color-mix(in srgb, var(--u408-danger) 10%, transparent); color: var(--u408-danger); }
                            .u408-hr { height: 1px; margin: 5px 4px; background: var(--u408-line); }
                            @media (prefers-reduced-motion: reduce) {
                                .u408, .u408 * { transition-duration: .001ms !important; animation-duration: .001ms !important; }
                            }
                        </style>
                    @endonce

                    <div class="u408" data-u408>
                        <div class="u408-w">
                            <button type="button" class="u408-av" aria-label="Mở menu tài khoản" aria-haspopup="menu" aria-expanded="false">
                                @if($avatarUrl)
                                    <img src="{{ asset('storage/' . $avatarUrl) }}" alt="{{ $displayName }}">
                                @else
                                    <svg viewBox="0 0 46 46" aria-hidden="true"><path d="M7 46c1.6-8.6 7.6-13 16-13s14.4 4.4 16 13z" fill="#f43f26"/><path d="M19.6 29h6.8v5.4a3.4 3.4 0 0 1-6.8 0z" fill="#E9B08C"/><circle cx="23" cy="21" r="9" fill="#F6C6A4"/><path d="M13.6 21.6c-.8-7 3.6-11.6 9.6-11.6s10.2 4.4 9.4 11c-3-.6-5.8-2.6-7.4-5.2-2.6 3.2-7 5.2-11.6 5.8z" fill="#2B2238"/><circle cx="19.6" cy="22.6" r="1" fill="#2B2238"/><circle cx="26.4" cy="22.6" r="1" fill="#2B2238"/><path d="M20.8 25.8c1.3 1 3.1 1 4.4 0" fill="none" stroke="#2B2238" stroke-width="1.2" stroke-linecap="round"/><circle cx="17.4" cy="25" r="1.4" fill="#F49B8A" opacity=".55"/><circle cx="28.6" cy="25" r="1.4" fill="#F49B8A" opacity=".55"/></svg>
                                @endif
                            </button>
                            <span class="u408-dot" aria-hidden="true"></span>
                            <div class="u408-m" role="menu" aria-label="Menu tài khoản">
                                <div class="u408-hd" style="--i:0">
                                    <b>{{ $displayName }}</b>
                                    <span>{{ Auth::user()->email }}</span>
                                </div>
                                <a href="{{ route('profile') }}" class="u408-it" role="menuitem" tabindex="-1" style="--i:1">
                                    <svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="9" cy="6.2" r="3.2"/><path d="M3 16c.6-3.2 3-5 6-5s5.4 1.8 6 5"/></svg>
                                    <span>Hồ sơ cá nhân</span>
                                </a>
                                @if(Auth::user()->role === 'customer')
                                    <a href="{{ route('customer.orders.index') }}" class="u408-it" role="menuitem" tabindex="-1" style="--i:2">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M4.5 2.5h9a1 1 0 0 1 1 1v12l-2-1.2-2 1.2-1.5-1-1.5 1-2-1.2-2 1.2v-12a1 1 0 0 1 1-1Z"/><path d="M6.5 6.5h5M6.5 9.5h3.5"/></svg>
                                        <span>Đơn hàng của tôi</span>
                                    </a>
                                @elseif(Auth::user()->role === 'shop')
                                    <a href="{{ route('shop.dashboard') }}" class="u408-it" role="menuitem" tabindex="-1" style="--i:2">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M2.5 7.5 4 3h10l1.5 4.5a2 2 0 0 1-3.5 1.3 2 2 0 0 1-3 0 2 2 0 0 1-3 0A2 2 0 0 1 2.5 7.5Z"/><path d="M4 9.5V15h10V9.5"/></svg>
                                        <span>Quản lý Shop</span>
                                    </a>
                                @elseif(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}" class="u408-it" role="menuitem" tabindex="-1" style="--i:2">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><rect x="2.5" y="2.5" width="5.5" height="5.5" rx="1"/><rect x="10" y="2.5" width="5.5" height="5.5" rx="1"/><rect x="2.5" y="10" width="5.5" height="5.5" rx="1"/><rect x="10" y="10" width="5.5" height="5.5" rx="1"/></svg>
                                        <span>Quản trị Admin</span>
                                    </a>
                                @endif
                                <div class="u408-hr" role="separator" style="--i:3"></div>
                                <form action="{{ route('logout') }}" method="POST" style="--i:4;margin:0">
                                    @csrf
                                    <button type="submit" class="u408-it is-out" role="menuitem" tabindex="-1">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><path d="M7 3H4.5A1.5 1.5 0 0 0 3 4.5v9A1.5 1.5 0 0 0 4.5 15H7"/><path d="M11.5 12.5 15 9l-3.5-3.5M15 9H7.5"/></svg>
                                        <span>Đăng xuất</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    @once
                        <script>
                            (function () {
                                function initU408(root) {
                                    if (root.dataset.u408Ready === '1') return;
                                    root.dataset.u408Ready = '1';
                                    var av = root.querySelector('.u408-av'), m = root.querySelector('.u408-m'), w = root.querySelector('.u408-w');
                                    var its = [].slice.call(root.querySelectorAll('.u408-it'));
                                    var uid = 'u408' + Math.random().toString(36).slice(2, 7);
                                    m.id = uid;
                                    av.setAttribute('aria-controls', uid);
                                    function isOpen() { return root.classList.contains('is-open'); }
                                    function open(focusAt) {
                                        root.classList.add('is-open');
                                        av.setAttribute('aria-expanded', 'true');
                                        if (focusAt != null && its.length) its[(focusAt + its.length) % its.length].focus({ preventScroll: true });
                                    }
                                    function close(back) {
                                        if (!isOpen()) return;
                                        root.classList.remove('is-open');
                                        av.setAttribute('aria-expanded', 'false');
                                        if (back) av.focus({ preventScroll: true });
                                    }
                                    av.addEventListener('click', function () { if (isOpen()) close(); else open(); });
                                    av.addEventListener('keydown', function (e) {
                                        if (e.key === 'ArrowDown' || e.key === 'ArrowUp') { e.preventDefault(); open(e.key === 'ArrowDown' ? 0 : -1); }
                                        else if (e.key === 'Escape' && isOpen()) { e.stopPropagation(); close(); }
                                    });
                                    m.addEventListener('keydown', function (e) {
                                        var i = its.indexOf(document.activeElement);
                                        if (e.key === 'ArrowDown') { e.preventDefault(); its[(i + 1) % its.length].focus(); }
                                        else if (e.key === 'ArrowUp') { e.preventDefault(); its[(i - 1 + its.length) % its.length].focus(); }
                                        else if (e.key === 'Home') { e.preventDefault(); its[0].focus(); }
                                        else if (e.key === 'End') { e.preventDefault(); its[its.length - 1].focus(); }
                                        else if (e.key === 'Escape') { e.preventDefault(); e.stopPropagation(); close(true); }
                                        else if (e.key === 'Tab') close();
                                    });
                                    function outside(e) {
                                        if (!root.isConnected) { document.removeEventListener('pointerdown', outside, true); return; }
                                        if (isOpen() && !w.contains(e.target)) close();
                                    }
                                    document.addEventListener('pointerdown', outside, true);
                                }
                                function boot() { document.querySelectorAll('[data-u408]').forEach(initU408); }
                                if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
                                else boot();
                            })();
                        </script>
                    @endonce
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-brand px-3 px-lg-4 rounded-pill fw-medium">Đăng nhập</a>
                    <div class="dropdown">
                        <button class="btn btn-brand px-3 px-lg-4 rounded-pill fw-medium dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Đăng ký
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-4 mt-2">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('register') }}">
                                    <i class="fas fa-user text-brand me-2"></i> Đăng ký Khách hàng
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('shop.create') }}">
                                    <i class="fas fa-store text-brand me-2"></i> Đăng ký Mở quán (Shop)
                                </a>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
