@php
    $i = $invoice;
    $partsCostsByOrder = $partsCostsByOrder ?? [];
    $selectedOrderId = (string) old('repair_order_id', $i->repair_order_id);
    $autoPartsCost = old('parts_cost');
    if ($autoPartsCost === null) {
        $autoPartsCost = $selectedOrderId !== '' && array_key_exists((int) $selectedOrderId, $partsCostsByOrder)
            ? $partsCostsByOrder[(int) $selectedOrderId]
            : ($i->parts_cost ?? 0);
    }
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.invoices.section.basic') }}</h3>
    @if ($i->exists && filled($i->invoice_number))
        <div class="tf-field">
            <label>{{ __('website.fields.invoice_number') }}</label>
            <input type="text" value="{{ $i->invoice_number }}" readonly style="opacity:0.85;cursor:not-allowed">
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.85rem">
                {{ __('website.invoices.number_hint') }}
            </p>
        </div>
    @endif
    <div class="tf-field">
        <label for="repair_order_id">{{ __('website.fields.repair_order') }} *</label>
        <select id="repair_order_id" name="repair_order_id" class="tf-select-search" required
            data-parts-costs='@json($partsCostsByOrder)'>
            <option value="">—</option>
            @foreach ($repairOrders as $repairOrder)
                <option value="{{ $repairOrder->id }}" @selected($selectedOrderId === (string) $repairOrder->id)>
                    {{ $repairOrder->operation_number ?? $repairOrder->id }}
                </option>
            @endforeach
        </select>
        @error('repair_order_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.invoices.section.costs') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="labor_cost">{{ __('website.fields.labor_cost') }} *</label>
            <input id="labor_cost" name="labor_cost" type="number" value="{{ old('labor_cost', $i->labor_cost ?? 0) }}" required min="0" step="0.01">
            @error('labor_cost')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="parts_cost">{{ __('website.fields.parts_cost') }}</label>
            <input id="parts_cost" type="number" value="{{ $autoPartsCost }}" min="0" step="0.01" readonly
                style="opacity:0.85;cursor:not-allowed">
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.85rem">
                {{ __('website.invoices.parts_cost_hint') }}
            </p>
            @error('parts_cost')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.invoices.section.payment') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="payment_status">{{ __('website.fields.payment_status') }} *</label>
            <select id="payment_status" name="payment_status" required class="tf-select-search">
                @foreach (['unpaid', 'partial', 'paid'] as $value)
                    <option value="{{ $value }}" @selected(old('payment_status', $i->payment_status ?? 'unpaid') === $value)>
                        {{ __('website.status.' . $value) }}
                    </option>
                @endforeach
            </select>
            @error('payment_status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="payment_method">{{ __('website.fields.payment_method') }} *</label>
            <select id="payment_method" name="payment_method" required class="tf-select-search">
                @foreach (['cash', 'other'] as $value)
                    <option value="{{ $value }}" @selected(old('payment_method', $i->payment_method ?? 'cash') === $value)>
                        {{ __('website.invoices.method.' . $value) }}
                    </option>
                @endforeach
            </select>
            @error('payment_method')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="paid_amount">{{ __('website.fields.paid_amount') }}</label>
            <input id="paid_amount" name="paid_amount" type="number" value="{{ old('paid_amount', $i->paid_amount ?? 0) }}" min="0" step="0.01">
            @error('paid_amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="paid_at">{{ __('website.fields.paid_at') }}</label>
            <input id="paid_at" name="paid_at" type="datetime-local" value="{{ old('paid_at', $i->paid_at?->format('Y-m-d\TH:i')) }}">
            @error('paid_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="payment_notes">{{ __('website.fields.payment_notes') }}</label>
        <textarea id="payment_notes" name="payment_notes" rows="4">{{ old('payment_notes', $i->payment_notes) }}</textarea>
        @error('payment_notes')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<script>
    (function () {
        const orderSelect = document.getElementById('repair_order_id');
        const partsCost = document.getElementById('parts_cost');
        if (!orderSelect || !partsCost) return;

        let costs = {};
        try {
            costs = JSON.parse(orderSelect.dataset.partsCosts || '{}');
        } catch (e) {
            costs = {};
        }

        const syncPartsCost = () => {
            const id = orderSelect.value;
            const value = id && Object.prototype.hasOwnProperty.call(costs, id)
                ? costs[id]
                : (id && Object.prototype.hasOwnProperty.call(costs, Number(id)) ? costs[Number(id)] : 0);
            partsCost.value = Number(value || 0).toFixed(2);
        };

        orderSelect.addEventListener('change', syncPartsCost);
    })();
</script>
