@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.products'))
@section('page-title', __('website.nav.products'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'products.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('products.create')
            <a href="{{ route($routePrefix . 'products.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
            @endcanAbility
        @endif
    </div>

    <div class="tf-panel">
        <form method="GET" action="{{ route($routePrefix . 'products.index') }}">
            <div class="tf-field-row">
                <div class="tf-field">
                    <label for="name">{{ __('website.fields.name') }}</label>
                    <input id="name" name="name" type="text" value="{{ request('name') }}">
                </div>
                <div class="tf-field">
                    <label for="category_id">{{ __('website.fields.category') }}</label>
                    <select id="category_id" name="category_id" class="tf-select-search">
                        <option value="">{{ __('website.common.all') }}</option>
                        @foreach ($categories as $id => $name)
                            <option value="{{ $id }}" @selected((string) request('category_id') === (string) $id)>
                                {{ $name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="tf-field">
                    <label for="status">{{ __('website.fields.status') }}</label>
                    <select id="status" name="status" class="tf-select-search">
                        <option value="">{{ __('website.common.all') }}</option>
                        @foreach (['active', 'inactive'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>
                                {{ __('website.status.' . $status) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="tf-form-actions">
                <a href="{{ route($routePrefix . 'products.index') }}" class="tf-btn tf-btn--ghost">
                    {{ __('website.actions.cancel') }}
                </a>
                <button type="submit" class="tf-btn tf-btn--primary">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    {{ __('website.actions.search') }}
                </button>
            </div>
        </form>
    </div>

    <div class="tf-panel">
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead>
                    <tr>
                        <th>{{ __('website.fields.name') }}</th>
                        <th>{{ __('website.fields.category') }}</th>
                        <th>{{ __('website.fields.price') }}</th>
                        <th>{{ __('website.fields.quantity') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->getTranslation('name') ?: $product->name }}</td>
                            <td>{{ $product->category ? ($product->category->getTranslation('name') ?: $product->category->name) : '—' }}</td>
                            <td>{{ number_format((float) $product->price, 2) }}</td>
                            <td>{{ $product->quantity }}</td>
                            <td>{{ __('website.status.' . $product->status) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'products.show', $product) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'products.edit', $product) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'products.destroy', $product) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('products.update')
                                        <a href="{{ route($routePrefix . 'products.edit', $product) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('products.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'products.destroy', $product) }}"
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
                            <td colspan="6" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem">{{ $products->links() }}</div>
    </div>
@endsection
