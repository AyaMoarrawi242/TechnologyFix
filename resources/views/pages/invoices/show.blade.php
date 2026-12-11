@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.invoices.show_title'))
@section('page-title', __('website.invoices.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0 ;font-size:1.15rem">{{ $invoice->invoice_number }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'invoices.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'invoices.edit', $invoice) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('invoices.update')
                <a href="{{ route($routePrefix . 'invoices.edit', $invoice) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <h3 class="tf-sp-section-title">{{ __('website.invoices.section.basic') }}</h3>
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.invoice_number') }}</dt>
                <dd>{{ $invoice->invoice_number }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.repair_order') }}</dt>
                <dd>{{ $invoice->repairOrder?->operation_number ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.customer') }}</dt>
                <dd>{{ $invoice->repairOrder?->device?->customer?->name ?? '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.invoices.section.costs') }}</h3>
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.labor_cost') }}</dt>
                <dd>{{ number_format((float) $invoice->labor_cost, 2) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.parts_cost') }}</dt>
                <dd>{{ number_format((float) $invoice->parts_cost, 2) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.total_amount') }}</dt>
                <dd>{{ number_format((float) $invoice->total_amount, 2) }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.invoices.section.payment') }}</h3>
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.payment_status') }}</dt>
                <dd>{{ __('website.status.' . $invoice->payment_status) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.payment_method') }}</dt>
                <dd>{{ __('website.invoices.method.' . $invoice->payment_method) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.paid_amount') }}</dt>
                <dd>{{ number_format((float) $invoice->paid_amount, 2) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.paid_at') }}</dt>
                <dd>{{ $invoice->paid_at?->format('Y-m-d H:i') ?? '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.payment_notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $invoice->getTranslation('payment_notes') ?: $invoice->payment_notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>

@endsection
