@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.categories'))
@section('page-title', __('website.nav.categories'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'categories.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('categories.create')
            <a href="{{ route($routePrefix . 'categories.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
            @endcanAbility
        @endif
    </div>

    <div class="tf-panel">
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead>
                    <tr>
                        <th>{{ __('website.fields.name') }}</th>
                        <th>{{ __('website.fields.description') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $category)
                        <tr>
                            <td>{{ $category->getTranslation('name') ?: $category->name }}</td>
                            <td>{{ $category->description ? \Illuminate\Support\Str::limit($category->getTranslation('description') ?: $category->description, 50) : '—' }}</td>
                            <td>{{ __('website.status.' . $category->status) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'categories.show', $category) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'categories.edit', $category) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'categories.destroy', $category) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('categories.update')
                                        <a href="{{ route($routePrefix . 'categories.edit', $category) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('categories.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'categories.destroy', $category) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                        @endcanAbility
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem">{{ $categories->links() }}</div>
    </div>
@endsection
