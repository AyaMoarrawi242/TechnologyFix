<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.hr.bonuses.section.info') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ __('website.fields.employee') }} *</label>
        <select id="employee_id" name="employee_id" class="tf-select-search" required>
            <option value="">—</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $bonus->employee_id) === (string) $employee->id)>
                    {{ $employee->name }}
                </option>
            @endforeach
        </select>
        @error('employee_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="title">{{ __('website.fields.title') }} *</label>
            <input id="title" name="title" type="text" maxlength="255" required
                value="{{ old('title', $bonus->title) }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
            <x-multira-translations group="hr-bonuses" field="title" :model="$bonus" />
        </div>
        <div class="tf-field">
            <label for="type">{{ __('website.fields.type') }} *</label>
            <select id="type" name="type" required>
                <option value="performance" @selected(old('type', $bonus->type ?? 'other') === 'performance')>
                    {{ __('website.hr.bonuses.type.performance') }}
                </option>
                <option value="overtime" @selected(old('type', $bonus->type ?? 'other') === 'overtime')>
                    {{ __('website.hr.bonuses.type.overtime') }}
                </option>
                <option value="holiday" @selected(old('type', $bonus->type ?? 'other') === 'holiday')>
                    {{ __('website.hr.bonuses.type.holiday') }}
                </option>
                <option value="commission" @selected(old('type', $bonus->type ?? 'other') === 'commission')>
                    {{ __('website.hr.bonuses.type.commission') }}
                </option>
                <option value="other" @selected(old('type', $bonus->type ?? 'other') === 'other')>
                    {{ __('website.common.other') }}
                </option>
            </select>
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="amount">{{ __('website.fields.amount') }} *</label>
            <input id="amount" name="amount" type="number" min="0" step="0.01" required
                value="{{ old('amount', $bonus->amount) }}">
            @error('amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="date">{{ __('website.fields.date') }} *</label>
            <input id="date" name="date" type="date" required
                value="{{ old('date', $bonus->date?->format('Y-m-d')) }}">
            @error('date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="5">{{ old('notes', $bonus->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-bonuses" field="notes" :model="$bonus" />
    </div>
</div>
