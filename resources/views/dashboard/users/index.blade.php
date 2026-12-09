@extends('layouts.user')

@section('title', 'User Dashboard')
@section('page-title', __('website.nav.dashboard'))

@section('content')
    <div class="tf-stats">
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.customers') }}</div>
            <div class="tf-stat__value">{{ $customersCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.orders') }}</div>
            <div class="tf-stat__value">{{ $repairOrdersCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.my_orders') }}</div>
            <div class="tf-stat__value">{{ $myOrdersCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.my_repairing') }}</div>
            <div class="tf-stat__value">{{ $myRepairingCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.my_ready') }}</div>
            <div class="tf-stat__value">{{ $myReadyCount }}</div>
        </div>
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.dashboard.today_orders') }}</div>
            <div class="tf-stat__value">{{ $todayOrders }}</div>
        </div>
    </div>

    <div class="tf-grid-2">
        <div class="tf-panel">
            <h3 class="tf-panel__title">{{ __('website.dashboard.my_orders') }}</h3>
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>{{ __('website.nav.customers') }}</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($myRecentOrders as $order)
                            <tr>
                                <td>{{ $order->operation_number ?? $order->id }}</td>
                                <td>{{ $order->device?->customer?->name }}</td>
                                <td>{{ __('website.status.' . $order->status) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="tf-empty">{{ __('website.common.empty') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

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
    </div>
@endsection
