@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل طلب الإجازة' : 'Leave request details'))
@section('page-title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل طلب الإجازة' : 'Leave request details'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $leaveRequest->employee?->name ?? '—' }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'hr.leave-requests.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('hr.leave-requests.update')
                <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}" class="tf-btn tf-btn--primary">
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
                <dd>{{ $leaveRequest->employee?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'النوع' : 'Type') }}</dt>
                <dd>{{ match ($leaveRequest->type) { 'annual' => (Multira::getCurrentLocale() === 'ar' ? 'سنوية' : 'Annual'), 'sick' => (Multira::getCurrentLocale() === 'ar' ? 'مرضية' : 'Sick'), 'unpaid' => (Multira::getCurrentLocale() === 'ar' ? 'غير مدفوعة' : 'Unpaid'), 'emergency' => (Multira::getCurrentLocale() === 'ar' ? 'طارئة' : 'Emergency'), default => $leaveRequest->type ?: '—' } }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ البداية' : 'Start date') }}</dt>
                <dd>{{ $leaveRequest->start_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ النهاية' : 'End date') }}</dt>
                <dd>{{ $leaveRequest->end_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'عدد الأيام' : 'Days') }}</dt>
                <dd>{{ $leaveRequest->days ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $leaveRequest->status) }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'السبب' : 'Reason') }}</dt>
                <dd style="white-space:pre-wrap">{{ $leaveRequest->reason ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ المراجعة' : 'Reviewed at') }}</dt>
                <dd>{{ $leaveRequest->reviewed_at ? \Illuminate\Support\Carbon::parse($leaveRequest->reviewed_at)->format('Y-m-d H:i') : '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'ملاحظات المراجعة' : 'Review notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $leaveRequest->review_notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
