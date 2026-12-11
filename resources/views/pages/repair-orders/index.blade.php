@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.repair_orders'))
@section('page-title', __('website.nav.repair_orders'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'repair-orders.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('repair-orders.create')
            <a href="{{ route($routePrefix . 'repair-orders.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ __('website.fields.operation_number') }}</th>
                        <th>{{ __('website.fields.device') }}</th>
                        <th>{{ __('website.fields.customer') }}</th>
                        <th>{{ __('website.fields.employee') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.fields.expected_ready_at') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($repairOrders as $order)
                        <tr>
                            <td>{{ $order->operation_number ?: '—' }}</td>
                            <td>
                                @if ($order->device)
                                    <a class="tf-contact-link"
                                        href="{{ route($routePrefix . 'devices.show', $order->device) }}">
                                        {{ $order->device->brand }} {{ $order->device->model }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>
                                @if ($order->device?->customer)
                                    <a class="tf-contact-link"
                                        href="{{ route($routePrefix . 'customers.show', $order->device->customer) }}">
                                        {{ $order->device->customer->name }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $order->employee?->name ?: '—' }}</td>
                            <td>{{ __('website.status.' . $order->status) }}</td>
                            <td>{{ $order->expected_ready_at?->format('Y-m-d H:i') ?: '—' }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'repair-orders.show', $order) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'repair-orders.edit', $order) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'repair-orders.destroy', $order) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('repair-orders.update')
                                        <a href="{{ route($routePrefix . 'repair-orders.edit', $order) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('repair-orders.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'repair-orders.destroy', $order) }}"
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
                            <td colspan="7" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem">{{ $repairOrders->links() }}</div>
    </div>
@endsection
