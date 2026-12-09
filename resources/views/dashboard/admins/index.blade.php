@extends('layouts.admin')

@section('title', 'Admin Dashboard')
@section('page-title', __('website.nav.dashboard'))

@section('content')
    <div class="tf-stats">
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.customers') }}</div>
            <div class="tf-stat__value">{{ $customersCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.devices') }}</div>
            <div class="tf-stat__value">{{ $devicesCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.orders') }}</div>
            <div class="tf-stat__value">{{ $repairOrdersCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.invoices') }}</div>
            <div class="tf-stat__value">{{ $invoicesCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.employees') }}</div>
            <div class="tf-stat__value">{{ $employeesCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.products') }}</div>
            <div class="tf-stat__value">{{ $productsCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.today_orders') }}</div>
            <div class="tf-stat__value">{{ $todayOrders }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.today_revenue') }}</div>
            <div class="tf-stat__value">{{ number_format($todayRevenue, 2) }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.month_revenue') }}</div>
            <div class="tf-stat__value">{{ number_format($monthRevenue, 2) }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.unpaid') }}</div>
            <div class="tf-stat__value">{{ $unpaidInvoices }}</div>
        </div>
    </div>

    <div class="tf-stats">
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.status.received') }}</div>
            <div class="tf-stat__value">{{ $ordersReceived }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.status.repairing') }}</div>
            <div class="tf-stat__value">{{ $ordersRepairing }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.status.waiting_parts') }}</div>
            <div class="tf-stat__value">{{ $ordersWaitingParts }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.status.ready') }}</div>
            <div class="tf-stat__value">{{ $ordersReady }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.status.delivered') }}</div>
            <div class="tf-stat__value">{{ $ordersDelivered }}</div>
        </div>
    </div>

    <div class="tf-grid-2">
        <div class="tf-panel">
            <h3 class="tf-panel__title">{{ __('website.dashboard.recent_orders') }}</h3>
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('website.nav.customers') }}</th>
                            <th>{{ __('website.nav.devices') }}</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td>{{ $order->operation_number ?? $order->id }}</td>
                                <td>{{ $order->device?->customer?->name }}</td>
                                <td>{{ $order->device?->model ?? $order->device?->brand }}</td>
                                <td>{{ __('website.status.' . $order->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="tf-empty">{{ __('website.common.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            <div class="tf-panel">
                <h3 class="tf-panel__title">{{ __('website.dashboard.low_stock') }}</h3>
                @forelse ($lowStockParts as $part)
                    <div
                        style="display:flex;justify-content:space-between;padding:.35rem 0;border-bottom:1px solid var(--tf-border)">
                        <span>{{ $part->name }}</span>
                        <strong>{{ $part->quantity }}</strong>
                    </div>
                @empty
                    <p class="tf-empty">{{ __('website.common.empty') }}</p>
                @endforelse
            </div>

            <div class="tf-panel">
                <h3 class="tf-panel__title">{{ __('website.dashboard.pending_leaves') }}</h3>
                @forelse ($pendingLeaves as $leave)
                    <div
                        style="display:flex;justify-content:space-between;padding:.35rem 0;border-bottom:1px solid var(--tf-border)">
                        <span>{{ $leave->employee?->name }}</span>
                        <span>{{ __('website.status.' . $leave->status) }}</span>
                    </div>
                @empty
                    <p class="tf-empty">{{ __('website.common.empty') }}</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
