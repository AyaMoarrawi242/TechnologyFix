@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.employees'))
@section('page-title', __('website.nav.employees'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.employees.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.employees.create')
            <a href="{{ route($routePrefix . 'hr.employees.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
            @endcanAbility
        @endif
    </div>

    <div class="tf-panel">
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead>
                    <tr>
                        <th>{{ __('website.fields.name') }}</th>
                        <th>{{ __('website.fields.email') }}</th>
                        <th>{{ __('website.fields.phone') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'القسم' : 'Department') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'المسمى الوظيفي' : 'Job title') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $employee)
                        <tr>
                            <td>{{ $employee->name ?: '—' }}</td>
                            <td>{{ $employee->email ?: '—' }}</td>
                            <td>{{ $employee->phone ?: '—' }}</td>
                            <td>{{ $employee->department?->name ?? '—' }}</td>
                            <td>{{ $employee->job_title ?: '—' }}</td>
                            <td>{{ match ($employee->status) { 'active' => __('website.status.active'), 'inactive' => __('website.status.inactive'), 'on_leave' => (Multira::getCurrentLocale() === 'ar' ? 'في إجازة' : 'On leave'), 'terminated' => (Multira::getCurrentLocale() === 'ar' ? 'منتهي الخدمة' : 'Terminated'), default => $employee->status ?: '—' } }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'hr.employees.show', $employee) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.employees.edit', $employee) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.employees.destroy', $employee) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.employees.update')
                                        <a href="{{ route($routePrefix . 'hr.employees.edit', $employee) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.employees.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.employees.destroy', $employee) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                        @endcanAbility
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $employees->links() }}
        </div>

    </div>
@endsection
