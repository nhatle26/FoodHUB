@extends('layouts.auth')

@section('title', 'Đăng nhập')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-0 vh-100">
        <div class="col-lg-7 d-none d-lg-block">
            <div class="bg-image">
                <div class="overlay-text">
                    <h1>Food<span>Hub</span></h1>
                    <p>Hương vị yêu thích, giao tận cửa nhà.</p>
                </div>
            </div>
        </div>

        <div class="col-lg-5 d-flex align-items-center justify-content-center bg-light">
            {{--
                From Uiverse.io by Smit-Prajapati - https://uiverse.io/Smit-Prajapati/swift-liger-76
                MIT License, Copyright (c) Smit-Prajapati (Smit Prajapati)
            --}}
            <div class="uiverse-login-card">
                <div class="uiverse-login-heading">Đăng Nhập</div>

                <form action="{{ route('login.post') }}" method="POST" class="uiverse-login-form" novalidate>
                    @csrf

                    @if(session('success'))
                        <div class="alert alert-success rounded-4 py-2 small mt-2 mb-0">{{ session('success') }}</div>
                    @endif

                    <input
                        required
                        class="uiverse-login-input @error('email') is-invalid @enderror"
                        type="email"
                        name="email"
                        id="email"
                        placeholder="E-mail"
                        value="{{ old('email') }}"
                    >
                    @error('email')
                        <div class="invalid-feedback d-block ps-2 mt-1">{{ $message }}</div>
                    @enderror

                    <div class="position-relative" style="margin-top: 15px;">
                        <input
                            required
                            class="uiverse-login-input mt-0 @error('password') is-invalid @enderror"
                            style="padding-right: 46px;"
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Mật khẩu"
                        >
                        <button
                            type="button"
                            id="toggleLoginPassword"
                            aria-label="Hiện mật khẩu"
                            aria-pressed="false"
                            style="position: absolute; right: 12px; top: 50%; transform: translateY(-50%); width: 34px; height: 34px; border: 0; background: transparent; color: #64748b; display: grid; place-items: center; cursor: pointer; border-radius: 10px;"
                        >
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2 12s3.8-6.5 10-6.5S22 12 22 12s-3.8 6.5-10 6.5S2 12 2 12Z"/>
                                <circle cx="12" cy="12" r="2.7"/>
                                <line id="loginEyeSlash" x1="4" y1="4" x2="20" y2="20" style="display:none;"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block ps-2 mt-1">{{ $message }}</div>
                    @enderror

                    <div class="uiverse-login-meta">
                        <div class="form-check mb-0">
                            <input class="form-check-input" type="checkbox" id="remember" name="remember">
                            <label class="form-check-label text-muted" for="remember">Ghi nhớ</label>
                        </div>
                        <span class="uiverse-login-forgot"><a href="#">Quên mật khẩu ?</a></span>
                    </div>

                    <input class="uiverse-login-submit" type="submit" value="Đăng Nhập">
                </form>

                <div class="uiverse-social-container">
                    <span class="uiverse-social-title">Hoặc đăng nhập với</span>
                    <div class="uiverse-social-accounts">
                        <button type="button" class="uiverse-social-button" aria-label="Đăng nhập với Google" title="Google">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 488 512">
                                <path d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z"></path>
                            </svg>
                        </button>
                        <button type="button" class="uiverse-social-button" aria-label="Đăng nhập với Apple" title="Apple">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                <path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 39.3 14.4 81.2c12.8 36.7 59 126.7 107.2 125.2 25.2-.6 43-17.9 75.8-17.9 31.8 0 48.3 17.9 76.4 17.9 48.6-.7 90.4-82.5 102.6-119.3-65.2-30.7-61.7-90-61.7-91.9zm-56.6-164.2c27.3-32.4 24.8-61.9 24-72.5-24.1 1.4-52 16.4-67.9 34.9-17.5 19.8-27.8 44.3-25.6 71.9 26.1 2 49.9-11.4 69.5-34.3z"></path>
                            </svg>
                        </button>
                        <button type="button" class="uiverse-social-button" aria-label="Đăng nhập với X" title="X">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                                <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <span class="uiverse-login-agreement">
                    Bạn chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a><br>
                    Bạn là chủ cửa hàng? <a href="{{ route('shop.create') }}">Đăng kí cửa hàng</a>
                </span>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pw = document.getElementById('password');
    const toggleBtn = document.getElementById('toggleLoginPassword');
    const slash = document.getElementById('loginEyeSlash');

    toggleBtn?.addEventListener('click', () => {
        if (!pw) return;
        const isHidden = pw.type === 'password';
        pw.type = isHidden ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', isHidden ? 'Ẩn mật khẩu' : 'Hiện mật khẩu');
        if (slash) slash.style.display = isHidden ? 'block' : 'none';
    });
});
</script>
@endsection
