@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.deducations'))
@section('page-title', __('website.nav.deducations'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.deducations.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.deducations.create')
            <a href="{{ route($routePrefix . 'hr.deducations.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ __('website.fields.employee') }}</th>
                        <th>{{ __('website.fields.title') }}</th>
                        <th>{{ __('website.fields.type') }}</th>
                        <th>{{ __('website.fields.amount') }}</th>
                        <th>{{ __('website.fields.date') }}</th>
                        <th>{{ __('website.fields.notes') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deducations as $deducation)
                        <tr>
                            <td>{{ $deducation->employee?->name ?? '—' }}</td>
                            <td>{{ $deducation->title ?: '—' }}</td>
                            <td>{{ match ($deducation->type) { 'late' => __('website.hr.deducations.type.late'), 'absence' => __('website.hr.deducations.type.absence'), 'loan' => __('website.hr.deducations.type.loan'), 'penalty' => __('website.hr.deducations.type.penalty'), 'tax' => __('website.hr.deducations.type.tax'), 'other' => __('website.hr.deducations.type.other'), default => $deducation->type ?: '—' } }}</td>
                            <td>{{ $deducation->amount !== null ? number_format((float) $deducation->amount, 2) : '—' }}</td>
                            <td>{{ $deducation->date?->format('Y-m-d') ?? '—' }}</td>
                            <td>{{ $deducation->notes ? \Illuminate\Support\Str::limit($deducation->notes, 50) : '—' }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.deducations.edit', $deducation) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.deducations.destroy', $deducation) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.deducations.update')
                                        <a href="{{ route($routePrefix . 'hr.deducations.edit', $deducation) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.deducations.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.deducations.destroy', $deducation) }}"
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
            {{ $deducations->links() }}
        </div>

    </div>
@endsection
