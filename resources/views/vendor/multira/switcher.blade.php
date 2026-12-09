@foreach ($locales as $localeCode => $properties)
    @if ($localeCode === $current)
        <strong>{{ $native ? $properties['native'] : $properties['name'] }}</strong>
    @else
        @php
            $useSessionSwitch = \Melbedran\Multira\Facades\Multira::shouldIgnoreUrl('/' . request()->path());
            $switchUrl = $useSessionSwitch
                ? route('locale.switch', $localeCode)
                : \Melbedran\Multira\Facades\Multira::getLocalizedURL($localeCode);
        @endphp
        <a href="{{ $switchUrl }}">
            {{ $native ? $properties['native'] : $properties['name'] }}
        </a>
    @endif
    @if (! $loop->last) {{ $separator }} @endif
@endforeach