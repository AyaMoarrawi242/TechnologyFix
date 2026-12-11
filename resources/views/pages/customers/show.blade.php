@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
    $devices = $customer->devices;
@endphp
@extends($layout)
@section('title', __('website.customers.show_title'))
@section('page-title', __('website.customers.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $customer->name }}</h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted)">
                @if ($customer->phone)
                    {{ $customer->phone }}
                @endif
                @if ($customer->phone && $customer->email)
                    ·
                @endif
                @if ($customer->email)
                    {{ $customer->email }}
                @endif
                @if (!$customer->phone && !$customer->email)
                    —
                @endif
            </p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'customers.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'customers.edit', $customer) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('customers.update')
                <a href="{{ route($routePrefix . 'customers.edit', $customer) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.name') }}</dt>
                <dd>{{ $customer->getTranslation('name') }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.email') }}</dt>
                <dd>
                    @if ($customer->email)
                        <a class="tf-contact-link" href="mailto:{{ $customer->email }}">{{ $customer->email }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>{{ __('website.fields.phone') }}</dt>
                <dd>
                    @if ($customer->phone)
                        <a class="tf-contact-link" href="tel:{{ $customer->phone }}">{{ $customer->phone }}</a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $customer->getTranslation('notes') ?: '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.customers.devices_title') }}</h3>
        @if ($devices->isNotEmpty())
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>{{ __('website.fields.device_type') }}</th>
                            <th>{{ __('website.fields.brand') }}</th>
                            <th>{{ __('website.fields.model') }}</th>
                            <th>{{ __('website.fields.serial_or_imei') }}</th>
                            <th>{{ __('website.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($devices as $device)
                            <tr>
                                <td>{{ $device->device_type ?: '—' }}</td>
                                <td>{{ $device->brand ?: '—' }}</td>
                                <td>{{ $device->model ?: '—' }}</td>
                                <td>{{ $device->serial_or_imei ?: '—' }}</td>
                                <td>
                                    <a href="{{ route($routePrefix . 'devices.show', $device) }}"
                                        class="tf-btn tf-btn--ghost">
                                        {{ __('website.actions.show') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="tf-empty" style="margin:0">{{ __('website.customers.no_devices') }}</p>
        @endif
    </div>
@endsection
