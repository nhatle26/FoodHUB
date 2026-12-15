@extends('layouts.auth')

@section('title', 'Đăng ký tài khoản')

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
                <div class="uiverse-login-heading">Đăng Ký</div>

                <form action="{{ route('register.post') }}" method="POST" class="uiverse-login-form" novalidate>
                    @csrf

                    <input
                        required
                        class="uiverse-login-input @error('name') is-invalid @enderror"
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Họ và Tên"
                        value="{{ old('name') }}"
                    >
                    @error('name')
                        <div class="invalid-feedback d-block ps-2 mt-1">{{ $message }}</div>
                    @enderror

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

                    <x-lucian-password
                        name="password"
                        input-id="password"
                        label="Mật khẩu"
                        placeholder="Mật khẩu (tối thiểu 8 ký tự)"
                        :show-label="false"
                        variant="uiverse"
                        :required="true"
                    />
                    @error('password')
                        <div class="invalid-feedback d-block ps-2 mt-1">{{ $message }}</div>
                    @enderror

                    <div class="u036 u036--uiverse" id="confirmPasswordWrap">
                        <div class="u036-box" id="confirmPasswordBox">
                            <input
                                required
                                class="u036-in"
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                placeholder="Xác nhận mật khẩu"
                                autocomplete="new-password"
                            >
                            <button
                                type="button"
                                class="u036-eye"
                                id="toggleConfirmPassword"
                                aria-label="Hiện xác nhận mật khẩu"
                                aria-pressed="false"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M2 12s3.8-6.5 10-6.5S22 12 22 12s-3.8 6.5-10 6.5S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="2.7"/>
                                    <line id="confirmEyeSlash" x1="4" y1="4" x2="20" y2="20" style="display:none;"/>
                                </svg>
                            </button>
                        </div>
                        <div id="confirmPasswordFeedback" class="confirm-pw-feedback" aria-live="polite"></div>
                    </div>

                    <input class="uiverse-login-submit" type="submit" value="Đăng Ký Ngay">
                </form>

                <div class="uiverse-social-container">
                    <span class="uiverse-social-title">Hoặc đăng ký với</span>
                    <div class="uiverse-social-accounts">
                        <button type="button" class="uiverse-social-button" aria-label="Đăng ký với Google" title="Google">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 488 512">
                                <path d="M488 261.8C488 403.3 391.1 504 248 504 110.8 504 0 393.2 0 256S110.8 8 248 8c66.8 0 123 24.5 166.3 64.9l-67.5 64.9C258.5 52.6 94.3 116.6 94.3 256c0 86.5 69.1 156.6 153.7 156.6 98.2 0 135-70.4 140.8-106.9H248v-85.3h236.1c2.3 12.7 3.9 24.9 3.9 41.4z"></path>
                            </svg>
                        </button>
                        <button type="button" class="uiverse-social-button" aria-label="Đăng ký với Apple" title="Apple">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 384 512">
                                <path d="M318.7 268.7c-.2-36.7 16.4-64.4 50-84.8-18.8-26.9-47.2-41.7-84.7-44.6-35.5-2.8-74.3 20.7-88.5 20.7-15 0-49.4-19.7-76.4-19.7C63.3 141.2 4 184.8 4 273.5q0 39.3 14.4 81.2c12.8 36.7 59 126.7 107.2 125.2 25.2-.6 43-17.9 75.8-17.9 31.8 0 48.3 17.9 76.4 17.9 48.6-.7 90.4-82.5 102.6-119.3-65.2-30.7-61.7-90-61.7-91.9zm-56.6-164.2c27.3-32.4 24.8-61.9 24-72.5-24.1 1.4-52 16.4-67.9 34.9-17.5 19.8-27.8 44.3-25.6 71.9 26.1 2 49.9-11.4 69.5-34.3z"></path>
                            </svg>
                        </button>
                        <button type="button" class="uiverse-social-button" aria-label="Đăng ký với X" title="X">
                            <svg class="uiverse-social-svg" xmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 512 512">
                                <path d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <span class="uiverse-login-agreement">
                    Đã có tài khoản? <a href="{{ route('login') }}">Đăng nhập</a><br>
                    Bạn muốn bán hàng trên FoodHUB? <a href="{{ route('shop.create') }}">Đăng ký đối tác Shop</a>
                </span>
            </div>
        </div>
    </div>
</div>

<style>
    .confirm-pw-feedback {
        min-height: 20px;
        margin-top: 6px;
        padding-left: 6px;
        font-size: 12.5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: color 0.2s ease;
    }
    .confirm-pw-feedback.is-match { color: #119C72; }
    .confirm-pw-feedback.is-mismatch { color: #dc2626; }
    #confirmPasswordBox.is-match {
        box-shadow: 0 0 0 1.5px #119C72, rgba(17, 156, 114, 0.14) 0px 8px 12px -4px;
    }
    #confirmPasswordBox.is-mismatch {
        box-shadow: 0 0 0 1.5px #dc2626, rgba(220, 38, 38, 0.14) 0px 8px 12px -4px;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const pw = document.getElementById('password');
    const confirmPw = document.getElementById('password_confirmation');
    const confirmBox = document.getElementById('confirmPasswordBox');
    const feedback = document.getElementById('confirmPasswordFeedback');
    const toggleBtn = document.getElementById('toggleConfirmPassword');
    const slash = document.getElementById('confirmEyeSlash');

    const updateMatchState = () => {
        if (!pw || !confirmPw || !confirmBox || !feedback) return;
        const pVal = pw.value;
        const cVal = confirmPw.value;

        confirmBox.classList.remove('is-match', 'is-mismatch');
        feedback.classList.remove('is-match', 'is-mismatch');

        if (!cVal) {
            feedback.textContent = '';
            return;
        }

        if (pVal === cVal) {
            confirmBox.classList.add('is-match');
            feedback.classList.add('is-match');
            feedback.innerHTML = '<i class="fas fa-check-circle"></i> Mật khẩu xác nhận trùng khớp';
        } else {
            confirmBox.classList.add('is-mismatch');
            feedback.classList.add('is-mismatch');
            feedback.innerHTML = '<i class="fas fa-times-circle"></i> Mật khẩu xác nhận chưa khớp';
        }
    };

    pw?.addEventListener('input', updateMatchState);
    confirmPw?.addEventListener('input', updateMatchState);

    toggleBtn?.addEventListener('click', () => {
        if (!confirmPw) return;
        const isHidden = confirmPw.type === 'password';
        confirmPw.type = isHidden ? 'text' : 'password';
        toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
        toggleBtn.setAttribute('aria-label', isHidden ? 'Ẩn xác nhận mật khẩu' : 'Hiện xác nhận mật khẩu');
        if (slash) slash.style.display = isHidden ? 'block' : 'none';
    });
});
</script>
@endsection