<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FoodHUB - Khám phá món ngon')</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }
        main {
            flex: 1; /* Đẩy footer xuống cuối trang */
        }
        .navbar-brand span {
            color: var(--brand-color);
        }
    </style>
    @yield('styles')
</head>
<body>

    @include('layouts.partials.header')
    @include('layouts.partials.toast')

    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.ai_chatbot')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleInput = document.getElementById('darkModeSwitch');
            const rootElement = document.documentElement;

            const applyTheme = (theme) => {
                rootElement.setAttribute('data-bs-theme', theme);
                localStorage.setItem('theme', theme);
                if (toggleInput) {
                    toggleInput.checked = theme === 'dark';
                }
            };

            const savedTheme = localStorage.getItem('theme') || 'light';
            applyTheme(savedTheme);

            toggleInput?.addEventListener('change', () => {
                applyTheme(toggleInput.checked ? 'dark' : 'light');
            });
        });
    </script>
    @yield('scripts')
</body>
</html>