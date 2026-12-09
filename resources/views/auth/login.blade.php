@extends('layouts.auth')

@section('title', __('website.auth.sign_in') . ' | TechnologyFix')

@section('content')
    @php
        $mode = $authMode ?? 'admin';
        $isStaff = $mode === 'staff';
        $textDir = Multira::getCurrentLocaleDirection();
    @endphp

    <div class="tf-auth-page">


        <div class="tf-auth-stack">
            <a href="{{ route('home') }}" class="tf-auth-back--corner">
                {{ __('website.front.back_home') }}
                <i class="fa-solid fa-arrow-{{ $textDir === 'rtl' ? 'right' : 'left' }}"></i>
            </a>
            {{-- dir=ltr يثبت حركة الفيديو؛ النصوص الداخلية تأخذ اتجاه اللغة --}}
            <div class="border-shell" dir="ltr">

                <div id="authCard" class="auth-card {{ $isStaff ? 'active' : '' }}">
                    <div class="auth-curtain" aria-hidden="true"></div>

                    {{-- Admin = طرف اليسار (مثل Login بالفيديو) --}}
                    <section class="form-box login" aria-label="{{ __('website.auth.admin_login') }}"
                        dir="{{ $textDir }}">
                        <h1 class="form-title">{{ __('website.auth.sign_in') }}</h1>
                        <p class="tf-auth-mode-label">{{ __('website.auth.admin_login') }}</p>

                        @if ($errors->any() && !$isStaff)
                            <div class="tf-auth-errors">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login.store', [], false) }}">
                            @csrf
                            <div class="input-box">
                                <input id="adminEmail" type="email" name="email"
                                    value="{{ !$isStaff ? old('email') : '' }}" required autofocus autocomplete="username"
                                    placeholder=" ">
                                <label for="adminEmail">{{ __('website.fields.email') }}</label>
                            </div>
                            <div class="input-box">
                                <input id="adminPassword" type="password" name="password" required
                                    autocomplete="current-password" placeholder=" ">
                                <label for="adminPassword">{{ __('website.auth.password') }}</label>
                            </div>
                            <label class="tf-auth-remember">
                                <input type="checkbox" name="remember">
                                <span>{{ __('website.auth.remember') }}</span>
                            </label>
                            <button type="submit" class="btn-submit">{{ __('website.auth.sign_in') }}</button>
                        </form>

                        <p class="switch-row">
                            {{ __('website.auth.are_you_staff') }}
                            <button type="button" class="switch-btn"
                                id="toStaff">{{ __('website.auth.staff_login') }}</button>
                        </p>
                    </section>

                    {{-- Staff = طرف اليمين بعد الحركة (مثل Register بالفيديو) --}}
                    <section class="form-box register" aria-label="{{ __('website.auth.staff_login') }}"
                        dir="{{ $textDir }}">
                        <h1 class="form-title">{{ __('website.auth.sign_in') }}</h1>
                        <p class="tf-auth-mode-label">{{ __('website.auth.staff_login') }}</p>

                        @if ($errors->any() && $isStaff)
                            <div class="tf-auth-errors">
                                @foreach ($errors->all() as $error)
                                    <div>{{ $error }}</div>
                                @endforeach
                            </div>
                        @endif

                        <form method="POST" action="{{ route('user.login.store', [], false) }}">
                            @csrf
                            <div class="input-box">
                                <input id="staffEmail" type="email" name="email"
                                    value="{{ $isStaff ? old('email') : '' }}" required autocomplete="username"
                                    placeholder=" ">
                                <label for="staffEmail">{{ __('website.fields.email') }}</label>
                            </div>
                            <div class="input-box">
                                <input id="staffPassword" type="password" name="password" required
                                    autocomplete="current-password" placeholder=" ">
                                <label for="staffPassword">{{ __('website.auth.password') }}</label>
                            </div>
                            <label class="tf-auth-remember">
                                <input type="checkbox" name="remember">
                                <span>{{ __('website.auth.remember') }}</span>
                            </label>
                            <button type="submit" class="btn-submit">{{ __('website.auth.sign_in') }}</button>
                        </form>

                        <p class="switch-row">
                            {{ __('website.auth.are_you_admin') }}
                            <button type="button" class="switch-btn"
                                id="toAdmin">{{ __('website.auth.admin_login') }}</button>
                        </p>
                    </section>

                    <aside class="info-content login" aria-hidden="{{ $isStaff ? 'true' : 'false' }}">
                        <h2 class="gold-heading">{{ __('website.auth.welcome_admin') }}</h2>
                        <p class="info-copy">{{ __('website.auth.welcome_admin_copy') }}</p>
                    </aside>

                    <aside class="info-content register" aria-hidden="{{ $isStaff ? 'false' : 'true' }}">
                        <h2 class="gold-heading">{{ __('website.auth.welcome_staff') }}</h2>
                        <p class="info-copy">{{ __('website.auth.welcome_staff_copy') }}</p>
                    </aside>
                </div>
            </div>
        </div>
    </div>

    <script>
        sessionStorage.removeItem('tf_splash_done');

        (function() {
            const card = document.getElementById('authCard');
            const adminBox = card.querySelector('.form-box.login');
            const staffBox = card.querySelector('.form-box.register');
            const adminInfo = card.querySelector('.info-content.login');
            const staffInfo = card.querySelector('.info-content.register');

            function setAuthMode(isStaff) {
                card.classList.toggle('active', isStaff);
                adminBox.inert = isStaff;
                staffBox.inert = !isStaff;
                adminInfo.setAttribute('aria-hidden', String(isStaff));
                staffInfo.setAttribute('aria-hidden', String(!isStaff));
                history.replaceState(null, '', isStaff ? '{{ url('/user/login') }}' : '{{ url('/admin/login') }}');
            }

            document.getElementById('toStaff')?.addEventListener('click', () => setAuthMode(true));
            document.getElementById('toAdmin')?.addEventListener('click', () => setAuthMode(false));
            setAuthMode({{ $isStaff ? 'true' : 'false' }});
        })();
    </script>
@endsection
