@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.spare-parts.edit_title'))
@section('page-title', __('website.spare-parts.edit_title'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.spare-parts.edit_title') }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.9rem">
                {{ __('website.spare-parts.edit_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'spare-parts.index') }}" class="tf-btn tf-btn--ghost">
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form id="sparePartForm" method="POST" action="{{ route($routePrefix . 'spare-parts.update', $sparePart) }}">
        @csrf
        @method('PUT')
        <div class="tf-sp-form-wrap">
            <div class="tf-sp-form-wrap__main">
                @include('pages.spare-parts._form', ['sparePart' => $sparePart])
                <div class="tf-form-actions">
                    <a href="{{ route($routePrefix . 'spare-parts.show', $sparePart) }}" class="tf-btn tf-btn--ghost">
                        {{ __('website.actions.show') }}
                    </a>
                    <a href="{{ route($routePrefix . 'spare-parts.index') }}" class="tf-btn tf-btn--ghost">
                        {{ __('website.actions.cancel') }}
                    </a>
                    <button type="submit" class="tf-btn tf-btn--primary">
                        {{ __('website.actions.save') }}
                    </button>
                </div>
            </div>
            @include('pages.spare-parts._inventory-summary')
        </div>
    </form>

    @include('pages.spare-parts._inventory-summary-script')
@endsection
