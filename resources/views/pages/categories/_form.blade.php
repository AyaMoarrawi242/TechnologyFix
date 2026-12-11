@php
    $c = $category;
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.categories.section.basic') }}</h3>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $c->name) }}" required maxlength="255">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="status">{{ __('website.fields.status') }} *</label>
        <select id="status" name="status" required class="tf-select-search">
            <option value="active" @selected(old('status', $c->status ?? 'active') === 'active')>
                {{ __('website.status.active') }}
            </option>
            <option value="inactive" @selected(old('status', $c->status ?? 'active') === 'inactive')>
                {{ __('website.status.inactive') }}
            </option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="description">{{ __('website.fields.description') }}</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $c->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>
