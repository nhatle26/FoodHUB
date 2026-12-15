@props([
    'name' => 'password',
    'label' => 'Mật khẩu mới',
    'placeholder' => 'Nhập mật khẩu mới',
    'autocomplete' => 'new-password',
    'required' => true,
    'inputId' => null,
    'showLabel' => true,
    'variant' => 'default',
])

@once
    <style>
        /* Lucian UX/UI Prompt #036 · MIT License (c) 2026 Seokwoooo */
        :root {
            --u036-surface: #FFFFFF;
            --u036-surface-2: #F5F3EF;
            --u036-surface-3: #EAE7E1;
            --u036-ink: #16151B;
            --u036-ink-2: #57535F;
            --u036-ink-3: #8E8A97;
            --u036-line-2: rgba(22, 21, 27, .17);
            --u036-accent: #f43f26;
            --u036-accent-ink: #FFFFFF;
            --u036-mint: #119C72;
            --u036-ease: cubic-bezier(.2, .8, .2, 1);
            --u036-spring: cubic-bezier(.34, 1.45, .64, 1);
        }

        :root[data-theme="dark"],
        :root[data-bs-theme="dark"] {
            --u036-surface: #13141C;
            --u036-surface-2: #1A1B25;
            --u036-surface-3: #252632;
            --u036-ink: #F4F0E8;
            --u036-ink-2: rgba(244, 240, 232, .68);
            --u036-ink-3: rgba(244, 240, 232, .42);
            --u036-line-2: rgba(255, 255, 255, .16);
            --u036-accent: #ff6b4a;
            --u036-accent-ink: #0B0C12;
            --u036-mint: #7EE8C0;
        }

        .u036 {
            --lv: var(--u036-line-2);
            position: relative;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        .u036-lab {
            display: block;
            margin: 0 2px 8px;
            font-size: 14px;
            font-weight: 600;
            color: var(--u036-ink-2);
        }

        .u036-box {
            position: relative;
            display: flex;
            align-items: center;
            height: 52px;
            padding: 0 8px 0 16px;
            border-radius: 16px;
            background: var(--u036-surface);
            box-shadow: 0 0 0 1.5px var(--u036-line-2);
            transition: box-shadow .25s;
        }

        .u036-box:focus-within {
            box-shadow: 0 0 0 2px var(--lv), 0 0 0 6px color-mix(in srgb, var(--lv) 18%, transparent);
        }

        .u036-in {
            flex: 1;
            min-width: 0;
            height: 100%;
            border: 0;
            outline: 0;
            background: none;
            font-size: 16px;
            font-weight: 600;
            letter-spacing: .03em;
            color: var(--u036-ink);
        }

        .u036-in:focus-visible {
            outline: none;
        }

        .u036-eye {
            width: 40px;
            height: 40px;
            flex: none;
            border: 0;
            padding: 0;
            border-radius: 12px;
            background: none;
            color: var(--u036-ink-2);
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background-color .2s;
        }

        .u036-eye:hover {
            background: var(--u036-surface-2);
        }

        .u036-eye:focus-visible {
            outline: 2px solid var(--u036-accent);
            outline-offset: 1px;
        }

        .u036-eye svg {
            width: 22px;
            height: 22px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.9;
            stroke-linecap: round;
            stroke-linejoin: round;
            overflow: visible;
        }

        .u036-lid {
            transform-origin: 12px 12px;
            transition: transform .4s var(--u036-spring);
        }

        .u036-pupil {
            transform-origin: 12px 12px;
            transition: transform .35s var(--u036-spring) .05s;
        }

        .u036-slash {
            stroke-dasharray: 24;
            stroke-dashoffset: 0;
            transition: stroke-dashoffset .35s var(--u036-ease);
        }

        .u036.is-show .u036-slash {
            stroke-dashoffset: 24;
        }

        .u036:not(.is-show) .u036-pupil {
            transform: scale(0);
        }

        .u036:not(.is-show) .u036-lid {
            transform: scaleY(.15);
        }

        .u036-meter {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            margin: 12px 2px 0;
        }

        .u036-meter i {
            height: 6px;
            border-radius: 4px;
            background: var(--u036-surface-3);
            overflow: hidden;
            position: relative;
        }

        .u036-meter i::after {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--lv);
            transform: scaleX(0);
            transform-origin: 0 50%;
            transition: transform .45s var(--u036-ease), background-color .4s;
        }

        .u036-meter i.on::after {
            transform: none;
        }

        .u036-meter i:nth-child(2)::after { transition-delay: .05s; }
        .u036-meter i:nth-child(3)::after { transition-delay: .1s; }
        .u036-meter i:nth-child(4)::after { transition-delay: .15s; }

        .u036-lv {
            display: flex;
            justify-content: space-between;
            margin: 8px 2px 0;
            font-size: 13px;
            font-weight: 600;
            color: var(--u036-ink-3);
        }

        .u036-lv b {
            color: var(--lv);
            transition: color .4s;
        }

        .u036-rules {
            margin: 12px 0 0;
            padding: 14px 16px;
            list-style: none;
            border-radius: 16px;
            background: var(--u036-surface-2);
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        @media (max-width: 575.98px) {
            .u036-rules {
                grid-template-columns: 1fr;
            }
        }

        .u036-r {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13px;
            font-weight: 600;
            color: var(--u036-ink-3);
            transition: color .3s;
        }

        .u036-r i {
            position: relative;
            width: 20px;
            height: 20px;
            flex: none;
            border-radius: 50%;
            box-shadow: inset 0 0 0 1.8px var(--u036-line-2);
            transition: box-shadow .3s, background-color .3s;
        }

        .u036-r svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            fill: none;
            stroke: var(--u036-accent-ink);
            stroke-width: 2.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .u036-r path {
            stroke-dasharray: 14;
            stroke-dashoffset: 14;
            transition: stroke-dashoffset .3s var(--u036-ease) .1s;
        }

        .u036-r.ok {
            color: var(--u036-ink);
        }

        .u036-r.ok i {
            background: var(--u036-mint);
            box-shadow: none;
            animation: u036-pop .4s var(--u036-spring);
        }

        .u036-r.ok path {
            stroke-dashoffset: 0;
        }

        @keyframes u036-pop {
            from { transform: scale(.4); }
        }

        .u036--uiverse {
            margin-top: 15px;
        }
        .u036--uiverse .u036-box {
            height: 52px;
            border-radius: 20px;
            background: #ffffff;
            box-shadow: rgba(244, 63, 38, 0.14) 0px 10px 10px -5px;
            border-inline: 2px solid transparent;
        }
        .u036--uiverse .u036-box:focus-within {
            box-shadow: rgba(244, 63, 38, 0.18) 0px 10px 12px -5px;
            border-inline: 2px solid #f43f26;
        }
        .u036--uiverse .u036-in {
            font-size: 15px;
            font-weight: 500;
            letter-spacing: normal;
            color: #0f172a;
        }
        .u036--uiverse .u036-in::placeholder {
            color: #94a3b8;
        }
        .u036--uiverse .u036-eye {
            color: #64748b;
        }
        :root[data-theme="dark"] .u036--uiverse .u036-box,
        :root[data-bs-theme="dark"] .u036--uiverse .u036-box {
            background: var(--u036-surface);
        }
        :root[data-theme="dark"] .u036--uiverse .u036-in,
        :root[data-bs-theme="dark"] .u036--uiverse .u036-in {
            color: var(--u036-ink);
        }
        :root[data-theme="dark"] .u036--uiverse .u036-eye,
        :root[data-bs-theme="dark"] .u036--uiverse .u036-eye {
            color: var(--u036-ink-2);
        }

        @media (prefers-reduced-motion: reduce) {
            .u036, .u036 * {
                animation-duration: .001ms !important;
                transition-duration: .001ms !important;
            }
        }
    </style>
@endonce

<div class="u036 {{ $variant === 'uiverse' ? 'u036--uiverse' : '' }}" data-u036>
    <label class="u036-lab {{ $showLabel ? '' : 'visually-hidden' }}">{{ $label }}</label>
    <div class="u036-box">
        <input
            @if ($inputId) id="{{ $inputId }}" @endif
            class="u036-in"
            type="password"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            autocomplete="{{ $autocomplete }}"
            @if ($required) required @endif
        >
        <button class="u036-eye" type="button" aria-label="Hiện mật khẩu" aria-pressed="false">
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <g class="u036-lid"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12z"/></g>
                <circle class="u036-pupil" cx="12" cy="12" r="3"/>
                <path class="u036-slash" d="M4 4l16 16"/>
            </svg>
        </button>
    </div>
    <div class="u036-meter" aria-hidden="true"><i></i><i></i><i></i><i></i></div>
    <p class="u036-lv"><span>Độ mạnh</span><b class="u036-word" aria-live="polite"></b></p>
    <ul class="u036-rules">
        <li class="u036-r" data-r="len"><i aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M5.5 10.5l3 3 6-6.5"/></svg></i>8+ ký tự</li>
        <li class="u036-r" data-r="up"><i aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M5.5 10.5l3 3 6-6.5"/></svg></i>Có chữ hoa (A-Z)</li>
        <li class="u036-r" data-r="num"><i aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M5.5 10.5l3 3 6-6.5"/></svg></i>Có chữ số (0-9)</li>
        <li class="u036-r" data-r="sym"><i aria-hidden="true"><svg viewBox="0 0 20 20"><path d="M5.5 10.5l3 3 6-6.5"/></svg></i>Có ký tự đặc biệt</li>
    </ul>
</div>

@once
    <script>
        (function () {
            function initU036(root) {
                if (root.dataset.u036Ready === '1') return;
                root.dataset.u036Ready = '1';

                var input = root.querySelector('.u036-in');
                var eye = root.querySelector('.u036-eye');
                var segs = root.querySelectorAll('.u036-meter i');
                var word = root.querySelector('.u036-word');
                var rules = Array.prototype.slice.call(root.querySelectorAll('.u036-r'));
                var lab = root.querySelector('.u036-lab');
                var uid = input.id || ('u036-' + Math.random().toString(36).slice(2, 7));
                input.id = uid;
                lab.htmlFor = uid;
                root.querySelector('.u036-rules').id = uid + '-r';
                input.setAttribute('aria-describedby', uid + '-r');

                var TEST = {
                    len: function (v) { return v.length >= 8; },
                    up: function (v) { return /[A-Z]/.test(v); },
                    num: function (v) { return /\d/.test(v); },
                    sym: function (v) { return /[^A-Za-z0-9]/.test(v); }
                };
                var LV = [
                    ['Nhập mật khẩu', 'var(--u036-line-2)'],
                    ['Yếu', '#E5484D'],
                    ['Trung bình', '#F07A3E'],
                    ['Khá', '#E8B417'],
                    ['Mạnh', 'var(--u036-mint)']
                ];

                function update() {
                    var v = input.value, n = 0;
                    rules.forEach(function (r) {
                        var ok = TEST[r.dataset.r](v);
                        r.classList.toggle('ok', ok);
                        if (ok) n++;
                    });
                    var lv = v ? Math.max(1, n) : 0;
                    root.style.setProperty('--lv', LV[lv][1]);
                    Array.prototype.forEach.call(segs, function (s, i) { s.classList.toggle('on', i < lv); });
                    word.textContent = LV[lv][0];
                }

                input.addEventListener('input', update);
                eye.addEventListener('click', function () {
                    var show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    root.classList.toggle('is-show', show);
                    eye.setAttribute('aria-pressed', String(show));
                    eye.setAttribute('aria-label', show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
                });
                update();
            }

            function boot() {
                document.querySelectorAll('[data-u036]').forEach(initU036);
            }

            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', boot);
            else boot();
        })();
    </script>
@endonce
