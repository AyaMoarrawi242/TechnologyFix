@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
    $qty = (int) $sparePart->quantity;
    $min = (int) ($sparePart->min_quantity ?? 5);
    $max = max($min, (int) ($sparePart->max_quantity ?? 20));
    $pct = (int) min(100, round(($qty / $max) * 100));
    $profit = (float) $sparePart->selling_price - (float) $sparePart->unit_cost;
    $margin = (float) $sparePart->selling_price > 0 ? round(($profit / (float) $sparePart->selling_price) * 100, 1) : 0;
@endphp
@extends($layout)
@section('title', __('website.spare-parts.show_title'))
@section('page-title', __('website.spare-parts.show_title'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $sparePart->name }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted)">{{ $sparePart->sku ?: '—' }}</p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'spare-parts.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'spare-parts.edit', $sparePart) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('spare-parts.update')
                <a href="{{ route($routePrefix . 'spare-parts.edit', $sparePart) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-sp-form-wrap">
        <div class="tf-sp-form-wrap__main">
            <div class="tf-panel">
                <dl class="tf-show-grid">
                    <div>
                        <dt>{{ __('website.fields.name') }}</dt>
                        <dd>{{ $sparePart->name }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.sku') }}</dt>
                        <dd>{{ $sparePart->sku ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.status') }}</dt>
                        <dd>{{ __('website.status.' . $sparePart->status) }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.quantity') }}</dt>
                        <dd>{{ $qty }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.min_level') }}</dt>
                        <dd>{{ $min }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.max_level') }}</dt>
                        <dd>{{ $max }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.unit_cost') }}</dt>
                        <dd>{{ number_format((float) $sparePart->unit_cost, 2) }}</dd>
                    </div>
                    <div>
                        <dt>{{ __('website.fields.selling_price') }}</dt>
                        <dd>{{ number_format((float) $sparePart->selling_price, 2) }}</dd>
                    </div>
                </dl>
            </div>
            <div class="tf-panel">
                <div class="tf-stock">
                    <div class="tf-stock__meta">
                        <span>{{ $pct }}%</span>
                        <span>/ {{ __('website.fields.min_level') }} {{ $min }}</span>
                    </div>
                    <div class="tf-stock__bar">
                        <div class="tf-stock__fill" style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            </div>
        </div>
        <aside class="tf-panel tf-inv-summary">
            <h3 class="tf-panel__title">{{ __('website.inventory.summary_title') }}</h3>
            <dl class="tf-inv-metrics">
                <div class="tf-inv-metrics__row tf-inv-metrics__row--profit">
                    <dt>{{ __('website.inventory.profit_per_unit') }}</dt>
                    <dd>{{ number_format($profit, 2) }}</dd>
                </div>
                <div class="tf-inv-metrics__row">
                    <dt>{{ __('website.inventory.margin_percent') }}</dt>
                    <dd>{{ $margin }}%</dd>
                </div>
                <div class="tf-inv-metrics__row">
                    <dt>{{ __('website.inventory.stock_value') }}</dt>
                    <dd>{{ number_format($qty * (float) $sparePart->unit_cost, 2) }}</dd>
                </div>
            </dl>
        </aside>
    </div>
@endsection
