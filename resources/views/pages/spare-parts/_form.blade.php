@php
    $p = $sparePart;
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.spare-parts.section.basic') }}</h3>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $p->name) }}" required maxlength="255">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="sku">{{ __('website.fields.sku') }}</label>
        <input id="sku" name="sku" type="text" value="{{ old('sku', $p->sku) }}" maxlength="255"
            placeholder="SKU-001">
        @error('sku')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="status">{{ __('website.fields.status') }} *</label>
        <select id="status" name="status" required>
            <option value="active" @selected(old('status', $p->status ?? 'active') === 'active')>
                {{ __('website.status.active') }}
            </option>
            <option value="inactive" @selected(old('status', $p->status ?? 'active') === 'inactive')>
                {{ __('website.status.inactive') }}
            </option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.spare-parts.section.inventory') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="quantity">{{ __('website.fields.quantity') }} *</label>
            <input id="quantity" name="quantity" type="number" min="0" step="1"
                value="{{ old('quantity', $p->quantity ?? 0) }}" required data-sp-field>
            @error('quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="min_quantity">{{ __('website.fields.min_level') }} *</label>
            <input id="min_quantity" name="min_quantity" type="number" min="0" step="1"
                value="{{ old('min_quantity', $p->min_quantity ?? 5) }}" required>
            @error('min_quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="max_quantity">{{ __('website.fields.max_level') }} *</label>
            <input id="max_quantity" name="max_quantity" type="number" min="1" step="1"
                value="{{ old('max_quantity', $p->max_quantity ?? 20) }}" required>
            @error('max_quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.spare-parts.section.pricing') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="unit_cost">{{ __('website.fields.unit_cost') }} *</label>
            <input id="unit_cost" name="unit_cost" type="number" min="0" step="0.01"
                value="{{ old('unit_cost', $p->unit_cost ?? 0) }}" required data-sp-field>
            @error('unit_cost')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="selling_price">{{ __('website.fields.selling_price') }} *</label>
            <input id="selling_price" name="selling_price" type="number" min="0" step="0.01"
                value="{{ old('selling_price', $p->selling_price ?? 0) }}" required data-sp-field>
            @error('selling_price')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
