@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.departments'))
@section('page-title', __('website.nav.departments'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'hr.departments.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('hr.departments.create')
            <a href="{{ route($routePrefix . 'hr.departments.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'المدير' : 'Manager') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ (Multira::getCurrentLocale() === 'ar' ? 'الوصف' : 'Description') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $department)
                        <tr>
                            <td>{{ $department->name ?: '—' }}</td>
                            <td>{{ $department->manager?->name ?? '—' }}</td>
                            <td>{{ __('website.status.' . $department->status) }}</td>
                            <td>{{ $department->description ? \Illuminate\Support\Str::limit($department->description, 50) : '—' }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'hr.departments.edit', $department) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.departments.destroy', $department) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('hr.departments.update')
                                        <a href="{{ route($routePrefix . 'hr.departments.edit', $department) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('hr.departments.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'hr.departments.destroy', $department) }}"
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
                            <td colspan="5" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top:1rem">
            {{ $departments->links() }}
        </div>

    </div>
@endsection
