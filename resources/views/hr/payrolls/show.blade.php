@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.hr.payrolls.show_title'))
@section('page-title', __('website.hr.payrolls.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $payroll->employee?->name ?? '—' }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'hr.payrolls.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'hr.payrolls.edit', $payroll) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('hr.payrolls.update')
                <a href="{{ route($routePrefix . 'hr.payrolls.edit', $payroll) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.employee') }}</dt>
                <dd>{{ $payroll->employee?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.period') }}</dt>
                <dd>{{ $payroll->period() }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.base_salary') }}</dt>
                <dd>{{ $payroll->base_salary !== null ? number_format((float) $payroll->base_salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.bonuses_total') }}</dt>
                <dd>{{ $payroll->bonuses_total !== null ? number_format((float) $payroll->bonuses_total, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.deducations_total') }}</dt>
                <dd>{{ $payroll->deducations_total !== null ? number_format((float) $payroll->deducations_total, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.net_salary') }}</dt>
                <dd>{{ $payroll->net_salary !== null ? number_format((float) $payroll->net_salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $payroll->status) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.paid_at') }}</dt>
                <dd>{{ $payroll->paid_at ? \Illuminate\Support\Carbon::parse($payroll->paid_at)->format('Y-m-d H:i') : '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $payroll->notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
