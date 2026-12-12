<!DOCTYPE html>
<html lang="{{ Multira::getCurrentLocale() }}" dir="{{ Multira::getCurrentLocaleDirection() }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('website.app.name'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="tf-front-body">
    <header class="tf-front-nav">
        <a href="{{ route('home') }}" class="tf-front-nav__brand">
            <i class="fa-solid fa-screwdriver-wrench"></i>
            <span>TechnologyFix</span>
        </a>

        <nav class="tf-front-nav__links">
            <a href="{{ route('catalog.index') }}">{{ __('website.front.store') }}</a>
            <a href="{{ route('tracking.index') }}">{{ __('website.front.track') }}</a>
            <x-multira-switcher />
            <a href="{{ route('login') }}" class="tf-front-nav__portal">{{ __('website.front.team_portal') }}</a>
        </nav>
    </header>

    <main>
        @unless (request()->routeIs('tracking.*'))
            @if (session('success'))
                <div class="tf-front-flash tf-front-flash--ok">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="tf-front-flash tf-front-flash--err">{{ session('error') }}</div>
            @endif
        @endunless
        @yield('content')
    </main>

    <footer class="tf-front-footer">
        <div>
            <strong>TechnologyFix</strong>
            <p>{{ __('website.front.footer_tag') }}</p>
        </div>
        <div class="tf-front-footer__links">
            <a href="{{ route('catalog.index') }}">{{ __('website.front.store') }}</a>
            <a href="{{ route('tracking.index') }}">{{ __('website.front.track') }}</a>
            <a href="{{ route('login') }}">{{ __('website.front.team_portal') }}</a>
        </div>
    </footer>
</body>

</html>
