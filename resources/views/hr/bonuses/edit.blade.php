@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.hr.bonuses.edit_title'))
@section('page-title', __('website.hr.bonuses.edit_title'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.hr.bonuses.edit_title') }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.9rem">
                {{ __('website.hr.bonuses.edit_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'hr.bonuses.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form id="bonusForm" method="POST" action="{{ route($routePrefix . 'hr.bonuses.update', $bonus) }}">
        @csrf
        @method('PUT')
        @include('hr.bonuses._form', ['bonus' => $bonus])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'hr.bonuses.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
