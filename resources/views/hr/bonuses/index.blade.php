@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.bonuses'))
@section('page-title', __('website.nav.bonuses'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.bonuses.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.bonuses.create')
            <a href="{{ route($routePrefix . 'hr.bonuses.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'العنوان' : 'Title') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'النوع' : 'Type') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'المبلغ' : 'Amount') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'التاريخ' : 'Date') }}</th>
                        <th>{{ __('website.fields.notes') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bonuses as $bonus)
                        <tr>
                            <td>{{ $bonus->employee?->name ?? '—' }}</td>
                            <td>{{ $bonus->title ?: '—' }}</td>
                            <td>{{ match ($bonus->type) { 'performance' => (Multira::getCurrentLocale() === 'ar' ? 'الأداء' : 'Performance'), 'overtime' => (Multira::getCurrentLocale() === 'ar' ? 'عمل إضافي' : 'Overtime'), 'holiday' => (Multira::getCurrentLocale() === 'ar' ? 'عطلة' : 'Holiday'), 'commission' => (Multira::getCurrentLocale() === 'ar' ? 'عمولة' : 'Commission'), 'other' => (Multira::getCurrentLocale() === 'ar' ? 'أخرى' : 'Other'), default => $bonus->type ?: '—' } }}</td>
                            <td>{{ $bonus->amount !== null ? number_format((float) $bonus->amount, 2) : '—' }}</td>
                            <td>{{ $bonus->date?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $bonus->notes ? \Illuminate\Support\Str::limit($bonus->notes, 50) : '—' }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.bonuses.edit', $bonus) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.bonuses.destroy', $bonus) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.bonuses.update')
                                        <a href="{{ route($routePrefix . 'hr.bonuses.edit', $bonus) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.bonuses.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.bonuses.destroy', $bonus) }}"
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
            {{ $bonuses->links() }}
        </div>

    </div>
@endsection
