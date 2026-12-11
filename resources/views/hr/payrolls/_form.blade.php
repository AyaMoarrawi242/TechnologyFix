<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.hr.payrolls.section.info') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ __('website.fields.employee') }} *</label>
        <select id="employee_id" name="employee_id" class="tf-select-search" required>
            <option value="">—</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $payroll->employee_id) === (string) $employee->id)>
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
            <label for="year">{{ __('website.fields.year') }} *</label>
            <input id="year" name="year" type="number" min="2000" max="2100" step="1" required
                value="{{ old('year', $payroll->year ?? now()->year) }}">
            @error('year')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="month">{{ __('website.fields.month') }} *</label>
            <input id="month" name="month" type="number" min="1" max="12" step="1" required
                value="{{ old('month', $payroll->month ?? now()->month) }}">
            @error('month')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <p style="margin:0 0 1rem;color:var(--tf-muted);font-size:0.85rem">
        {{ __('website.hr.payrolls.totals_hint') }}
    </p>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="status">{{ __('website.fields.status') }} *</label>
            <select id="status" name="status" required>
                <option value="draft" @selected(old('status', $payroll->status ?? 'draft') === 'draft')>
                    {{ __('website.status.draft') }}
                </option>
                <option value="paid" @selected(old('status', $payroll->status ?? 'draft') === 'paid')>
                    {{ __('website.status.paid') }}
                </option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="paid_at">{{ __('website.fields.paid_at') }}</label>
            <input id="paid_at" name="paid_at" type="datetime-local"
                value="{{ old('paid_at', ($payroll->paid_at ? \Illuminate\Support\Carbon::parse($payroll->paid_at)->format('Y-m-d\TH:i') : '')) }}">
            @error('paid_at')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="5">{{ old('notes', $payroll->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-payrolls" field="notes" :model="$payroll" />
    </div>
</div>
