@php
    $o = $repairOrder;
    $statuses = ['received', 'diagnosing', 'waiting_parts', 'repairing', 'ready', 'delivered', 'cancelled'];
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.repair-orders.section.assignment') }}</h3>
    <div class="tf-field">
        <label for="device_id">{{ __('website.fields.device') }} *</label>
        <select id="device_id" name="device_id" class="tf-select-search" required>
            <option value="">—</option>
            @foreach ($devices as $device)
                <option value="{{ $device->id }}"
                    @selected((string) old('device_id', $o->device_id) === (string) $device->id)>
                    {{ $device->brand }} {{ $device->model }}
                    @if ($device->customer)
                        — {{ $device->customer->name }}
                    @endif
                    @if ($device->serial_or_imei)
                        ({{ $device->serial_or_imei }})
                    @endif
                </option>
            @endforeach
        </select>
        @error('device_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="employee_id">{{ __('website.fields.employee') }}</label>
            <select id="employee_id" name="employee_id" class="tf-select-search">
                <option value="">{{ __('website.common.none') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}"
                        @selected((string) old('employee_id', $o->employee_id) === (string) $employee->id)>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
            @error('employee_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="status">{{ __('website.fields.status') }} *</label>
            <select id="status" name="status" required>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(old('status', $o->status ?: 'received') === $status)>
                        {{ __('website.status.' . $status) }}
                    </option>
                @endforeach
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.repair-orders.section.details') }}</h3>
    <div class="tf-field">
        <label for="problem_description">{{ __('website.fields.problem_description') }}</label>
        <textarea id="problem_description" name="problem_description"
            rows="4">{{ old('problem_description', $o->problem_description) }}</textarea>
        @error('problem_description')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="repair-orders" field="problem_description" :model="$repairOrder" />
    </div>
    <div class="tf-field">
        <label for="diagnosis_notes">{{ __('website.fields.diagnosis_notes') }}</label>
        <textarea id="diagnosis_notes" name="diagnosis_notes"
            rows="4">{{ old('diagnosis_notes', $o->diagnosis_notes) }}</textarea>
        @error('diagnosis_notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="repair-orders" field="diagnosis_notes" :model="$repairOrder" />
    </div>
    <div class="tf-field">
        <label for="work_notes">{{ __('website.fields.work_notes') }}</label>
        <textarea id="work_notes" name="work_notes" rows="4">{{ old('work_notes', $o->work_notes) }}</textarea>
        @error('work_notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="repair-orders" field="work_notes" :model="$repairOrder" />
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.repair-orders.section.schedule') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="received_at">{{ __('website.fields.received_at') }}</label>
            <input id="received_at" name="received_at" type="datetime-local"
                value="{{ old('received_at', $o->received_at ? $o->received_at->format('Y-m-d\TH:i') : '') }}">
            @error('received_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="expected_ready_at">{{ __('website.fields.expected_ready_at') }}</label>
            <input id="expected_ready_at" name="expected_ready_at" type="datetime-local"
                value="{{ old('expected_ready_at', $o->expected_ready_at ? $o->expected_ready_at->format('Y-m-d\TH:i') : '') }}">
            @error('expected_ready_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="delivered_at">{{ __('website.fields.delivered_at') }}</label>
        <input id="delivered_at" name="delivered_at" type="datetime-local"
            value="{{ old('delivered_at', $o->delivered_at ? $o->delivered_at->format('Y-m-d\TH:i') : '') }}">
        @error('delivered_at')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>
