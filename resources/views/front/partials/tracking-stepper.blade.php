@php
    $stages = ['received', 'diagnosing', 'waiting_parts', 'repairing', 'ready', 'delivered'];
    $current = $repairOrder->status;
    $currentIndex = array_search($current, $stages, true);
    $isCancelled = $current === 'cancelled';

    $stageDates = $repairOrder->repairStatusLogs
        ->sortBy('created_at')
        ->groupBy('status')
        ->map(fn ($logs) => $logs->first()->created_at);
@endphp

<ol class="tf-tracking-stepper" @if ($isCancelled) data-cancelled @endif>
    @foreach ($stages as $index => $stage)
        @php
            $state = 'is-upcoming';
            if ($isCancelled) {
                $state = $stageDates->has($stage) ? 'is-done' : 'is-upcoming';
            } elseif ($currentIndex !== false) {
                if ($index < $currentIndex) {
                    $state = 'is-done';
                } elseif ($index === $currentIndex) {
                    $state = 'is-current';
                }
            }
        @endphp
        <li class="tf-tracking-stepper__step {{ $state }}">
            <span class="tf-tracking-stepper__marker" aria-hidden="true"></span>
            <div class="tf-tracking-stepper__body">
                <strong>{{ __('website.status.' . $stage) }}</strong>
                @if ($date = $stageDates->get($stage))
                    <time datetime="{{ $date->toIso8601String() }}">{{ $date->format('Y-m-d H:i') }}</time>
                @endif
            </div>
        </li>
    @endforeach
</ol>

@if ($isCancelled)
    <p class="tf-tracking-stepper__cancelled" role="status">{{ __('website.status.cancelled') }}</p>
@endif