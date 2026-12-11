@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل كشف الراتب' : 'Payroll details'))
@section('page-title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل كشف الراتب' : 'Payroll details'))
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
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'الموظف' : 'Employee') }}</dt>
                <dd>{{ $payroll->employee?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'الفترة' : 'Period') }}</dt>
                <dd>{{ $payroll->period() }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'الراتب الأساسي' : 'Base salary') }}</dt>
                <dd>{{ $payroll->base_salary !== null ? number_format((float) $payroll->base_salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'إجمالي المكافآت' : 'Total bonuses') }}</dt>
                <dd>{{ $payroll->bonuses_total !== null ? number_format((float) $payroll->bonuses_total, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'إجمالي الخصومات' : 'Total deductions') }}</dt>
                <dd>{{ $payroll->deducations_total !== null ? number_format((float) $payroll->deducations_total, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'صافي الراتب' : 'Net salary') }}</dt>
                <dd>{{ $payroll->net_salary !== null ? number_format((float) $payroll->net_salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $payroll->status) }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ الدفع' : 'Paid at') }}</dt>
                <dd>{{ $payroll->paid_at ? \Illuminate\Support\Carbon::parse($payroll->paid_at)->format('Y-m-d H:i') : '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $payroll->notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
