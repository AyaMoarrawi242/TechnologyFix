@extends('layouts.front')

@section('title', ($product->getTranslation('name') ?: $product->name) . ' | ' . __('website.app.name'))

@section('content')
    @php
        $name = $product->getTranslation('name') ?: $product->name;
        $categoryName = $product->category?->getTranslation('name') ?: $product->category?->name;
        $hasImage = filled($product->image)
            && (str_starts_with($product->image, 'http') || str_starts_with($product->image, '/'));
    @endphp

    <section class="tf-store tf-store--detail">
        <a href="{{ route('catalog.index') }}" class="tf-store-back">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.front.store_back') }}
        </a>

        <div class="tf-store-detail">
            <div class="tf-store-detail__media">
                @if ($hasImage)
                    <img src="{{ $product->image }}" alt="{{ $name }}">
                @else
                    <div class="tf-store-card__ph tf-store-card__ph--lg">
                        <i class="fa-solid fa-mobile-screen-button"></i>
                    </div>
                @endif
            </div>
            <div class="tf-store-detail__info">
                @if ($categoryName)
                    <span class="tf-store-card__cat">{{ $categoryName }}</span>
                @endif
                <h1>{{ $name }}</h1>
                <p class="tf-store-detail__price">{{ number_format((float) $product->price, 2) }}</p>
                @if ($product->quantity > 0)
                    <p class="tf-store-detail__stock is-ok">{{ __('website.front.store_in_stock') }}</p>
                @else
                    <p class="tf-store-detail__stock is-out">{{ __('website.front.store_out_of_stock') }}</p>
                @endif
                <div class="tf-store-detail__desc">
                    {{ $product->getTranslation('description') ?: $product->description ?: __('website.front.store_no_description') }}
                </div>
            </div>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="tf-store">
            <h2 class="tf-store-related-title">{{ __('website.front.store_related') }}</h2>
            <div class="tf-store-grid">
                @foreach ($related as $item)
                    @php
                        $itemName = $item->getTranslation('name') ?: $item->name;
                        $itemHasImage = filled($item->image)
                            && (str_starts_with($item->image, 'http') || str_starts_with($item->image, '/'));
                    @endphp
                    <a href="{{ route('catalog.show', $item) }}" class="tf-store-card">
                        <div class="tf-store-card__media">
                            @if ($itemHasImage)
                                <img src="{{ $item->image }}" alt="{{ $itemName }}">
                            @else
                                <div class="tf-store-card__ph">
                                    <i class="fa-solid fa-mobile-screen-button"></i>
                                </div>
                            @endif
                        </div>
                        <div class="tf-store-card__body">
                            <h2>{{ $itemName }}</h2>
                            <div class="tf-store-card__foot">
                                <strong>{{ number_format((float) $item->price, 2) }}</strong>
                                <span>{{ __('website.front.store_view') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
@endsection
