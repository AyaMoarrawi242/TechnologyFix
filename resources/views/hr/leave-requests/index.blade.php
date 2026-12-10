@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.leave_requests'))
@section('page-title', __('website.nav.leave_requests'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.leave-requests.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.leave-requests.create')
            <a href="{{ route($routePrefix . 'hr.leave-requests.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'النوع' : 'Type') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ البداية' : 'Start date') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ النهاية' : 'End date') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'عدد الأيام' : 'Days') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaveRequests as $leaveRequest)
                        <tr>
                            <td>{{ $leaveRequest->employee?->name ?? '—' }}</td>
                            <td>{{ match ($leaveRequest->type) { 'annual' => (Multira::getCurrentLocale() === 'ar' ? 'سنوية' : 'Annual'), 'sick' => (Multira::getCurrentLocale() === 'ar' ? 'مرضية' : 'Sick'), 'unpaid' => (Multira::getCurrentLocale() === 'ar' ? 'غير مدفوعة' : 'Unpaid'), 'emergency' => (Multira::getCurrentLocale() === 'ar' ? 'طارئة' : 'Emergency'), default => $leaveRequest->type ?: '—' } }}</td>
                            <td>{{ $leaveRequest->start_date?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $leaveRequest->end_date?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $leaveRequest->days ?? '—' }}</td>
                            <td>{{ __('website.status.' . $leaveRequest->status) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'hr.leave-requests.show', $leaveRequest) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.leave-requests.destroy', $leaveRequest) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.leave-requests.update')
                                        <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.leave-requests.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.leave-requests.destroy', $leaveRequest) }}"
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
            {{ $leaveRequests->links() }}
        </div>

    </div>
@endsection
