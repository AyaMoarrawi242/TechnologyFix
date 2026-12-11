@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.products.show_title'))
@section('page-title', __('website.products.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0 ;font-size:1.15rem">{{ $product->getTranslation('name') ?: $product->name }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'products.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'products.edit', $product) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('products.update')
                <a href="{{ route($routePrefix . 'products.edit', $product) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.name') }}</dt>
                <dd>{{ $product->getTranslation('name') ?: $product->name }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.category') }}</dt>
                <dd>{{ $product->category ? ($product->category->getTranslation('name') ?: $product->category->name) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.price') }}</dt>
                <dd>{{ number_format((float) $product->price, 2) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.quantity') }}</dt>
                <dd>{{ $product->quantity }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $product->status) }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.image') }}</dt>
                <dd style="white-space:pre-wrap">{{ $product->image ?: '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.description') }}</dt>
                <dd style="white-space:pre-wrap">{{ $product->getTranslation('description') ?: $product->description ?: '—' }}</dd>
            </div>
        </dl>
    </div>

@endsection
