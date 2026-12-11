@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.invoices.edit_title'))
@section('page-title', __('website.invoices.edit_title'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ __('website.invoices.edit_title') }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.9rem">
                {{ __('website.invoices.edit_subtitle') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'invoices.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form method="POST" action="{{ route($routePrefix . 'invoices.update', $invoice) }}">
        @csrf
        @method('PUT')
        @include('pages.invoices._form', ['invoice' => $invoice, 'repairOrders' => $repairOrders])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'invoices.show', $invoice) }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.show') }}
            </a>
            <a href="{{ route($routePrefix . 'invoices.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
