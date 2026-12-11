<header class="tf-topbar">
    <div class="tf-topbar__left">
        <button type="button" class="tf-menu-btn" @click="navOpen = !navOpen" :aria-expanded="navOpen.toString()"
            aria-label="Menu">
            <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="tf-topbar__title">@yield('page-title', __('website.nav.dashboard'))</h1>
    </div>

    <div class="tf-topbar__right">
        <x-multira-switcher />

        <a href="{{ route('admin.profile.edit') }}" class="tf-topbar__profile">
            <i class="fa-solid fa-circle-user"></i>
            <span>{{ auth('admin')->user()->name ?? 'Admin' }}</span>
        </a>

        <form method="POST" action="{{ route('admin.logout') }}" class="tf-topbar__logout-form">
            @csrf
            <button type="submit" class="tf-btn tf-btn--ghost tf-topbar__logout" title="{{ __('website.auth.logout') }}">
                <i class="fa-solid fa-right-from-bracket"></i>
                <span>{{ __('website.auth.logout') }}</span>
            </button>
        </form>
    </div>
</header>
