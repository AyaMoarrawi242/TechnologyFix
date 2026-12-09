@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل الموظف' : 'Employee details'))
@section('page-title', (Multira::getCurrentLocale() === 'ar' ? 'تفاصيل الموظف' : 'Employee details'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $employee->name }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'hr.employees.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'hr.employees.edit', $employee) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('hr.employees.update')
                <a href="{{ route($routePrefix . 'hr.employees.edit', $employee) }}" class="tf-btn tf-btn--primary">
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
                <dd>{{ $employee->name ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.email') }}</dt>
                <dd>{{ $employee->email ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.phone') }}</dt>
                <dd>{{ $employee->phone ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'العنوان' : 'Address') }}</dt>
                <dd>{{ $employee->address ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'حساب المستخدم' : 'User account') }}</dt>
                <dd>{{ $employee->user?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'القسم' : 'Department') }}</dt>
                <dd>{{ $employee->department?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'المسمى الوظيفي' : 'Job title') }}</dt>
                <dd>{{ $employee->job_title ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'مدير' : 'Is manager') }}</dt>
                <dd>{{ $employee->is_manager ? (Multira::getCurrentLocale() === 'ar' ? 'نعم' : 'Yes') : (Multira::getCurrentLocale() === 'ar' ? 'لا' : 'No') }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ التوظيف' : 'Hire date') }}</dt>
                <dd>{{ $employee->hire_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ (Multira::getCurrentLocale() === 'ar' ? 'الراتب' : 'Salary') }}</dt>
                <dd>{{ $employee->salary !== null ? number_format((float) $employee->salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ match ($employee->status) { 'active' => __('website.status.active'), 'inactive' => __('website.status.inactive'), 'on_leave' => (Multira::getCurrentLocale() === 'ar' ? 'في إجازة' : 'On leave'), 'terminated' => (Multira::getCurrentLocale() === 'ar' ? 'منتهي الخدمة' : 'Terminated'), default => $employee->status ?: '—' } }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $employee->notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
