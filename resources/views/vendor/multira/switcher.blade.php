<span class="tf-locale-switcher">
    @foreach ($locales as $localeCode => $properties)
        @if ($localeCode === $current)
            <strong class="tf-locale-switcher__current">{{ $native ? $properties['native'] : $properties['name'] }}</strong>
        @else
            @php
                $useSessionSwitch = \Melbedran\Multira\Facades\Multira::shouldIgnoreUrl('/' . request()->path());
                $switchUrl = $useSessionSwitch
                    ? route('locale.switch', $localeCode)
                    : \Melbedran\Multira\Facades\Multira::getLocalizedURL($localeCode);
            @endphp
            <a class="tf-locale-switcher__link" href="{{ $switchUrl }}">
                {{ $native ? $properties['native'] : $properties['name'] }}
            </a>
        @endif
        @if (! $loop->last)
            <span class="tf-locale-switcher__sep">{{ $separator }}</span>
        @endif
    @endforeach
</span>
