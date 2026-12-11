@php
    $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.');
@endphp

<div class="rp-field">
    <label for="name">{{ __('website.roles.ui.role_name') }}</label>
    <input id="name" type="text" name="name" value="{{ old('name', $role->name ?? '') }}" required maxlength="255"
        placeholder="{{ __('website.roles.ui.role_name_placeholder') }}">
</div>

<div class="rp-field">
    <label>{{ __('website.roles.ui.abilities') }}</label>
    <p style="margin:0 0 12px;color:var(--rp-muted);font-size:0.92rem;">
        {{ __('website.roles.ui.abilities_help') }}
    </p>

    @foreach ($grouped as $group => $abilities)
        <div class="rp-group">
            <div class="rp-group-title">{{ $group }}</div>
            @foreach ($abilities as $code => $label)
                @php
                    $current = old("abilities.$code", $selected[$code] ?? 'inherit');
                @endphp
                <div class="rp-ability">
                    <div>
                        <strong>{{ __('website.abilities.' . $code) }}</strong>
                        <span class="rp-ability-code">{{ $code }}</span>
                    </div>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="allow"
                            @checked($current === 'allow')>
                        {{ __('website.roles.ui.allow') }}
                    </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="deny"
                            @checked($current === 'deny')>
                        {{ __('website.roles.ui.deny') }}
                    </label>
                    <label class="rp-choice">
                        <input type="radio" name="abilities[{{ $code }}]" value="inherit"
                            @checked($current === 'inherit')>
                        {{ __('website.roles.ui.inherit') }}
                    </label>
                </div>
            @endforeach
        </div>
    @endforeach

    @if (empty($grouped))
        <div class="rp-empty">
            {{ __('website.roles.ui.no_abilities') }}
        </div>
    @endif
</div>
