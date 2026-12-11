@php
    $d = $device;
@endphp
<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.devices.section.owner') }}</h3>
    <div class="tf-field">
        <label for="customer_id">{{ __('website.fields.customer') }} *</label>
        <select id="customer_id" name="customer_id" class="tf-select-search" required>
            <option value="">—</option>
            @foreach ($customers as $customer)
                <option value="{{ $customer->id }}" @selected((string) old('customer_id', $d->customer_id) === (string) $customer->id)>
                    {{ $customer->getTranslation('name') }}
                </option>
            @endforeach
        </select>
        @error('customer_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title"> {{ __('website.devices.section.device') }}</h3>
    <div class="tf-field">
        <label for="device_type">{{ __('website.fields.device_type') }} *</label>
        <select id="device_type" name="device_type" required class="tf-select-search">
            @foreach (['laptop', 'phone', 'other'] as $type)
                <option value="{{ $type }}" @selected(old('device_type', $d->device_type) === $type)>
                    {{ __('website.devices.type.' . $type) }}
                </option>
            @endforeach
        </select>
        @error('device_type')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="brand">{{ __('website.fields.brand') }} *</label>
            <input id="brand" name="brand" type="text" value="{{ old('brand', $d->brand) }}" required
                maxlength="255">
            @error('brand')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="model">{{ __('website.fields.model') }}</label>
            <input id="model" name="model" type="text" value="{{ old('model', $d->model) }}" required
                maxlength="255">
            @error('model')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="serial_or_imei">{{ __('website.fields.serial_or_imei') }}</label>
        <input id="serial_or_imei" name="serial_or_imei" type="text"
            value="{{ old('serial_or_imei', $d->serial_or_imei) }}" maxlength="255">
        @error('serial_or_imei')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="4">{{ old('notes', $d->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="devices" field="notes" :model="$device" />
    </div>
</div>
