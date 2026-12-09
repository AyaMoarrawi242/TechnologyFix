@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.customers.create_title'))
@section('page-title', __('website.customers.create_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.customers.create_title') }}</h2>
            <p style="margin:0.35rem ; color:var(--tf-muted) ; font-size:0.9rem">
                {{ __('website.customers.create_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'customers.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>
    <form id="customerForm" method="POST" action="{{ route($routePrefix . 'customers.store') }}">
        @csrf
        @include('pages.customers._form',['customer' => $customer])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'customers.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
