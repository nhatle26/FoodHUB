@if ($paginator->hasPages())
    @once
        <style>
            /* Lucian UX/UI Prompt #449 · MIT License (c) 2026 Seokwoooo */
            :root {
                --ux-page: #F4F2EE;
                --ux-surface: #FFFFFF;
                --ux-surface-2: #F5F3EF;
                --ux-surface-3: #EAE7E1;
                --ux-ink: #16151B;
                --ux-ink-2: #57535F;
                --ux-ink-3: #8E8A97;
                --ux-line: rgba(22, 21, 27, .09);
                --ux-line-2: rgba(22, 21, 27, .17);
                --ux-accent: #6A57F2;
                --ux-accent-2: #2F8FE0;
                --ux-accent-soft: rgba(106, 87, 242, .12);
                --ux-accent-ink: #FFFFFF;
                --ux-shadow: rgba(40, 30, 80, .14);
                --ux-shadow-strong: rgba(40, 30, 80, .3);
                --ux-ease: cubic-bezier(.2, .8, .2, 1);
                --ux-spring: cubic-bezier(.34, 1.45, .64, 1);
            }

            @media (prefers-color-scheme: dark) {
                :root:not([data-theme="light"]):not([data-bs-theme="light"]) {
                    --ux-page: #07080D;
                    --ux-surface: #13141C;
                    --ux-surface-2: #1A1B25;
                    --ux-surface-3: #252632;
                    --ux-ink: #F4F0E8;
                    --ux-ink-2: rgba(244, 240, 232, .68);
                    --ux-ink-3: rgba(244, 240, 232, .42);
                    --ux-line: rgba(255, 255, 255, .08);
                    --ux-line-2: rgba(255, 255, 255, .16);
                    --ux-accent: #B7A4FF;
                    --ux-accent-2: #7DB4FF;
                    --ux-accent-soft: rgba(183, 164, 255, .15);
                    --ux-accent-ink: #0B0C12;
                    --ux-shadow: rgba(0, 0, 0, .45);
                    --ux-shadow-strong: rgba(0, 0, 0, .72);
                }
            }

            :root[data-theme="dark"],
            :root[data-bs-theme="dark"] {
                --ux-page: #07080D;
                --ux-surface: #13141C;
                --ux-surface-2: #1A1B25;
                --ux-surface-3: #252632;
                --ux-ink: #F4F0E8;
                --ux-ink-2: rgba(244, 240, 232, .68);
                --ux-ink-3: rgba(244, 240, 232, .42);
                --ux-line: rgba(255, 255, 255, .08);
                --ux-line-2: rgba(255, 255, 255, .16);
                --ux-accent: #B7A4FF;
                --ux-accent-2: #7DB4FF;
                --ux-accent-soft: rgba(183, 164, 255, .15);
                --ux-accent-ink: #0B0C12;
                --ux-shadow: rgba(0, 0, 0, .45);
                --ux-shadow-strong: rgba(0, 0, 0, .72);
            }

            .ux,
            .ux *,
            .ux *::before,
            .ux *::after {
                box-sizing: border-box;
            }

            .ux {
                font-family: "Inter", "Pretendard Variable", Pretendard, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
                color: var(--ux-ink);
                -webkit-font-smoothing: antialiased;
                letter-spacing: -.01em;
                -webkit-tap-highlight-color: transparent;
                word-break: keep-all;
                overflow-wrap: break-word;
            }

            :where(.ux) :is(button, a) {
                font: inherit;
                color: inherit;
            }

            :where(.ux) :is(button, a) {
                cursor: pointer;
            }

            .ux :focus-visible {
                outline: 2px solid var(--ux-accent);
                outline-offset: 3px;
            }

            .ux [hidden] {
                display: none !important;
            }

            @media (prefers-reduced-motion: reduce) {
                .ux,
                .ux *,
                .ux *::before,
                .ux *::after {
                    animation-duration: .001ms !important;
                    animation-iteration-count: 1 !important;
                    transition-duration: .001ms !important;
                    scroll-behavior: auto !important;
                }
            }

            .u449 {
                position: relative;
                display: inline-grid;
                place-items: center;
                max-width: 100%;
                margin: 0 auto;
            }

            .u449-nav {
                display: flex;
                align-items: center;
                gap: 6px;
                padding: 6px;
                border-radius: 16px;
                background: var(--ux-surface);
                box-shadow: inset 0 0 0 1px var(--ux-line), 0 10px 26px -18px var(--ux-shadow-strong);
            }

            .u449-ar {
                width: 32px;
                height: 36px;
                display: grid;
                place-items: center;
                border: 0;
                border-radius: 10px;
                background: none;
                color: var(--ux-ink-2);
                text-decoration: none;
                transition: background .2s, color .2s, opacity .25s, transform .35s var(--ux-spring);
            }

            .u449-ar:hover:not(:disabled):not(.is-disabled) {
                background: var(--ux-surface-2);
                color: var(--ux-ink);
            }

            .u449-ar:active:not(:disabled):not(.is-disabled) {
                transform: scale(.9);
            }

            .u449-ar:disabled,
            .u449-ar.is-disabled {
                opacity: .3;
                cursor: default;
                pointer-events: none;
            }

            .u449-ar svg {
                width: 16px;
                height: 16px;
                fill: none;
                stroke: currentColor;
                stroke-width: 2;
                stroke-linecap: round;
                stroke-linejoin: round;
            }

            .u449 :is(button, a):focus-visible {
                outline: 2px solid var(--ux-accent);
                outline-offset: 1px;
            }

            .u449-sl {
                position: relative;
                display: grid;
                grid-template-columns: repeat(var(--slots, 7), 32px);
                gap: 2px;
            }

            .u449-pill {
                position: absolute;
                left: 0;
                top: 0;
                width: 32px;
                height: 36px;
                border-radius: 10px;
                background: var(--ux-ink);
                transform: translateX(var(--x, 0px));
                transition: transform .55s var(--ux-spring);
                pointer-events: none;
            }

            .u449-pill.is-sq {
                animation: u449-sq .55s var(--ux-ease);
            }

            @keyframes u449-sq {
                35% {
                    scale: 1.22 .9;
                }
            }

            .u449-n {
                position: relative;
                width: 32px;
                height: 36px;
                padding: 0;
                border: 0;
                border-radius: 10px;
                background: none;
                font-size: 13.5px;
                font-weight: 600;
                font-variant-numeric: tabular-nums;
                color: var(--ux-ink-2);
                text-decoration: none;
                overflow: hidden;
                transition: color .3s, background .2s;
            }

            .u449-n:hover:not(.is-dots):not([aria-current]) {
                background: var(--ux-surface-2);
                color: var(--ux-ink);
            }

            .u449-n[aria-current] {
                color: var(--ux-surface);
            }

            .u449-n.is-dots {
                cursor: default;
                color: var(--ux-ink-3);
            }

            .u449-n span {
                position: absolute;
                inset: 0;
                display: grid;
                place-items: center;
            }

            .u449-n span.is-in {
                animation: u449-in .4s var(--ux-spring);
            }

            .u449-n span.is-out {
                animation: u449-out .3s var(--ux-ease) forwards;
            }

            .u449-n.is-back span.is-in {
                animation-name: u449-in-b;
            }

            .u449-n.is-back span.is-out {
                animation-name: u449-out-b;
            }

            @keyframes u449-in {
                from {
                    transform: translateY(22px);
                    opacity: 0;
                }
            }

            @keyframes u449-out {
                to {
                    transform: translateY(-22px);
                    opacity: 0;
                }
            }

            @keyframes u449-in-b {
                from {
                    transform: translateY(-22px);
                    opacity: 0;
                }
            }

            @keyframes u449-out-b {
                to {
                    transform: translateY(22px);
                    opacity: 0;
                }
            }

            .u449-live {
                position: absolute;
                width: 1px;
                height: 1px;
                overflow: hidden;
                clip: rect(0 0 0 0);
                white-space: nowrap;
            }
        </style>
    @endonce

    @php
        $total = $paginator->lastPage();
        $cur = $paginator->currentPage();
        $pageName = $paginator->getPageName();
        $urlTemplate = str_replace(
            $pageName . '=999999',
            $pageName . '=__PAGE__',
            $paginator->url(999999)
        );
        $slotCount = min(7, $total);
    @endphp

    <div
        class="ux u449"
        data-u449
        data-total="{{ $total }}"
        data-cur="{{ $cur }}"
        data-url-template="{{ $urlTemplate }}"
    >
        <nav class="u449-nav" aria-label="Phân trang">
            <a
                href="{{ $paginator->onFirstPage() ? '#' : $paginator->previousPageUrl() }}"
                class="u449-ar u449-pv {{ $paginator->onFirstPage() ? 'is-disabled' : '' }}"
                aria-label="Trang trước"
                @if ($paginator->onFirstPage()) aria-disabled="true" tabindex="-1" @endif
            >
                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M10 3.5 5.5 8l4.5 4.5"/></svg>
            </a>

            <div class="u449-sl" style="--slots: {{ $slotCount }};">
                <span class="u449-pill" aria-hidden="true"></span>
            </div>

            <a
                href="{{ $paginator->hasMorePages() ? $paginator->nextPageUrl() : '#' }}"
                class="u449-ar u449-nx {{ !$paginator->hasMorePages() ? 'is-disabled' : '' }}"
                aria-label="Trang sau"
                @if (!$paginator->hasMorePages()) aria-disabled="true" tabindex="-1" @endif
            >
                <svg viewBox="0 0 16 16" aria-hidden="true"><path d="M6 3.5 10.5 8 6 12.5"/></svg>
            </a>
        </nav>
        <p class="u449-live" role="status"></p>
    </div>

    @once
        <script>
            (function () {
                function initLucianPagination(root) {
                    if (root.dataset.u449Ready === '1') return;
                    root.dataset.u449Ready = '1';

                    var T = { page: function (n) { return 'Trang ' + n; } };
                    var TOTAL = Math.max(1, parseInt(root.getAttribute('data-total') || '1', 10));
                    var cur = Math.max(1, Math.min(TOTAL, parseInt(root.getAttribute('data-cur') || '1', 10)));
                    var urlTemplate = root.getAttribute('data-url-template') || '';

                    var sl = root.querySelector('.u449-sl');
                    var pill = root.querySelector('.u449-pill');
                    var pv = root.querySelector('.u449-pv');
                    var nx = root.querySelector('.u449-nx');
                    var live = root.querySelector('.u449-live');

                    var slotCount = Math.min(7, TOTAL);
                    sl.style.setProperty('--slots', slotCount);

                    var slots = [];
                    for (var k = 0; k < slotCount; k++) {
                        var b = document.createElement('a');
                        b.className = 'u449-n';
                        b.innerHTML = '<span></span>';
                        sl.appendChild(b);
                        slots.push(b);
                    }

                    function pageUrl(n) {
                        if (!urlTemplate) return '#';
                        return urlTemplate.replace('__PAGE__', String(n));
                    }

                    function win(c) {
                        if (TOTAL <= 7) {
                            var arr = [];
                            for (var i = 1; i <= TOTAL; i++) arr.push(i);
                            return arr;
                        }
                        if (c <= 4) return [1, 2, 3, 4, 5, '', TOTAL];
                        if (c >= TOTAL - 3) return [1, '', TOTAL - 4, TOTAL - 3, TOTAL - 2, TOTAL - 1, TOTAL];
                        return [1, '', c - 1, c, c + 1, '', TOTAL];
                    }

                    function setArrowState(el, disabled, targetPage) {
                        el.classList.toggle('is-disabled', disabled);
                        if (disabled) {
                            el.setAttribute('aria-disabled', 'true');
                            el.tabIndex = -1;
                            el.setAttribute('href', '#');
                        } else {
                            el.removeAttribute('aria-disabled');
                            el.tabIndex = 0;
                            el.setAttribute('href', pageUrl(targetPage));
                        }
                    }

                    function render(back) {
                        var list = win(cur);
                        list.forEach(function (v, k) {
                            var b = slots[k];
                            var old = b.getAttribute('data-v');
                            b.classList.toggle('is-dots', v === '');
                            if (v === '') {
                                b.setAttribute('aria-hidden', 'true');
                                b.tabIndex = -1;
                                b.removeAttribute('aria-label');
                                b.removeAttribute('href');
                            } else {
                                b.removeAttribute('aria-hidden');
                                b.tabIndex = 0;
                                b.setAttribute('aria-label', T.page(v));
                                b.setAttribute('href', pageUrl(v));
                            }
                            if (v === cur) b.setAttribute('aria-current', 'page');
                            else b.removeAttribute('aria-current');

                            if (old === String(v)) return;
                            b.setAttribute('data-v', v);
                            var txt = v === '' ? '…' : String(v);
                            if (old === null) {
                                b.firstChild.textContent = txt;
                                return;
                            }
                            b.querySelectorAll('.is-out').forEach(function (s) { s.remove(); });
                            var o = b.querySelector('span');
                            var s = document.createElement('span');
                            s.textContent = txt;
                            s.className = 'is-in';
                            b.classList.toggle('is-back', !!back);
                            o.className = 'is-out';
                            b.appendChild(s);
                            setTimeout(function () { if (o.isConnected) o.remove(); }, 320);
                        });
                        var at = list.indexOf(cur);
                        pill.style.setProperty('--x', (at * 34) + 'px');
                        setArrowState(pv, cur === 1, cur - 1);
                        setArrowState(nx, cur === TOTAL, cur + 1);
                    }

                    var navTimer = null;
                    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

                    function go(n, navigate) {
                        n = Math.max(1, Math.min(TOTAL, n));
                        if (n === cur) return;
                        var back = n < cur;
                        cur = n;
                        pill.classList.remove('is-sq');
                        void pill.offsetWidth;
                        pill.classList.add('is-sq');
                        render(back);
                        live.textContent = T.page(cur);

                        if (navigate) {
                            var targetUrl = pageUrl(cur);
                            if (reducedMotion) {
                                window.location.href = targetUrl;
                                return;
                            }
                            if (navTimer) clearTimeout(navTimer);
                            navTimer = setTimeout(function () {
                                window.location.href = targetUrl;
                            }, 240);
                        }
                    }

                    function shouldIntercept(e) {
                        return !(e.metaKey || e.ctrlKey || e.shiftKey || e.altKey || e.button !== 0);
                    }

                    slots.forEach(function (b) {
                        b.addEventListener('click', function (e) {
                            var v = b.getAttribute('data-v');
                            if (!v) {
                                e.preventDefault();
                                return;
                            }
                            var target = parseInt(v, 10);
                            if (target === cur) {
                                e.preventDefault();
                                return;
                            }
                            if (shouldIntercept(e)) {
                                e.preventDefault();
                                go(target, true);
                            }
                        });
                    });

                    pv.addEventListener('click', function (e) {
                        if (cur <= 1) {
                            e.preventDefault();
                            return;
                        }
                        if (shouldIntercept(e)) {
                            e.preventDefault();
                            go(cur - 1, true);
                        }
                    });

                    nx.addEventListener('click', function (e) {
                        if (cur >= TOTAL) {
                            e.preventDefault();
                            return;
                        }
                        if (shouldIntercept(e)) {
                            e.preventDefault();
                            go(cur + 1, true);
                        }
                    });

                    render(false);
                }

                function bootAll() {
                    document.querySelectorAll('[data-u449]').forEach(initLucianPagination);
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', bootAll);
                } else {
                    bootAll();
                }
            })();
        </script>
    @endonce
@endif
