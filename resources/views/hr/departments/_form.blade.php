<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.hr.departments.section.info') }}</h3>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" maxlength="255" required
            value="{{ old('name', $department->name) }}">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-departments" field="name" :model="$department" />
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="manager_id">{{ __('website.fields.manager') }}</label>
            <select id="manager_id" name="manager_id" class="tf-select-search">
                <option value="">{{ __('website.common.none') }}</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->id }}" @selected((string) old('manager_id', $department->manager_id) === (string) $employee->id)>
                        {{ $employee->name }}
                    </option>
                @endforeach
            </select>
            @error('manager_id')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="status">{{ __('website.fields.status') }} *</label>
            <select id="status" name="status" required>
                <option value="active" @selected(old('status', $department->status ?? 'active') === 'active')>
                    {{ __('website.status.active') }}
                </option>
                <option value="inactive" @selected(old('status', $department->status ?? 'active') === 'inactive')>
                    {{ __('website.status.inactive') }}
                </option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="description">{{ __('website.fields.description') }}</label>
        <textarea id="description" name="description" rows="5">{{ old('description', $department->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-departments" field="description" :model="$department" />
    </div>
</div>
