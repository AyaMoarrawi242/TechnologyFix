@extends('layouts.front')

@section('title', __('website.front.hero_title') . ' | ' . __('website.app.name'))

@section('content')
    <section class="tf-hero">
        <div class="tf-hero__overlay"></div>
        <div class="tf-hero__content">
            <p class="tf-hero__brand">TechnologyFix</p>
            <h1 class="tf-hero__title">{{ __('website.front.hero_title') }}</h1>
            <p class="tf-hero__sub">{{ __('website.front.hero_sub') }}</p>
            <div class="tf-hero__actions">
                <a href="{{ route('catalog.index') }}" class="tf-hero__cta">{{ __('website.front.store_cta') }}</a>
                <a href="{{ route('tracking.index') }}" class="tf-hero__cta tf-hero__cta--ghost">{{ __('website.front.track_cta') }}</a>
            </div>
        </div>
    </section>

    <section class="tf-section">
        <h2 class="tf-section__title">{{ __('website.front.how_title') }}</h2>
        <p class="tf-section__sub">{{ __('website.front.how_sub') }}</p>
        <div class="tf-steps">
            <article class="tf-step">
                <span class="tf-step__num">1</span>
                <h3>{{ __('website.front.step1_title') }}</h3>
                <p>{{ __('website.front.step1_copy') }}</p>
            </article>
            <article class="tf-step">
                <span class="tf-step__num">2</span>
                <h3>{{ __('website.front.step2_title') }}</h3>
                <p>{{ __('website.front.step2_copy') }}</p>
            </article>
            <article class="tf-step">
                <span class="tf-step__num">3</span>
                <h3>{{ __('website.front.step3_title') }}</h3>
                <p>{{ __('website.front.step3_copy') }}</p>
            </article>
        </div>
    </section>

    <section class="tf-section tf-section--alt">
        <h2 class="tf-section__title">{{ __('website.front.services_title') }}</h2>
        <p class="tf-section__sub">{{ __('website.front.services_sub') }}</p>
        <div class="tf-services">
            <article class="tf-service">
                <i class="fa-solid fa-mobile-screen-button"></i>
                <h3>{{ __('website.front.service_phones') }}</h3>
            </article>
            <article class="tf-service">
                <i class="fa-solid fa-laptop"></i>
                <h3>{{ __('website.front.service_laptops') }}</h3>
            </article>
            <article class="tf-service">
                <i class="fa-solid fa-stethoscope"></i>
                <h3>{{ __('website.front.service_diagnosis') }}</h3>
            </article>
        </div>
    </section>

    <section class="tf-section tf-track-band">
        <div>
            <h2 class="tf-section__title">{{ __('website.front.store_band_title') }}</h2>
            <p class="tf-section__sub">{{ __('website.front.store_band_sub') }}</p>
        </div>
        <a href="{{ route('catalog.index') }}" class="tf-hero__cta">{{ __('website.front.store_cta') }}</a>
    </section>

    <section class="tf-section tf-track-band">
        <div>
            <h2 class="tf-section__title">{{ __('website.front.track_band_title') }}</h2>
            <p class="tf-section__sub">{{ __('website.front.track_band_sub') }}</p>
        </div>
        <a href="{{ route('tracking.index') }}" class="tf-hero__cta">{{ __('website.front.track_cta') }}</a>
    </section>
@endsection
