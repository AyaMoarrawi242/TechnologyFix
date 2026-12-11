@php
    $p = $product;
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.products.section.basic') }}</h3>
    <div class="tf-field">
        <label for="category_id">{{ __('website.fields.category') }}</label>
        <select id="category_id" name="category_id" class="tf-select-search">
            <option value="">—</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('category_id', $p->category_id) === (string) $category->id)>
                    {{ $category->getTranslation('name') ?: $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" value="{{ old('name', $p->name) }}" required maxlength="255">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="image">{{ __('website.fields.image') }}</label>
        <input id="image" name="image" type="text" value="{{ old('image', $p->image) }}" maxlength="255">
        @error('image')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="status">{{ __('website.fields.status') }} *</label>
        <select id="status" name="status" required class="tf-select-search">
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
    <div class="tf-field">
        <label for="description">{{ __('website.fields.description') }}</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $p->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.products.section.inventory') }}</h3>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="price">{{ __('website.fields.price') }} *</label>
            <input id="price" name="price" type="number" value="{{ old('price', $p->price ?? 0) }}" required min="0" step="0.01">
            @error('price')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="quantity">{{ __('website.fields.quantity') }} *</label>
            <input id="quantity" name="quantity" type="number" value="{{ old('quantity', $p->quantity ?? 0) }}" required min="0" step="1">
            @error('quantity')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
