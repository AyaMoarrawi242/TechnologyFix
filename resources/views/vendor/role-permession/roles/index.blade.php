@extends('role-permession::layouts.ui')

@section('title', __('website.roles.ui.index_title'))

@section('content')
    <div class="rp-card">
        <div class="rp-card-head">
            <h1> {{__('website.roles.ui.index_title')}}</h1>
            @canAbility('roles.create')
            <a class="rp-btn rp-btn-primary"
                href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.') . 'roles.create') }}">
                {{__('website.roles.ui.new')}}
            </a>
            @endcanAbility
        </div>

        @if ($roles->isEmpty())
            <div class="rp-empty">{{__('website.roles.ui.empty')}}</div>
        @else
            <table class="rp-table">
                <thead>
                    <tr>
                        <th>{{ __('website.fields.name')}}</th>
                        <th>{{__('website.roles.ui.abilities')}}</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($roles as $role)
                        <tr>
                            <td><strong>{{ $role->name }}</strong></td>
                            <td> {{ __('website.roles.ui.abilities_count', ['count' => $role->abilities_count]) }}</td>
                            <td>
                                <div class="rp-actions">
                                    @canAbility('roles.update')
                                    <a class="rp-btn rp-btn-secondary rp-btn-sm"
                                        href="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.') . 'roles.edit', $role) }}">
                                        {{ __('website.actions.edit') }}
                                    </a>
                                    @endcanAbility
                                    @canAbility('roles.delete')
                                    <form method="POST"
                                        action="{{ route(config('role-permession.ui.route_name_prefix', 'role-permession.') . 'roles.destroy', $role) }}"
                                        onsubmit="return confirm(@json(__('website.roles.ui.confirm_delete')))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rp-btn rp-btn-danger rp-btn-sm">
                                            {{ __('website.actions.delete') }}</button>
                                    </form>
                                    @endcanAbility
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
