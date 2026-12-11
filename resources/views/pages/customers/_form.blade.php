@php
    $c = $customer;
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.customers.section.contact') }}</h3>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $c->name) }}" required maxlength="255">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="customers" field="name" :model="$customer" />
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="email">{{ __('website.fields.email') }}</label>
            <input id="email" name="email" type="email" value="{{ old('email', $c->email) }}" maxlength="255"
                autocomplete="email">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="phone">{{ __('website.fields.phone') }}</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $c->phone) }}" maxlength="50"
                autocomplete="tel">
            @error('phone')
                <div class="error">
                    {{ $message }}
                </div>
            @enderror
        </div>
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.customers.section.notes') }}</h3>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="5" maxlength="65535">{{ old('notes', $c->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="customers" field="notes" :model="$customer" />
    </div>
</div>
