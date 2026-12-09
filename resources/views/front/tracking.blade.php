@extends('layouts.front')

@section('title', __('website.front.track') . ' | TechnologyFix')

@section('content')
    @unless (isset($repairOrder))
        <section class="tf-tracking-hero">
            <div class="tf-tracking-hero__haikei"
                style="background-image: url('{{ asset('images/circle-scatter-haikei (2).svg') }}')" aria-hidden="true"></div>
            <div class="tf-hero__overlay"></div>
            <div class="tf-tracking-hero__content">
                <h1 class="tf-hero__title">{{ __('website.front.track') }}</h1>
                <p class="tf-hero__sub">{{ __('website.front.track_band_sub') }}</p>
                @if (session('error'))
                    <div class="tf-front-flash tf-front-flash--err tf-tracking__alert" role="alert">
                        {{ session('error') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('tracking.search') }}" class="tf-tracking__form">
                    @csrf
                    <div class="tf-field">
                        <label for="operation_number">{{ __('website.front.operation_number') }}</label>
                        <input id="operation_number" type="text" name="operation_number"
                            value="{{ old('operation_number', $repairOrder->operation_number ?? '') }}" placeholder="TF-0001"
                            required autocomplete="off">
                        @error('operation_number')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="tf-hero__cta">{{ __('website.front.track_cta') }}</button>
                </form>
            </div>
        </section>
    @endunless

    @isset($repairOrder)
        <section class="tf-section tf-tracking">
            <div class="tf-page-head" style="max-width:720px;margin:0 auto 1rem;padding:0 1rem;">
                <h2 class="tf-hero__title" style="font-size:1.35rem;margin:0">{{ __('website.front.track') }}</h2>
                <a href="{{ route('tracking.index') }}" class="tf-btn tf-btn--ghost">
                    {{ __('website.front.track_new_search') }}
                </a>
            </div>
            <div class="tf-panel tf-tracking__result">
                <h2 class="tf-panel__title">{{ $repairOrder->operation_number }}</h2>

                <div class="tf-tracking__meta">
                    <div>
                        <span>{{ __('website.nav.customers') }}</span>
                        <strong>{{ $repairOrder->device?->customer?->name ?? '—' }}</strong>
                    </div>
                    <div>
                        <span>{{ __('website.nav.devices') }}</span>
                        <strong>{{ trim(($repairOrder->device?->brand ?? '') . ' ' . ($repairOrder->device?->model ?? '')) ?: '—' }}</strong>
                    </div>
                    <div>
                        <span>{{ __('website.front.status_label') }}</span>
                        <strong>{{ __('website.status.' . $repairOrder->status) }}</strong>
                    </div>
                </div>

                @if ($repairOrder->expected_ready_at)
                    <p class="tf-tracking__expected">
                        <span>{{ __('website.front.expected_ready') }}</span>
                        <strong>{{ $repairOrder->expected_ready_at->format('Y-m-d H:i') }}</strong>
                    </p>
                @endif

                <h3 class="tf-tracking__stepper-title">{{ __('website.front.tracking_progress') }}</h3>
                @include('front.partials.tracking-stepper', ['repairOrder' => $repairOrder])
            </div>
        </section>
    @endisset
@endsection
