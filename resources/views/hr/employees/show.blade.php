@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.hr.employees.show_title'))
@section('page-title', __('website.hr.employees.show_title'))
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
                <dd>{{ $employee->getTranslation('name') ?: '—' }}</dd>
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
                <dt>{{ __('website.fields.address') }}</dt>
                <dd>{{ $employee->getTranslation('address') ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.user_account') }}</dt>
                <dd>{{ $employee->user?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.super_admin') }}</dt>
                <dd>{{ $employee->user?->super_admin ? __('website.common.yes') : __('website.common.no') }}</dd>
            </div>
            <div>
                <dt>{{ __('website.hr.employees.section.roles') }}</dt>
                <dd>
                    @if ($employee->user?->roles?->isNotEmpty())
                        {{ $employee->user->roles->pluck('name')->join(' · ') }}
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>{{ __('website.fields.department') }}</dt>
                <dd>{{ $employee->department?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.job_title') }}</dt>
                <dd>{{ $employee->getTranslation('job_title') ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.is_manager') }}</dt>
                <dd>{{ $employee->is_manager ? __('website.common.yes') : __('website.common.no') }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.hire_date') }}</dt>
                <dd>{{ $employee->hire_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.salary') }}</dt>
                <dd>{{ $employee->salary !== null ? number_format((float) $employee->salary, 2) : '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ match ($employee->status) { 'active' => __('website.status.active'), 'inactive' => __('website.status.inactive'), 'on_leave' => __('website.status.on_leave'), 'terminated' => __('website.status.terminated'), default => $employee->status ?: '—' } }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $employee->getTranslation('notes') ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
