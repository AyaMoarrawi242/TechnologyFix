<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ (Multira::getCurrentLocale() === 'ar' ? 'بيانات الإجازة' : 'Leave information') }}</h3>
    <div class="tf-field">
        <label for="employee_id">{{ (Multira::getCurrentLocale() === 'ar' ? 'الموظف' : 'Employee') }} *</label>
        <select id="employee_id" name="employee_id" required>
            <option value="">—</option>
            @foreach ($employees as $employee)
                <option value="{{ $employee->id }}" @selected((string) old('employee_id', $leaveRequest->employee_id) === (string) $employee->id)>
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
            <label for="type">{{ (Multira::getCurrentLocale() === 'ar' ? 'النوع' : 'Type') }} *</label>
            <select id="type" name="type" required>
                <option value="annual" @selected(old('type', $leaveRequest->type ?? 'annual') === 'annual')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'سنوية' : 'Annual') }}
                </option>
                <option value="sick" @selected(old('type', $leaveRequest->type ?? 'annual') === 'sick')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'مرضية' : 'Sick') }}
                </option>
                <option value="unpaid" @selected(old('type', $leaveRequest->type ?? 'annual') === 'unpaid')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'غير مدفوعة' : 'Unpaid') }}
                </option>
                <option value="emergency" @selected(old('type', $leaveRequest->type ?? 'annual') === 'emergency')>
                    {{ (Multira::getCurrentLocale() === 'ar' ? 'طارئة' : 'Emergency') }}
                </option>
            </select>
            @error('type')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="status">{{ __('website.fields.status') }} *</label>
            <select id="status" name="status" required>
                <option value="pending" @selected(old('status', $leaveRequest->status ?? 'pending') === 'pending')>
                    {{ __('website.status.pending') }}
                </option>
                <option value="approved" @selected(old('status', $leaveRequest->status ?? 'pending') === 'approved')>
                    {{ __('website.status.approved') }}
                </option>
                <option value="rejected" @selected(old('status', $leaveRequest->status ?? 'pending') === 'rejected')>
                    {{ __('website.status.rejected') }}
                </option>
            </select>
            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="start_date">{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ البداية' : 'Start date') }} *</label>
            <input id="start_date" name="start_date" type="date" required
                value="{{ old('start_date', $leaveRequest->start_date?->format('Y-m-d')) }}">
            @error('start_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="end_date">{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ النهاية' : 'End date') }} *</label>
            <input id="end_date" name="end_date" type="date" required
                value="{{ old('end_date', $leaveRequest->end_date?->format('Y-m-d')) }}">
            @error('end_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="reason">{{ (Multira::getCurrentLocale() === 'ar' ? 'السبب' : 'Reason') }}</label>
        <textarea id="reason" name="reason" rows="5">{{ old('reason', $leaveRequest->reason) }}</textarea>
        @error('reason')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ (Multira::getCurrentLocale() === 'ar' ? 'بيانات المراجعة' : 'Review information') }}</h3>
    <div class="tf-field">
        <label for="reviewed_at">{{ (Multira::getCurrentLocale() === 'ar' ? 'تاريخ المراجعة' : 'Reviewed at') }}</label>
        <input id="reviewed_at" name="reviewed_at" type="datetime-local"
            value="{{ old('reviewed_at', ($leaveRequest->reviewed_at ? \Illuminate\Support\Carbon::parse($leaveRequest->reviewed_at)->format('Y-m-d\TH:i') : '')) }}">
        @error('reviewed_at')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field">
        <label for="review_notes">{{ (Multira::getCurrentLocale() === 'ar' ? 'ملاحظات المراجعة' : 'Review notes') }}</label>
        <textarea id="review_notes" name="review_notes" rows="5">{{ old('review_notes', $leaveRequest->review_notes) }}</textarea>
        @error('review_notes')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>
