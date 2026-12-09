<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ (Multira::getCurrentLocale() === 'ar' ? 'بيانات الخصم' : 'Deduction information') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ (Multira::getCurrentLocale() === 'ar' ? 'الموظف' : 'Employee') }} *</label>
        <select id="employee_id" name="employee_id" required>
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
            <label for="title">{{ (Multira::getCurrentLocale() === 'ar' ? 'العنوان' : 'Title') }} *</label>
            <input id="title" name="title" type="text" maxlength="255" required
                value="{{ old('title', $deducation->title) }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="type">{{ (Multira::getCurrentLocale() === 'ar' ? 'النوع' : 'Type') }} *</label>
            <select id="type" name="type" required>
                <option value="late" @selected(old('type', $deducation->type ?? 'other') === 'late')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'تأخير' : 'Late') }}
                </option>
                <option value="absence" @selected(old('type', $deducation->type ?? 'other') === 'absence')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'غياب' : 'Absence') }}
                </option>
                <option value="loan" @selected(old('type', $deducation->type ?? 'other') === 'loan')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'سلفة' : 'Loan') }}
                </option>
                <option value="penalty" @selected(old('type', $deducation->type ?? 'other') === 'penalty')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'جزاء' : 'Penalty') }}
                </option>
                <option value="tax" @selected(old('type', $deducation->type ?? 'other') === 'tax')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'ضريبة' : 'Tax') }}
                </option>
                <option value="other" @selected(old('type', $deducation->type ?? 'other') === 'other')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'أخرى' : 'Other') }}
                </option>
            </select>
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="amount">{{ (Multira::getCurrentLocale() === 'ar' ? 'المبلغ' : 'Amount') }} *</label>
            <input id="amount" name="amount" type="number" min="0" step="0.01" required
                value="{{ old('amount', $deducation->amount) }}">
            @error('amount')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="date">{{ (Multira::getCurrentLocale() === 'ar' ? 'التاريخ' : 'Date') }} *</label>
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
    </div>
</div>
