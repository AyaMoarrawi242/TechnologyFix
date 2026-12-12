<!DOCTYPE html>
<html lang="{{ Multira::getCurrentLocale() }}" dir="{{ Multira::getCurrentLocaleDirection() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('website.app.name'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="tf-body">
    {{-- Splash Intro --}}
    <div id="tf-splash" class="tf-splash" aria-hidden="true">
        <div class="tf-splash__icon">
            <i class="fa-solid fa-screwdriver-wrench"></i>
        </div>
    </div>

    <div class="tf-app" id="tf-app" hidden x-data="{ navOpen: false }" @keydown.escape.window="navOpen = false">

        <div class="tf-sidebar-backdrop" x-show="navOpen" x-transition.opacity @click="navOpen = false"></div>
        @include('partials.admin-sidebar')

        <div class="tf-main">
            @include('partials.admin-topbar')

            <main class="tf-content"
                data-saving-label="{{ __('website.actions.saving') }}"
                data-deleting-label="{{ __('website.actions.deleting') }}">
                @if (session('success'))
                    <div class="tf-alert tf-alert--success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="tf-alert tf-alert--error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
    <script>
        (function() {
            const splash = document.getElementById('tf-splash');
            const app = document.getElementById('tf-app');
            const key = 'tf_splash_done';
            const oncePerSession = true;

            function showApp() {
                if (splash) splash.classList.add('is-done');
                if (app) app.hidden = false;
            }

            if (oncePerSession && sessionStorage.getItem(key)) {
                showApp();
                if (splash) splash.remove();
                return;
            }

            requestAnimationFrame(() => {
                splash?.classList.add('is-play'); // حركة واحدة: دخول + وقفة + دوران
                setTimeout(() => {
                    if (oncePerSession) sessionStorage.setItem(key, '1');
                    showApp();
                    setTimeout(() => splash?.remove(), 400);
                }, 2800);
            });
        })();
    </script>
</body>

</html>
