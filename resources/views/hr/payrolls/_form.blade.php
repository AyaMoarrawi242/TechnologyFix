<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ (Multira::getCurrentLocale() === 'ar' ? 'بيانات الراتب' : 'Payroll information') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ (Multira::getCurrentLocale() === 'ar' ? 'الموظف' : 'Employee') }} *</label>
        <select id="employee_id" name="employee_id" required>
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
            <label for="year">{{ (Multira::getCurrentLocale() === 'ar' ? 'السنة' : 'Year') }} *</label>
            <input id="year" name="year" type="number" min="2000" max="2100" step="1" required
                value="{{ old('year', $payroll->year) }}">
            @error('year')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="month">{{ (Multira::getCurrentLocale() === 'ar' ? 'الشهر' : 'Month') }} *</label>
            <input id="month" name="month" type="number" min="1" max="12" step="1" required
                value="{{ old('month', $payroll->month) }}">
            @error('month')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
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
            <label for="paid_at">{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ الدفع' : 'Paid at') }}</label>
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
    </div>
</div>
