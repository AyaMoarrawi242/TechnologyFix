@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.hr.leave-requests.show_title'))
@section('page-title', __('website.hr.leave-requests.show_title'))
@section('content')
    <div class="tf-page-head">
        <div>
            <h2 style="margin:0;font-size:1.15rem">{{ $leaveRequest->employee?->name ?? '—' }}</h2>
        </div>
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap">
            <a href="{{ route($routePrefix . 'hr.leave-requests.index') }}" class="tf-btn tf-btn--ghost">
                {{ __('website.actions.back') }}
            </a>
            @if ($isAdmin)
                <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
            @else
                @canAbility('hr.leave-requests.update')
                <a href="{{ route($routePrefix . 'hr.leave-requests.edit', $leaveRequest) }}" class="tf-btn tf-btn--primary">
                    {{ __('website.actions.edit') }}
                </a>
                @endcanAbility
            @endif
        </div>
    </div>

    <div class="tf-panel">
        <dl class="tf-show-grid">
            <div>
                <dt>{{ __('website.fields.employee') }}</dt>
                <dd>{{ $leaveRequest->employee?->name ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.type') }}</dt>
                <dd>{{ match ($leaveRequest->type) { 'annual' => __('website.hr.leave-requests.type.annual'), 'sick' => __('website.hr.leave-requests.type.sick'), 'unpaid' => __('website.hr.leave-requests.type.unpaid'), 'emergency' => __('website.hr.leave-requests.type.emergency'), default => $leaveRequest->type ?: '—' } }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.start_date') }}</dt>
                <dd>{{ $leaveRequest->start_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.end_date') }}</dt>
                <dd>{{ $leaveRequest->end_date?->format('Y-m-d') ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.days') }}</dt>
                <dd>{{ $leaveRequest->days ?? '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.status') }}</dt>
                <dd>{{ __('website.status.' . $leaveRequest->status) }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.reason') }}</dt>
                <dd style="white-space:pre-wrap">{{ $leaveRequest->reason ?: '—' }}</dd>
            </div>
            <div>
                <dt>{{ __('website.fields.reviewed_at') }}</dt>
                <dd>{{ $leaveRequest->reviewed_at ? \Illuminate\Support\Carbon::parse($leaveRequest->reviewed_at)->format('Y-m-d H:i') : '—' }}</dd>
            </div>
            <div style="grid-column:1/-1">
                <dt>{{ __('website.fields.review_notes') }}</dt>
                <dd style="white-space:pre-wrap">{{ $leaveRequest->review_notes ?: '—' }}</dd>
            </div>
        </dl>
    </div>
@endsection
