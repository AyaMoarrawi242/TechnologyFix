@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.hr.departments.create_title'))
@section('page-title', __('website.hr.departments.create_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.hr.departments.create_title') }}</h2>
            <p style="margin:0.35rem ; color:var(--tf-muted) ; font-size:0.9rem">
                {{ __('website.hr.departments.create_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'hr.departments.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>
    <form id="departmentForm" method="POST" action="{{ route($routePrefix . 'hr.departments.store') }}">
        @csrf
        @include('hr.departments._form',['department' => $department])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'hr.departments.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
