@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.devices'))
@section('page-title', __('website.nav.devices'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'devices.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('devices.create')
            <a href="{{ route($routePrefix . 'devices.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ __('website.fields.customer') }}</th>
                        <th>{{ __('website.fields.device_type') }}</th>
                        <th>{{ __('website.fields.brand') }}</th>
                        <th>{{ __('website.fields.model') }}</th>
                        <th>{{ __('website.fields.serial_or_imei') }}</th>
                        <th>{{ __('website.common.actions') }}</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($devices as $device)
                        <tr>
                            <td>
                                @if ($device->customer)
                                    <a class="tf-contact-link" href="{{ route($routePrefix . 'customers.show', $device->customer) }}">
                                        {{ $device->customer->name }}
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ __('website.devices.type.' . $device->device_type) }}</td>
                            <td>{{ $device->brand }}</td>
                            <td>{{ $device->model }}</td>
                            <td>{{ $device->serial_or_imei }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'devices.show', $device) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'devices.edit', $device) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'devices.destroy', $device) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('devices.update')
                                        <a href="{{ route($routePrefix . 'devices.edit', $device) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('devices.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'devices.destroy', $device) }}"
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
                            <td colspan="6" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem">{{ $devices->links() }}</div>
    </div>
@endsection
