@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
    $orders = $device->repairOrders;
@endphp
@extends($layout)
@section('title', __('website.devices.show_title'))
@section('page-title', __('website.devices.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0 ;font-size:1.15rem">
                {{ $device->brand }} {{ $device->model }}
            </h2>
            <p style="margin:0.35rem 0 0 ;color:var(--tf-muted)">
                {{ __('website.devices.type.' . $device->device_type) }}
                @if ($device->customer)
                    .{{ $device->customer->name }}
                @endif
            </p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'devices.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'devices.edit', $device) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('devices.update')
                <a href="{{ route($routePrefix . 'devices.edit', $device) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.customer') }}</dt>
                <dd>
                    @if ($device->customer)
                        <a href="{{ route($routePrefix . 'customers.show', $device->customer) }}">
                            {{ $device->customer->name }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>{{ __('website.fields.device_type') }}</dt>
                <dd>{{ __('website.devices.type.' . $device->device_type) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.brand') }}</dt>
                <dd>{{ $device->brand }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.model') }}</dt>
                <dd>{{ $device->model }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.serial_or_imei') }}</dt>
                <dd>{{ $device->serial_or_imei ?: '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $device->getTranslation('notes')?: '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.devices.repair_orders_title') }}</h3>
        @if ($orders->isNotEmpty())
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('website.fields.status') }}</th>
                            <th>{{ __('website.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $order->operation_number ?? $order->id }}</td>
                                <td>{{ __('website.status.' . $order->status) }}</td>
                                <td>
                                    <a href="{{ route($routePrefix . 'repair-orders.show', $order) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="tf-empty" style="margin:0">{{ __('website.devices.no_repair_orders') }}</p>
        @endif
    </div>
@endsection
