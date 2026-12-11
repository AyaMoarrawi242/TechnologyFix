@extends('role-permession::layouts.ui')

@section('title', __('website.roles.ui.edit_title'))

@section('content')
    @php $namePrefix = config('role-permession.ui.route_name_prefix', 'role-permession.'); @endphp

    <div class="rp-card">
        <div class="rp-card-head">
            <h1>{{ __('website.roles.ui.edit_title') . ': ' . $role->name }}</h1>
            <a class="rp-btn rp-btn-secondary"
                href="{{ route($namePrefix . 'roles.index') }}">{{ __('website.actions.back') }}</a>
        </div>
        <div class="rp-card-body">
            <form method="POST" action="{{ route($namePrefix . 'roles.update', $role) }}">
                @csrf
                @method('PUT')
                @include('role-permession::roles._form')
                <div class="rp-footer-actions">
                    <button type="submit" class="rp-btn rp-btn-primary">{{ __('website.roles.ui.save_changes') }}</button>
                    <a class="rp-btn rp-btn-secondary"
                        href="{{ route($namePrefix . 'roles.index') }}">{{ __('website.actions.cancel') }}</a>
                </div>
            </form>
        </div>
    </div>
@endsection
