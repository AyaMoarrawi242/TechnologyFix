@extends('layouts.front')

@section('title', __('website.front.store_title') . ' | ' . __('website.app.name'))

@section('content')
    <section class="tf-store-hero">
        <div class="tf-store-hero__inner">
            <p class="tf-store-hero__eyebrow">TechnologyFix</p>
            <h1>{{ __('website.front.store_title') }}</h1>
            <p>{{ __('website.front.store_sub') }}</p>
        </div>
    </section>

    <section class="tf-store">
        <form method="GET" action="{{ route('catalog.index') }}" class="tf-store-filters">
            <label class="tf-store-filters__field tf-store-filters__field--grow">
                <span>{{ __('website.actions.search') }}</span>
                <input name="q" type="search" value="{{ request('q') }}"
                    placeholder="{{ __('website.front.store_search_placeholder') }}">
            </label>
            <label class="tf-store-filters__field">
                <span>{{ __('website.fields.category') }}</span>
                <select name="category">
                    <option value="">{{ __('website.common.all') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->getTranslation('name') ?: $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>
            <div class="tf-store-filters__actions">
                <button type="submit" class="tf-store-btn">{{ __('website.actions.search') }}</button>
                @if (request()->filled('q') || request()->filled('category'))
                    <a href="{{ route('catalog.index') }}" class="tf-store-btn tf-store-btn--ghost">
                        {{ __('website.actions.cancel') }}
                    </a>
                @endif
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="tf-store-empty">
                <i class="fa-solid fa-box-open"></i>
                <p>{{ __('website.front.store_empty') }}</p>
            </div>
        @else
            <div class="tf-store-grid">
                @foreach ($products as $product)
                    @php
                        $name = $product->getTranslation('name') ?: $product->name;
                        $categoryName = $product->category?->getTranslation('name') ?: $product->category?->name;
                        $hasImage = filled($product->image)
                            && (str_starts_with($product->image, 'http') || str_starts_with($product->image, '/'));
                    @endphp
                    <a href="{{ route('catalog.show', $product) }}" class="tf-store-card">
                        <div class="tf-store-card__media">
                            @if ($hasImage)
                                <img src="{{ $product->image }}" alt="{{ $name }}">
                            @else
                                <div class="tf-store-card__ph">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>
                            @endif
                        </div>
                        <div class="tf-store-card__body">
                            @if ($categoryName)
                                <span class="tf-store-card__cat">{{ $categoryName }}</span>
                            @endif
                            <h2>{{ $name }}</h2>
                            <div class="tf-store-card__foot">
                                <strong>{{ number_format((float) $product->price, 2) }}</strong>
                                <span>{{ __('website.front.store_view') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            @if ($products->hasPages())
                <div class="tf-store-pager">
                    {{ $products->links() }}
                </div>
            @endif
        @endif
    </section>
@endsection
