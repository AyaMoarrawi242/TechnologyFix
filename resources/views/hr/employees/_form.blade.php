@php
    $selectedRoleIds = collect(old('roles', $employee->user?->roles?->pluck('id')->all() ?? []))
        ->map(fn ($id) => (string) $id);
    $isSuperAdmin = (bool) old('super_admin', $employee->user?->super_admin);
@endphp

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.customers.section.contact') }}</h3>
    <div class="tf-field">
        <label for="name">{{ __('website.fields.name') }} *</label>
        <input id="name" name="name" type="text" maxlength="255" required
            value="{{ old('name', $employee->name) }}">
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-employees" field="name" :model="$employee" />
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="email">{{ __('website.fields.email') }} *</label>
            <input id="email" name="email" type="email" maxlength="255" autocomplete="email" required
                value="{{ old('email', $employee->email) }}">
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="phone">{{ __('website.fields.phone') }}</label>
            <input id="phone" name="phone" type="text" maxlength="50" autocomplete="tel"
                value="{{ old('phone', $employee->phone) }}">
            @error('phone')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="address">{{ __('website.fields.address') }}</label>
        <input id="address" name="address" type="text" value="{{ old('address', $employee->address) }}">
        @error('address')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-employees" field="address" :model="$employee" />
    </div>
</div>

@if (auth('admin')->check())
    <div class="tf-panel">
        <h3 class="tf-sp-section-title">{{ __('website.hr.employees.section.login') }}</h3>
        @if ($employee->user_id)
            <div class="tf-field">
                <label>{{ __('website.fields.user_account') }}</label>
                <p style="margin:0">
                    {{ $employee->user?->name ?: '—' }}
                    @if ($employee->user?->email)
                        ({{ $employee->user->email }})
                    @endif
                </p>
            </div>
        @else
            <p style="margin:0 0 0.75rem;color:var(--tf-muted);font-size:0.85rem">
                {{ __('website.hr.employees.account_hint') }}
            </p>
            <div class="tf-field">
                <label for="user_id">{{ __('website.hr.employees.existing_account') }}</label>
                <select id="user_id" name="user_id" class="tf-select-search">
                    <option value="">{{ __('website.common.none') }}</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            @selected((string) old('user_id', $employee->user_id) === (string) $user->id)>
                            {{ $user->name }} ({{ $user->email }})
                        </option>
                    @endforeach
                </select>
                @if ($users->isEmpty())
                    <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.85rem">
                        {{ __('website.hr.employees.no_users') }}
                    </p>
                @endif
                @error('user_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="tf-field">
                <label class="tf-check" for="create_user_account">
                    <input id="create_user_account" name="create_user_account" type="checkbox" value="1"
                        @checked(old('create_user_account'))>
                    <span>{{ __('website.hr.employees.create_user_account') }}</span>
                </label>
                <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.85rem">
                    {{ __('website.hr.employees.create_user_hint') }}
                </p>
                @error('create_user_account')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="password">{{ __('website.fields.password') }}</label>
                    <input id="password" name="password" type="password" minlength="8" autocomplete="new-password">
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
                <div class="tf-field">
                    <label for="password_confirmation">{{ __('website.fields.password_confirmation') }}</label>
                    <input id="password_confirmation" name="password_confirmation" type="password"
                        autocomplete="new-password">
                    @error('password_confirmation')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        @endif
    </div>
@endif

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.hr.employees.section.employment') }}</h3>
    <div class="tf-field">
        <label for="department_id">{{ __('website.fields.department') }}</label>
        <select id="department_id" name="department_id" class="tf-select-search">
            <option value="">{{ __('website.common.none') }}</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}"
                    @selected((string) old('department_id', $employee->department_id) === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>
        @error('department_id')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="job_title">{{ __('website.fields.job_title') }}</label>
            <input id="job_title" name="job_title" type="text" maxlength="255"
                value="{{ old('job_title', $employee->job_title) }}">
            @error('job_title')
                <div class="error">{{ $message }}</div>
            @enderror
            <x-multira-translations group="hr-employees" field="job_title" :model="$employee" />
        </div>
        <div class="tf-field">
            <label for="is_manager">{{ __('website.fields.is_manager') }}</label>
            <select id="is_manager" name="is_manager">
                <option value="0" @selected((string) old('is_manager', (int) $employee->is_manager) === '0')>
                    {{ __('website.common.no') }}
                </option>
                <option value="1" @selected((string) old('is_manager', (int) $employee->is_manager) === '1')>
                    {{ __('website.common.yes') }}
                </option>
            </select>
            @error('is_manager')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field-row">
        <div class="tf-field">
            <label for="hire_date">{{ __('website.fields.hire_date') }}</label>
            <input id="hire_date" name="hire_date" type="date"
                value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}">
            @error('hire_date')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        <div class="tf-field">
            <label for="salary">{{ __('website.fields.salary') }}</label>
            <input id="salary" name="salary" type="number" min="0" step="0.01"
                value="{{ old('salary', $employee->salary) }}">
            @error('salary')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="tf-field">
        <label for="status">{{ __('website.fields.status') }} *</label>
        <select id="status" name="status" required>
            <option value="active" @selected(old('status', $employee->status ?? 'active') === 'active')>
                {{ __('website.status.active') }}
            </option>
            <option value="inactive" @selected(old('status', $employee->status ?? 'active') === 'inactive')>
                {{ __('website.status.inactive') }}
            </option>
            <option value="on_leave" @selected(old('status', $employee->status ?? 'active') === 'on_leave')>
                {{ __('website.status.on_leave') }}
            </option>
            <option value="terminated" @selected(old('status', $employee->status ?? 'active') === 'terminated')>
                {{ __('website.status.terminated') }}
            </option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror
    </div>
</div>

@if (auth('admin')->check())
    <div class="tf-panel">
        <h3 class="tf-sp-section-title">{{ __('website.hr.employees.section.roles') }}</h3>
        <p style="margin:0 0 0.75rem;color:var(--tf-muted);font-size:0.85rem">
            {{ __('website.hr.employees.roles_hint') }}
        </p>
        <div class="tf-field" style="display:flex;flex-wrap:wrap;gap:0.6rem">
            @forelse ($roles ?? [] as $role)
                <label class="tf-check"
                    style="padding:0.45rem 0.7rem;border:1px solid var(--tf-border);border-radius:8px;background:var(--tf-surface-2)">
                    <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                        @checked($selectedRoleIds->contains((string) $role->id))>
                    <span>{{ $role->name }}</span>
                </label>
            @empty
                <p style="margin:0;color:var(--tf-muted);font-size:0.85rem">
                    {{ __('website.hr.employees.no_roles') }}
                </p>
            @endforelse
        </div>
        @error('roles')
            <div class="error">{{ $message }}</div>
        @enderror
        @error('roles.*')
            <div class="error">{{ $message }}</div>
        @enderror

        <div class="tf-field" style="margin-top:1rem;padding:0.75rem;border:1px solid color-mix(in srgb, #c45c26 35%, var(--tf-border));border-radius:8px;background:color-mix(in srgb, #c45c26 8%, transparent)">
            <label class="tf-check" for="super_admin">
                <input id="super_admin" name="super_admin" type="checkbox" value="1" @checked($isSuperAdmin)>
                <span>{{ __('website.fields.super_admin') }}</span>
            </label>
            <p style="margin:0.35rem 0 0;color:var(--tf-muted);font-size:0.85rem">
                {{ __('website.hr.employees.super_admin_hint') }}
            </p>
            @error('super_admin')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
    </div>
@endif

<div class="tf-panel">
    <h3 class="tf-sp-section-title">{{ __('website.customers.section.notes') }}</h3>
    <div class="tf-field">
        <label for="notes">{{ __('website.fields.notes') }}</label>
        <textarea id="notes" name="notes" rows="5">{{ old('notes', $employee->notes) }}</textarea>
        @error('notes')
            <div class="error">{{ $message }}</div>
        @enderror
        <x-multira-translations group="hr-employees" field="notes" :model="$employee" />
    </div>
</div>
