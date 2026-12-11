@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.repair-orders.edit_title'))
@section('page-title', __('website.repair-orders.edit_title'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.repair-orders.edit_title') }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.9rem">
                {{ __('website.repair-orders.edit_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'repair-orders.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form method="POST" action="{{ route($routePrefix . 'repair-orders.update', $repairOrder) }}">
        @csrf
        @method('PUT')
        @include('pages.repair-orders._form', [
            'repairOrder' => $repairOrder,
            'devices' => $devices,
            'employees' => $employees,
        ])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'repair-orders.show', $repairOrder) }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.show') }}
            </a>
            <a href="{{ route($routePrefix . 'repair-orders.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
