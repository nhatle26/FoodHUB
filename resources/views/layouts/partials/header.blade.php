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
                <label class="uiverse-theme-switch" title="Đổi giao diện Sáng / Tối">
                    <input type="checkbox" id="darkModeSwitch" aria-label="Đổi giao diện Sáng Tối">
                    <span class="uiverse-slider">
                        <i class="fas fa-sun uiverse-icon-sun"></i>
                        <i class="fas fa-moon uiverse-icon-moon"></i>
                    </span>
                </label>

                @auth
                    @if(Auth::user()->role === 'customer')
                        <a href="{{ route('customer.orders.index') }}" class="position-relative text-dark text-decoration-none me-1" title="Đơn hàng của tôi">
                            <i class="fas fa-receipt fs-5"></i>
                        </a>
                    @endif

                    <div class="dropdown">
                        <a class="text-decoration-none text-dark dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="me-2 fw-medium">
                                {{ Auth::user()->customer?->full_name ?? (Auth::user()->shop?->name ?? Auth::user()->email) }}
                            </span>
                            @php
                                $avatarUrl = Auth::user()->customer?->avatar ?? (Auth::user()->shop?->details?->logo ?? null);
                                $displayName = Auth::user()->customer?->full_name ?? (Auth::user()->shop?->name ?? Auth::user()->email);
                            @endphp
                            @if($avatarUrl)
                                <img src="{{ asset('storage/' . $avatarUrl) }}" class="rounded-circle shadow-sm" width="38" height="38" style="object-fit: cover;" alt="Avatar">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($displayName) }}&background=ff5a36&color=fff" class="rounded-circle shadow-sm" width="38" height="38" alt="Avatar">
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 rounded-3">
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('profile') }}">
                                    <i class="fas fa-user-circle text-muted me-2"></i> Hồ sơ cá nhân
                                </a>
                            </li>
                            @if(Auth::user()->role === 'customer')
                            <li>
                                <a class="dropdown-item py-2" href="{{ route('customer.orders.index') }}">
                                    <i class="fas fa-receipt text-muted me-2"></i> Đơn hàng của tôi
                                </a>
                            </li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button class="dropdown-item py-2 text-brand" type="submit">
                                        <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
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
