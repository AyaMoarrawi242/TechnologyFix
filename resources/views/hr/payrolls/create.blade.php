@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', (Multira::getCurrentLocale() === 'ar' ? 'إضافة كشف راتب' : 'Add payroll'))
@section('page-title', (Multira::getCurrentLocale() === 'ar' ? 'إضافة كشف راتب' : 'Add payroll'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ (Multira::getCurrentLocale() === 'ar' ? 'إضافة كشف راتب' : 'Add payroll') }}</h2>
            <p style="margin:0.35rem ; color:var(--tf-muted) ; font-size:0.9rem">
                {{ (Multira::getCurrentLocale() === 'ar' ? 'أدخل بيانات كشف الراتب.' : 'Enter payroll information.') }}
            </p>
        </div>
        <a href="{{ route($routePrefix . 'hr.payrolls.index') }}" class="tf-btn tf-btn--ghost">
            <i class="fa-solid fa-arrow-left"></i>
            {{ __('website.actions.back') }}
        </a>
    </div>
    <form id="payrollForm" method="POST" action="{{ route($routePrefix . 'hr.payrolls.store') }}">
        @csrf
        @include('hr.payrolls._form',['payroll' => $payroll])
        <div class="tf-form-actions">
            <a href="{{ route($routePrefix . 'hr.payrolls.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.cancel') }}
            </a>
            <button type="submit" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-check"></i>
                {{ __('website.actions.save') }}
            </button>
        </div>
    </form>
@endsection
