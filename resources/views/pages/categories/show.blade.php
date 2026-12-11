@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.categories.show_title'))
@section('page-title', __('website.categories.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0 ;font-size:1.15rem">{{ $category->getTranslation('name') ?: $category->name }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'categories.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'categories.edit', $category) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('categories.update')
                <a href="{{ route($routePrefix . 'categories.edit', $category) }}" class="tf-btn tf-btn--primary">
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
                <dd>{{ $category->getTranslation('name') ?: $category->name }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $category->status) }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.description') }}</dt>
                <dd style="white-space:pre-wrap">{{ $category->getTranslation('description') ?: $category->description ?: '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.categories.products_title') }}</h3>
        @if ($category->products->isNotEmpty())
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>{{ __('website.fields.name') }}</th>
                            <th>{{ __('website.fields.price') }}</th>
                            <th>{{ __('website.fields.quantity') }}</th>
                            <th>{{ __('website.fields.status') }}</th>
                            <th>{{ __('website.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($category->products as $product)
                            <tr>
                                <td>{{ $product->getTranslation('name') ?: $product->name }}</td>
                                <td>{{ number_format((float) $product->price, 2) }}</td>
                                <td>{{ $product->quantity }}</td>
                                <td>{{ __('website.status.' . $product->status) }}</td>
                                <td>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'products.show', $product) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @else
                                        @canAbility('products.view')
                                        <a href="{{ route($routePrefix . 'products.show', $product) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                        @endcanAbility
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="tf-empty" style="margin:0">{{ __('website.categories.no_products') }}</p>
        @endif
    </div>
@endsection
