@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.customers'))
@section('page-title', __('website.nav.customers'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'customers.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('customers.create')
            <a href="{{ route($routePrefix . 'customers.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ __('website.fields.notes') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $customer)
                        <tr>
                            <td>{{ $customer->getTranslation('name') }}</td>
                            <td>
                                @if ($customer->email)
                                    <a class="tf-contact-link"
                                        href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($customer->phone)
                                    <a class="tf-contact-link"
                                        href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $customer->notes ? \Illuminate\Support\Str::limit($customer->getTranslation('notes'), 50) : '—' }}
                            </td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'customers.show', $customer) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'customers.edit', $customer) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'customers.destroy', $customer) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('customers.update')
                                        <a href="{{ route($routePrefix . 'customers.edit', $customer) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('customers.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'customers.destroy', $customer) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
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
            {{ $customers->links() }}
        </div>

    </div>
@endsection
