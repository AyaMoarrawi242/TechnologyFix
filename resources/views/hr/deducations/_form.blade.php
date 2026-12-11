<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.hr.deductions.section.info') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ __('website.fields.employee') }} *</label>
        <select id="employee_id" name="employee_id" class="tf-select-search" required>
            <option value="">—</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $deducation->employee_id) === (string) $employee->id)>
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
                value="{{ old('title', $deducation->title) }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
            <x-multira-translations group="hr-deducations" field="title" :model="$deducation" />
        </div>
        <div class="tf-field">
            <label for="type">{{ __('website.fields.type') }} *</label>
            <select id="type" name="type" required>
                <option value="late" @selected(old('type', $deducation->type ?? 'other') === 'late')>
                    {{ __('website.hr.deductions.type.late') }}
                </option>
                <option value="absence" @selected(old('type', $deducation->type ?? 'other') === 'absence')>
                    {{ __('website.hr.deductions.type.absence') }}
                </option>
                <option value="loan" @selected(old('type', $deducation->type ?? 'other') === 'loan')>
                    {{ __('website.hr.deductions.type.loan') }}
                </option>
                <option value="penalty" @selected(old('type', $deducation->type ?? 'other') === 'penalty')>
                    {{ __('website.hr.deductions.type.penalty') }}
                </option>
                <option value="tax" @selected(old('type', $deducation->type ?? 'other') === 'tax')>
                    {{ __('website.hr.deductions.type.tax') }}
                </option>
                <option value="other" @selected(old('type', $deducation->type ?? 'other') === 'other')>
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
                value="{{ old('amount', $deducation->amount) }}">
            @error('amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="date">{{ __('website.fields.date') }} *</label>
            <input id="date" name="date" type="date" required
                value="{{ old('date', $deducation->date?->format('Y-m-d')) }}">
            @error('date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="5">{{ old('notes', $deducation->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-deducations" field="notes" :model="$deducation" />
    </div>
</div>
