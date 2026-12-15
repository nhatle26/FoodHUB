@extends('layouts.auth')

@section('title', 'Hồ sơ cá nhân')

@section('content')
@php
    $userName = $user->customer?->full_name ?? ($user->shop?->name ?? $user->email);
    $userPhone = $user->customer?->phone ?? ($user->shop?->details?->phone ?? '');
    $userAddress = $user->customer?->addresses?->where('is_default', 1)?->first()?->address_line ?? ($user->shop?->details?->address ?? '');
    $userAvatar = $user->customer?->avatar ?? ($user->shop?->details?->logo ?? null);
@endphp
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="mb-3">
                <a href="{{ route('home') }}" class="text-decoration-none text-muted"><i class="fas fa-arrow-left me-1"></i> Trở về Trang chủ</a>
            </div>
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h2 class="mb-1 fw-bold text-dark">Hồ sơ cá nhân</h2>
                    <p class="text-muted">Cập nhật thông tin, ảnh đại diện, địa chỉ và mật khẩu.</p>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-brand fw-medium px-4 rounded-pill">Đăng xuất</button>
                </form>
            </div>

            @if(session('success_info'))
                <div class="alert alert-success">{{ session('success_info') }}</div>
            @endif
            @if(session('success_password'))
                <div class="alert alert-success">{{ session('success_password') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0 rounded-4 p-4 text-center">
                        <div class="mb-3 d-flex justify-content-center">
                            @if($userAvatar)
                                <img src="{{ asset('storage/' . $userAvatar) }}" class="rounded-circle shadow-sm" style="width: 150px; height: 150px; object-fit: cover;" alt="Avatar">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($userName) }}&background=ff5a36&color=fff&size=150" class="rounded-circle shadow-sm" alt="Avatar">
                            @endif
                        </div>
                        <h5 class="mb-1">{{ $userName }}</h5>
                        <p class="text-muted mb-1">{{ $user->email }}</p>
                        <p class="mb-1"><strong>SĐT:</strong> {{ $userPhone ?: '-' }}</p>
                        <p><strong>Địa chỉ:</strong><br>{{ $userAddress ?: '-' }}</p>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card shadow-sm border-0 rounded-4 p-4 mb-4">
                        <h5 class="mb-4 fw-bold">Cập nhật thông tin cá nhân</h5>
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label text-muted fw-medium">Họ và tên</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $userName) }}" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fw-medium">Số điện thoại</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $userPhone) }}" placeholder="Ví dụ: 0912345678">
                            </div>

                            <div class="mb-3">
                                <label class="form-label text-muted fw-medium">Địa chỉ</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="Nhập địa chỉ của bạn">{{ old('address', $userAddress) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted fw-medium">Ảnh đại diện</label>
                                <input type="file" name="avatar" id="u069AvatarInput" class="d-none" accept="image/jpeg,image/png,image/webp">

                                @once
                                    <style>
                                        /* Lucian UX/UI Prompt #069 · MIT License (c) 2026 Seokwoooo */
                                        :root {
                                            --u069-surface: #FFFFFF;
                                            --u069-surface-2: #F5F3EF;
                                            --u069-surface-3: #EAE7E1;
                                            --u069-ink: #16151B;
                                            --u069-ink-3: #8E8A97;
                                            --u069-line: rgba(22, 21, 27, .09);
                                            --u069-accent: #f43f26;
                                            --u069-accent-soft: rgba(244, 63, 38, .12);
                                            --u069-accent-ink: #FFFFFF;
                                            --u069-mint: #119C72;
                                            --u069-shadow-strong: rgba(40, 30, 80, .3);
                                            --u069-spring: cubic-bezier(.34, 1.45, .64, 1);
                                        }
                                        :root[data-bs-theme="dark"],
                                        :root[data-theme="dark"] {
                                            --u069-surface: #13141C;
                                            --u069-surface-2: #1A1B25;
                                            --u069-surface-3: #252632;
                                            --u069-ink: #F4F0E8;
                                            --u069-ink-3: rgba(244, 240, 232, .42);
                                            --u069-line: rgba(255, 255, 255, .08);
                                            --u069-accent: #ff6b4a;
                                            --u069-accent-soft: rgba(255, 107, 74, .16);
                                            --u069-accent-ink: #0B0C12;
                                            --u069-mint: #7EE8C0;
                                            --u069-shadow-strong: rgba(0, 0, 0, .72);
                                        }
                                        .u069 {
                                            position: relative;
                                            width: 100%;
                                            max-width: 340px;
                                            display: flex;
                                            flex-direction: column;
                                            align-items: center;
                                            padding: 20px 22px 22px;
                                            border-radius: 30px;
                                            background: var(--u069-surface);
                                            box-shadow: 0 0 0 1px var(--u069-line), 0 30px 60px -36px var(--u069-shadow-strong);
                                            overflow: hidden;
                                        }
                                        .u069-top { display: flex; align-items: center; gap: 12px; width: 100%; }
                                        .u069-me {
                                            position: relative;
                                            width: 52px;
                                            height: 52px;
                                            flex: none;
                                            border-radius: 50%;
                                            overflow: hidden;
                                            background: var(--u069-surface-3);
                                            display: grid;
                                            place-items: center;
                                            font-size: 19px;
                                            font-weight: 800;
                                            color: var(--u069-ink-3);
                                            box-shadow: 0 0 0 3px var(--u069-surface), 0 0 0 5px var(--u069-accent-soft);
                                        }
                                        .u069-me img { width: 100%; height: 100%; object-fit: cover; display: block; }
                                        .u069-top b { display: block; font-size: 15px; font-weight: 800; letter-spacing: -.02em; color: var(--u069-ink); }
                                        .u069-top small { display: block; margin-top: 2px; font-size: 12px; font-weight: 600; color: var(--u069-ink-3); }
                                        .u069-crop {
                                            position: relative;
                                            width: 280px;
                                            height: 280px;
                                            margin-top: 16px;
                                            border-radius: 24px;
                                            overflow: hidden;
                                            background: var(--u069-surface-2);
                                            cursor: grab;
                                            touch-action: none;
                                            outline: none;
                                        }
                                        .u069-crop.drag { cursor: grabbing; }
                                        .u069-crop:focus-visible { box-shadow: 0 0 0 3px var(--u069-accent); }
                                        .u069-img {
                                            position: absolute;
                                            left: 0;
                                            top: 0;
                                            width: 280px;
                                            height: 280px;
                                            transition: transform .5s var(--u069-spring);
                                        }
                                        .u069-crop.drag .u069-img,
                                        .u069-crop.now .u069-img { transition: none; }
                                        .u069-img svg,
                                        .u069-img img { display: block; width: 100%; height: 100%; object-fit: cover; pointer-events: none; user-select: none; }
                                        .u069-shade {
                                            position: absolute;
                                            inset: 0;
                                            pointer-events: none;
                                            background: radial-gradient(circle 120px at 50% 50%, transparent 99.3%, rgba(22, 21, 27, .28) 100%);
                                        }
                                        .u069-ring {
                                            position: absolute;
                                            left: 20px;
                                            top: 20px;
                                            width: 240px;
                                            height: 240px;
                                            border-radius: 50%;
                                            box-shadow: inset 0 0 0 2px rgba(255, 255, 255, .85);
                                            pointer-events: none;
                                        }
                                        .u069-grid {
                                            position: absolute;
                                            left: 20px;
                                            top: 20px;
                                            width: 240px;
                                            height: 240px;
                                            border-radius: 50%;
                                            overflow: hidden;
                                            pointer-events: none;
                                            opacity: 0;
                                            transition: opacity .25s;
                                            background:
                                                linear-gradient(90deg, transparent calc(33.33% - .5px), rgba(255, 255, 255, .5) calc(33.33% - .5px) calc(33.33% + .5px), transparent calc(33.33% + .5px) calc(66.66% - .5px), rgba(255, 255, 255, .5) calc(66.66% - .5px) calc(66.66% + .5px), transparent calc(66.66% + .5px)),
                                                linear-gradient(0deg, transparent calc(33.33% - .5px), rgba(255, 255, 255, .5) calc(33.33% - .5px) calc(33.33% + .5px), transparent calc(33.33% + .5px) calc(66.66% - .5px), rgba(255, 255, 255, .5) calc(66.66% - .5px) calc(66.66% + .5px), transparent calc(66.66% + .5px));
                                        }
                                        .u069-crop.drag .u069-grid { opacity: 1; }
                                        .u069-tools { display: flex; align-items: center; gap: 10px; width: 280px; margin-top: 14px; }
                                        .u069-tools svg { width: 18px; height: 18px; flex: none; fill: none; stroke: var(--u069-ink-3); stroke-width: 2; stroke-linecap: round; }
                                        .u069-z { flex: 1; -webkit-appearance: none; appearance: none; height: 28px; background: none; cursor: pointer; }
                                        .u069-z::-webkit-slider-runnable-track { height: 5px; border-radius: 3px; background: linear-gradient(90deg, var(--u069-accent) var(--f, 0%), var(--u069-surface-3) var(--f, 0%)); }
                                        .u069-z::-moz-range-track { height: 5px; border-radius: 3px; background: linear-gradient(90deg, var(--u069-accent) var(--f, 0%), var(--u069-surface-3) var(--f, 0%)); }
                                        .u069-z::-webkit-slider-thumb { -webkit-appearance: none; width: 20px; height: 20px; margin-top: -7.5px; border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(0, 0, 0, .3); transition: transform .25s var(--u069-spring); }
                                        .u069-z::-moz-range-thumb { width: 20px; height: 20px; border: 0; border-radius: 50%; background: #fff; box-shadow: 0 2px 6px rgba(0, 0, 0, .3); }
                                        .u069-z:active::-webkit-slider-thumb { transform: scale(1.2); }
                                        .u069-rot {
                                            width: 40px;
                                            height: 40px;
                                            flex: none;
                                            border: 0;
                                            padding: 0;
                                            border-radius: 12px;
                                            display: grid;
                                            place-items: center;
                                            background: var(--u069-surface-2);
                                            color: var(--u069-ink);
                                            cursor: pointer;
                                            transition: transform .3s var(--u069-spring);
                                        }
                                        .u069-rot svg { stroke: currentColor; }
                                        .u069-rot:active { transform: scale(.9); }
                                        .u069-acts { display: flex; gap: 8px; width: 100%; margin-top: 14px; }
                                        .u069-b {
                                            flex: 1;
                                            height: 46px;
                                            border: 0;
                                            border-radius: 16px;
                                            font-size: 14px;
                                            font-weight: 700;
                                            cursor: pointer;
                                            transition: transform .3s var(--u069-spring), background-color .3s;
                                        }
                                        .u069-b:active { transform: scale(.97); }
                                        .u069-b.ghost { background: var(--u069-surface-2); color: var(--u069-ink); }
                                        .u069-b.main { background: var(--u069-ink); color: #fff; }
                                        .u069-b.main.ok { background: var(--u069-mint); color: var(--u069-accent-ink); }
                                        .u069-fly { position: absolute; width: 240px; height: 240px; border-radius: 50%; overflow: hidden; z-index: 5; pointer-events: none; }
                                        @media (prefers-reduced-motion: reduce) {
                                            .u069, .u069 * { animation-duration: .001ms !important; transition-duration: .001ms !important; }
                                        }
                                    </style>
                                @endonce

                                <div class="u069" id="u069Cropper" data-initial-avatar="{{ $userAvatar ? asset('storage/' . $userAvatar) : '' }}" data-initial-letter="{{ mb_strtoupper(mb_substr($userName, 0, 1)) }}">
                                    <div class="u069-top">
                                        <span class="u069-me" aria-hidden="true">{{ mb_strtoupper(mb_substr($userName, 0, 1)) }}</span>
                                        <span>
                                            <b>Ảnh đại diện</b>
                                            <small>Kéo để căn giữa khuôn mặt trong vòng tròn</small>
                                        </span>
                                    </div>
                                    <div class="u069-crop" tabindex="0" role="application" aria-roledescription="photo cropper" aria-label="Điều chỉnh vị trí ảnh. Kéo hoặc dùng phím mũi tên, thu phóng bằng +/-">
                                        <div class="u069-img" aria-hidden="true"></div>
                                        <span class="u069-shade" aria-hidden="true"></span>
                                        <span class="u069-grid" aria-hidden="true"></span>
                                        <span class="u069-ring" aria-hidden="true"></span>
                                    </div>
                                    <div class="u069-tools">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="8" cy="8" r="5"/><path d="M12 12l4 4M6 8h4"/></svg>
                                        <input class="u069-z" type="range" min="100" max="300" value="100" aria-label="Thu phóng">
                                        <svg viewBox="0 0 18 18" aria-hidden="true"><circle cx="8" cy="8" r="5"/><path d="M12 12l4 4M6 8h4M8 6v4"/></svg>
                                        <button class="u069-rot" type="button" aria-label="Xoay 90 độ" title="Xoay 90°"><svg viewBox="0 0 18 18"><path d="M14.5 9A5.5 5.5 0 1 1 9 3.5h3M10.5 1.5L12.5 3.5 10.5 5.5"/></svg></button>
                                    </div>
                                    <div class="u069-acts">
                                        <button class="u069-b ghost" type="button" id="u069PickBtn">Chọn ảnh</button>
                                        <button class="u069-b main" type="button" id="u069ApplyBtn">Áp dụng</button>
                                    </div>
                                </div>
                            </div>

                            @once
                                <script>
                                    (function () {
                                        var root = document.getElementById('u069Cropper');
                                        var fileInput = document.getElementById('u069AvatarInput');
                                        if (!root || !fileInput) return;

                                        var crop = root.querySelector('.u069-crop');
                                        var imgBox = crop.querySelector('.u069-img');
                                        var me = root.querySelector('.u069-me');
                                        var zoom = root.querySelector('.u069-z');
                                        var rot = root.querySelector('.u069-rot');
                                        var pickBtn = document.getElementById('u069PickBtn');
                                        var applyBtn = document.getElementById('u069ApplyBtn');
                                        var rm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                                        var x = 0, y = 0, z = 1, r = 0, activeImg = null;

                                        function fallbackSvg() {
                                            return '<svg viewBox="0 0 240 240"><defs><linearGradient id="u069g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#f43f26"/><stop offset="1" stop-color="#ff8a65"/></linearGradient></defs><rect width="240" height="240" fill="url(#u069g)"/><circle cx="180" cy="50" r="40" fill="#fff" opacity=".25"/><path d="M40 240c6-46 40-70 80-70s74 24 80 70z" fill="#2B1B57"/><circle cx="120" cy="112" r="44" fill="#FFE2C2"/><path d="M76 104c0-30 20-50 46-50s44 18 44 46c-10-14-30-20-46-18-20 2-34 10-44 22z" fill="#2B1B57"/><circle cx="104" cy="118" r="4" fill="#2B1B57"/><circle cx="136" cy="118" r="4" fill="#2B1B57"/><path d="M110 138q10 8 20 0" stroke="#2B1B57" stroke-width="3" fill="none" stroke-linecap="round"/></svg>';
                                        }

                                        function loadPreviewSrc(src) {
                                            var el = new Image();
                                            el.crossOrigin = 'anonymous';
                                            el.onload = function () { activeImg = el; };
                                            el.src = src;
                                            imgBox.innerHTML = '';
                                            imgBox.appendChild(el);
                                            x = 0; y = 0; z = 1; r = 0;
                                            paint();
                                        }

                                        function clamp() {
                                            var m = (280 * z - 240) / 2;
                                            x = Math.max(-m, Math.min(m, x));
                                            y = Math.max(-m, Math.min(m, y));
                                        }

                                        function tf() {
                                            return 'translate(' + x.toFixed(1) + 'px,' + y.toFixed(1) + 'px) rotate(' + r + 'deg) scale(' + z.toFixed(3) + ')';
                                        }

                                        function paint() {
                                            clamp();
                                            imgBox.style.transform = tf();
                                            zoom.value = Math.round(z * 100);
                                            zoom.style.setProperty('--f', ((z - 1) / 2 * 100).toFixed(1) + '%');
                                            zoom.setAttribute('aria-valuetext', Math.round(z * 100) + '%');
                                        }

                                        var sx = 0, sy = 0, ox = 0, oy = 0, down = false;
                                        crop.addEventListener('pointerdown', function (e) {
                                            if (e.button !== 0) return;
                                            down = true; sx = e.clientX; sy = e.clientY; ox = x; oy = y;
                                            crop.setPointerCapture(e.pointerId);
                                            crop.classList.add('drag');
                                        });
                                        crop.addEventListener('pointermove', function (e) {
                                            if (!down) return;
                                            var k = crop.offsetWidth / crop.getBoundingClientRect().width;
                                            x = ox + (e.clientX - sx) * k;
                                            y = oy + (e.clientY - sy) * k;
                                            paint();
                                        });
                                        function up() { down = false; crop.classList.remove('drag'); }
                                        crop.addEventListener('pointerup', up);
                                        crop.addEventListener('pointercancel', up);

                                        crop.addEventListener('wheel', function (e) {
                                            e.preventDefault();
                                            crop.classList.add('now');
                                            z = Math.max(1, Math.min(3, z * (e.deltaY < 0 ? 1.06 : 0.94)));
                                            paint();
                                            clearTimeout(crop.t);
                                            crop.t = setTimeout(function () { crop.classList.remove('now'); }, 120);
                                        }, { passive: false });

                                        crop.addEventListener('keydown', function (e) {
                                            var k = e.key, s = e.shiftKey ? 20 : 6;
                                            if (k === 'ArrowLeft') x += s;
                                            else if (k === 'ArrowRight') x -= s;
                                            else if (k === 'ArrowUp') y += s;
                                            else if (k === 'ArrowDown') y -= s;
                                            else if (k === '+' || k === '=') z = Math.min(3, z + 0.1);
                                            else if (k === '-') z = Math.max(1, z - 0.1);
                                            else return;
                                            e.preventDefault();
                                            paint();
                                        });

                                        zoom.addEventListener('input', function () { crop.classList.add('now'); z = zoom.value / 100; paint(); });
                                        zoom.addEventListener('change', function () { crop.classList.remove('now'); });
                                        rot.addEventListener('click', function () { r += 90; paint(); });
                                        pickBtn.addEventListener('click', function () { fileInput.click(); });

                                        fileInput.addEventListener('change', function () {
                                            var f = fileInput.files && fileInput.files[0];
                                            if (!f) return;
                                            var reader = new FileReader();
                                            reader.onload = function (ev) { loadPreviewSrc(ev.target.result); };
                                            reader.readAsDataURL(f);
                                        });

                                        applyBtn.addEventListener('click', function () {
                                            if (!activeImg) {
                                                pickBtn.click();
                                                return;
                                            }
                                            var size = 400;
                                            var canvas = document.createElement('canvas');
                                            canvas.width = size;
                                            canvas.height = size;
                                            var ctx = canvas.getContext('2d');
                                            var ratio = size / 240;

                                            ctx.save();
                                            ctx.translate(size / 2 + x * ratio, size / 2 + y * ratio);
                                            ctx.rotate((r * Math.PI) / 180);
                                            ctx.scale(z, z);

                                            var boxSize = 280 * ratio;
                                            var iw = activeImg.naturalWidth || 280;
                                            var ih = activeImg.naturalHeight || 280;
                                            var scaleCover = Math.max(boxSize / iw, boxSize / ih);
                                            var dw = iw * scaleCover;
                                            var dh = ih * scaleCover;
                                            ctx.drawImage(activeImg, -dw / 2, -dh / 2, dw, dh);
                                            ctx.restore();

                                            var dataUrl = canvas.toDataURL('image/png');
                                            canvas.toBlob(function (blob) {
                                                if (blob && typeof DataTransfer !== 'undefined') {
                                                    var croppedFile = new File([blob], 'avatar.png', { type: 'image/png' });
                                                    var dt = new DataTransfer();
                                                    dt.items.add(croppedFile);
                                                    fileInput.files = dt.files;
                                                }
                                            }, 'image/png');

                                            var applyVisual = function () {
                                                me.innerHTML = '<img src="' + dataUrl + '" alt="Preview">';
                                                var sidebarAvatar = document.querySelector('.col-md-4 img.rounded-circle');
                                                if (sidebarAvatar) sidebarAvatar.src = dataUrl;
                                                if (!rm) me.animate([{ transform: 'scale(1)' }, { transform: 'scale(1.15)' }, { transform: 'scale(1)' }], { duration: 420, easing: 'cubic-bezier(.34,1.5,.64,1)' });
                                                applyBtn.classList.add('ok');
                                                applyBtn.textContent = 'Đã áp dụng';
                                                setTimeout(function () {
                                                    if (root.isConnected) {
                                                        applyBtn.classList.remove('ok');
                                                        applyBtn.textContent = 'Áp dụng';
                                                    }
                                                }, 1600);
                                            };

                                            if (rm) { applyVisual(); return; }
                                            var fly = document.createElement('div');
                                            fly.className = 'u069-fly';
                                            fly.innerHTML = '<img src="' + dataUrl + '" style="width:100%;height:100%;object-fit:cover;">';
                                            fly.style.left = '0';
                                            fly.style.top = '0';
                                            fly.style.transformOrigin = '0 0';
                                            root.appendChild(fly);
                                            var fx = crop.offsetLeft + 20, fy = crop.offsetTop + 20;
                                            var tx = me.parentNode.offsetLeft + me.offsetLeft, ty = me.parentNode.offsetTop + me.offsetTop, k = 52 / 240;
                                            fly.animate([
                                                { transform: 'translate(' + fx + 'px,' + fy + 'px) scale(1)' },
                                                { transform: 'translate(' + tx + 'px,' + ty + 'px) scale(' + k + ')' }
                                            ], { duration: 600, easing: 'cubic-bezier(.6,0,.2,1)', fill: 'forwards' }).onfinish = function () {
                                                fly.remove();
                                                applyVisual();
                                            };
                                        });

                                        var initSrc = root.getAttribute('data-initial-avatar');
                                        if (initSrc) {
                                            loadPreviewSrc(initSrc);
                                            me.innerHTML = '<img src="' + initSrc + '" alt="Avatar">';
                                        } else {
                                            imgBox.innerHTML = fallbackSvg();
                                            paint();
                                        }
                                    })();
                                </script>
                            @endonce

                            <button type="submit" class="btn btn-brand px-4 py-2 fw-medium rounded-pill">Lưu thông tin</button>
                        </form>
                    </div>

                    <div class="card shadow-sm border-0 rounded-4 p-4">
                        <h5 class="mb-4 fw-bold">Đổi mật khẩu</h5>
                        <form action="{{ route('profile.password.update') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label text-muted fw-medium">Mật khẩu hiện tại</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <x-lucian-password name="password" label="Mật khẩu mới" placeholder="Tối thiểu 8 ký tự" :required="true" />
                            </div>

                            <div class="mb-4">
                                <label class="form-label text-muted fw-medium">Xác nhận mật khẩu mới</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-outline-brand px-4 py-2 fw-medium rounded-pill">Cập nhật mật khẩu</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
