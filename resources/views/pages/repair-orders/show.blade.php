@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
    $device = $repairOrder->device;
    $customer = $device?->customer;
    $logs = $repairOrder->repairStatusLogs->sortByDesc('created_at');
    $parts = $repairOrder->repairPartUsages;
@endphp
@extends($layout)
@section('title', __('website.repair-orders.show_title'))
@section('page-title', __('website.repair-orders.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">
                {{ $repairOrder->operation_number ?: '#' . $repairOrder->id }}
            </h2>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted)">
                {{ __('website.status.' . $repairOrder->status) }}
                @if ($device)
                    · {{ $device->brand }} {{ $device->model }}
                @endif
                @if ($customer)
                    · {{ $customer->name }}
                @endif
            </p>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'repair-orders.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'repair-orders.edit', $repairOrder) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('repair-orders.update')
                <a href="{{ route($routePrefix . 'repair-orders.edit', $repairOrder) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.operation_number') }}</dt>
                <dd>{{ $repairOrder->operation_number ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $repairOrder->status) }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.device') }}</dt>
                <dd>
                    @if ($device)
                        <a href="{{ route($routePrefix . 'devices.show', $device) }}">
                            {{ $device->brand }} {{ $device->model }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>{{ __('website.fields.customer') }}</dt>
                <dd>
                    @if ($customer)
                        <a href="{{ route($routePrefix . 'customers.show', $customer) }}">
                            {{ $customer->name }}
                        </a>
                    @else
                        —
                    @endif
                </dd>
            </div>
            <div>
                <dt>{{ __('website.fields.employee') }}</dt>
                <dd>{{ $repairOrder->employee?->name ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.received_at') }}</dt>
                <dd>{{ $repairOrder->received_at?->format('Y-m-d H:i') ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.expected_ready_at') }}</dt>
                <dd>{{ $repairOrder->expected_ready_at?->format('Y-m-d H:i') ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.delivered_at') }}</dt>
                <dd>{{ $repairOrder->delivered_at?->format('Y-m-d H:i') ?: '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.problem_description') }}</dt>
                <dd style="white-space:pre-wrap">{{ $repairOrder->getTranslation('problem_description') ?: '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.diagnosis_notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $repairOrder->getTranslation('diagnosis_notes') ?: '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.work_notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $repairOrder->getTranslation('work_notes') ?: '—' }}</dd>
            </div>
        </dl>
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.repair-orders.status_history') }}</h3>
        @if ($logs->isNotEmpty())
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>{{ __('website.fields.status') }}</th>
                            <th>{{ __('website.fields.notes') }}</th>
                            <th>{{ __('website.fields.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td>{{ __('website.status.' . $log->status) }}</td>
                                <td>{{ $log->note ?: '—' }}</td>
                                <td>{{ $log->created_at?->format('Y-m-d H:i') ?: '—' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="tf-empty" style="margin:0">{{ __('website.common.empty') }}</p>
        @endif
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.repair-orders.parts_used') }}</h3>
        @if ($parts->isNotEmpty())
            <div class="tf-table-wrap">
                <table class="tf-table">
                    <thead>
                        <tr>
                            <th>{{ __('website.fields.name') }}</th>
                            <th>{{ __('website.fields.quantity') }}</th>
                            <th>{{ __('website.fields.selling_price') }}</th>
                            <th>{{ __('website.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($parts as $usage)
                            <tr>
                                <td>{{ $usage->sparePart?->name ?: '—' }}</td>
                                <td>{{ $usage->quantity_used }}</td>
                                <td>{{ $usage->unit_price }}</td>
                                <td>
                                    <form method="POST"
                                        action="{{ route($routePrefix . 'repair-orders.parts.destroy', [$repairOrder, $usage]) }}"
                                        onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="tf-btn tf-btn--danger">{{ __('website.actions.delete') }}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="tf-empty" style="margin:0">{{ __('website.repair-orders.no_parts') }}</p>
        @endif
    </div>

    <div class="tf-panel" style="margin-top:1rem">
        <h3 class="tf-sp-section-title">{{ __('website.repair-orders.add_part') }}</h3>
        <form method="POST" action="{{ route($routePrefix . 'repair-orders.parts.store', $repairOrder) }}">
            @csrf
            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="spare_part_id">{{ __('website.nav.spare_parts') }} *</label>
                    <select id="spare_part_id" name="spare_part_id" class="tf-select-search" required>
                        <option value="">—</option>
                        @foreach ($spareParts as $part)
                            <option value="{{ $part->id }}"
                                data-selling-price="{{ $part->selling_price }}"
                                @selected((string) old('spare_part_id') === (string) $part->id)>
                                {{ $part->name }} ({{ $part->quantity }})
                            </option>
                        @endforeach
                    </select>
                    @error('spare_part_id')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="tf-field">
                    <label for="quantity_used">{{ __('website.fields.quantity') }} *</label>
                    <input id="quantity_used" name="quantity_used" type="number" min="1" required
                        value="{{ old('quantity_used', 1) }}">
                    @error('quantity_used')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="tf-field">
                    <label for="unit_price">{{ __('website.fields.selling_price') }}</label>
                    <input id="unit_price" name="unit_price" type="number" min="0" step="0.01"
                        value="{{ old('unit_price') }}" placeholder="{{ __('website.fields.selling_price') }}">
                </div>
            </div>
            <div class="tf-form-actions">
                <button type="submit" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.save') }}
                </button>
            </div>
        </form>
        <script>
            (function () {
                const select = document.getElementById('spare_part_id');
                const price = document.getElementById('unit_price');
                if (!select || !price) return;

                const syncPrice = () => {
                    const option = select.options[select.selectedIndex];
                    if (!option || !option.value || price.value !== '') return;
                    const selling = option.getAttribute('data-selling-price');
                    if (selling !== null && selling !== '') {
                        price.value = selling;
                    }
                };

                select.addEventListener('change', () => {
                    price.value = '';
                    syncPrice();
                });
                syncPrice();
            })();
        </script>
    </div>


    @if ($repairOrder->invoice)
        <div class="tf-panel" style="margin-top:1rem">
            <h3 class="tf-sp-section-title">{{ __('website.nav.invoices') }}</h3>
            <p style="margin:0">
                <a class="tf-contact-link" href="{{ route($routePrefix . 'invoices.show', $repairOrder->invoice) }}">
                    {{ $repairOrder->invoice->invoice_number ?: '#' . $repairOrder->invoice->id }}
                </a>
                · {{ __('website.status.' . $repairOrder->invoice->payment_status) }}
            </p>
        </div>
    @endif
@endsection
