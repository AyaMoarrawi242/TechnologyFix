@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.invoices'))
@section('page-title', __('website.nav.invoices'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if ($isAdmin)
            <a href="{{ route($routePrefix . 'invoices.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('invoices.create')
            <a href="{{ route($routePrefix . 'invoices.create') }}" class="tf-btn tf-btn--primary">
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
                        <th>{{ __('website.fields.invoice_number') }}</th>
                        <th>{{ __('website.fields.repair_order') }}</th>
                        <th>{{ __('website.fields.total_amount') }}</th>
                        <th>{{ __('website.fields.paid_amount') }}</th>
                        <th>{{ __('website.fields.payment_status') }}</th>
                        <th>{{ __('website.fields.payment_method') }}</th>
                        <th>{{ __('website.common.actions') }}</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($invoices as $invoice)
                        <tr>
                            <td>{{ $invoice->invoice_number }}</td>
                            <td>{{ $invoice->repairOrder?->operation_number ?? '—' }}</td>
                            <td>{{ number_format((float) $invoice->total_amount, 2) }}</td>
                            <td>{{ number_format((float) $invoice->paid_amount, 2) }}</td>
                            <td>{{ __('website.status.' . $invoice->payment_status) }}</td>
                            <td>{{ __('website.invoices.method.' . $invoice->payment_method) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'invoices.show', $invoice) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>
                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'invoices.edit', $invoice) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'invoices.destroy', $invoice) }}"
                                            onsubmit='return confirm(@json(__('website.common.confirm_delete')))'>
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('invoices.update')
                                        <a href="{{ route($routePrefix . 'invoices.edit', $invoice) }}"
                                            class="tf-btn tf-btn--ghost">{{ __('website.actions.edit') }}</a>
                                        @endcanAbility
                                        @canAbility('invoices.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'invoices.destroy', $invoice) }}"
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
                            <td colspan="7" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:1rem">{{ $invoices->links() }}</div>
    </div>
@endsection
