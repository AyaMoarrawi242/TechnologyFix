@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.payrolls'))
@section('page-title', __('website.nav.payrolls'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.payrolls.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.payrolls.create')
            <a href="{{ route($routePrefix . 'hr.payrolls.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'الموظف' : 'Employee') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'الفترة' : 'Period') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'الراتب الأساسي' : 'Base salary') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'إجمالي المكافآت' : 'Total bonuses') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'إجمالي الخصومات' : 'Total deductions') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'صافي الراتب' : 'Net salary') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($payrolls as $payroll)
                        <tr>
                            <td>{{ $payroll->employee?->name ?? '—' }}</td>
                            <td>{{ $payroll->period() }}</td>
                            <td>{{ $payroll->base_salary !== null ? number_format((float) $payroll->base_salary, 2) : '—' }}</td>
                            <td>{{ $payroll->bonuses_total !== null ? number_format((float) $payroll->bonuses_total, 2) : '—' }}</td>
                            <td>{{ $payroll->deducations_total !== null ? number_format((float) $payroll->deducations_total, 2) : '—' }}</td>
                            <td>{{ $payroll->net_salary !== null ? number_format((float) $payroll->net_salary, 2) : '—' }}</td>
                            <td>{{ __('website.status.' . $payroll->status) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'hr.payrolls.show', $payroll) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.payrolls.edit', $payroll) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.payrolls.destroy', $payroll) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.payrolls.update')
                                        <a href="{{ route($routePrefix . 'hr.payrolls.edit', $payroll) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.payrolls.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.payrolls.destroy', $payroll) }}"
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
                            <td colspan="8" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $payrolls->links() }}
        </div>

    </div>
@endsection
