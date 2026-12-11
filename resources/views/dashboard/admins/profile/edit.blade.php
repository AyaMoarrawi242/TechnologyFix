@extends('layouts.admin')

@section('title', __('website.nav.profile'))
@section('page-title', __('website.nav.profile'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.nav.profile') }}</h2>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="tf-panel" style="max-width:40rem">
            <h3 class="tf-sp-section-title">{{ __('website.nav.profile') }}</h3>

            <div class="tf-field">
                <label for="name">{{ __('website.fields.name') }} *</label>
                <input id="name" name="name" type="text" value="{{ old('name', $admin->name) }}" required
                    maxlength="255">
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="tf-field">
                <label for="email">{{ __('website.fields.email') }} *</label>
                <input id="email" name="email" type="email" value="{{ old('email', $admin->email) }}" required
                    maxlength="255" autocomplete="username">
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="tf-panel" style="max-width:40rem">
            <h3 class="tf-sp-section-title">{{ __('website.auth.password') }}</h3>
            <p class="tf-page-head__sub" style="margin-bottom:0.85rem">
                {{ __('website.profile.password_hint') }}
            </p>

            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="password">{{ __('website.auth.password') }}</label>
                    <input id="password" name="password" type="password" autocomplete="new-password">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="tf-field">
                    <label for="password_confirmation">{{ __('website.auth.password_confirmation') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password">
                </div>
            </div>
        </div>

        <div class="tf-form-actions">
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
