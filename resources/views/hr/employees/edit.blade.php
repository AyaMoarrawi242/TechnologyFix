@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', (Multira::getCurrentLocale() === 'ar' ? 'تعديل الموظف' : 'Edit employee'))
@section('page-title', (Multira::getCurrentLocale() === 'ar' ? 'تعديل الموظف' : 'Edit employee'))

@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ (Multira::getCurrentLocale() === 'ar' ? 'تعديل الموظف' : 'Edit employee') }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.9rem">
                {{ (Multira::getCurrentLocale() === 'ar' ? 'حدّث بيانات الموظف.' : 'Update employee information.') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'hr.employees.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>

    <form id="employeeForm" method="POST" action="{{ route($routePrefix . 'hr.employees.update', $employee) }}">
        @csrf
        @method('PUT')
        @include('hr.employees._form', ['employee' => $employee])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'hr.employees.show', $employee) }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.show') }}
            </a>
            <a href="{{ route($routePrefix . 'hr.employees.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
