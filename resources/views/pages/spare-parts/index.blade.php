@php
    $isAdmin = auth('admin')->check();
    $layout = $isAdmin ? 'layouts.admin' : 'layouts.user';
    $routePrefix = $isAdmin ? 'admin.' : 'user.';
@endphp
@extends($layout)
@section('title', __('website.nav.spare_parts'))
@section('page-title', __('website.nav.spare_parts'))
@section('content')
    <div class="tf-page-head">
        <div></div>
        @if($isAdmin)
            <a href="{{ route($routePrefix . 'spare-parts.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
        @else
            @canAbility('spare-parts.create')
            <a href="{{ route($routePrefix . 'spare-parts.create') }}" class="tf-btn tf-btn--primary">
                <i class="fa-solid fa-plus"></i>
                {{ __('website.actions.create') }}
            </a>
            @endcanAbility
        @endif
    </div>


    <div class="tf-stats" id="tfInvetoryStats">
        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.inventory.total_skus') }}</div>
            <div class="tf-stat__value tf-count" data-count-to="{{ $totalSkus }}">0</div>
        </div>

        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.inventory.total_qty') }}</div>
            <div class="tf-stat__value tf-count" data-count-to="{{ $totalQty }}">0</div>
        </div>

        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.inventory.stock_value') }}</div>
            <div class="tf-stat__value">{{ number_format($stockValue, 2) }}</div>
        </div>

        <div class="tf-stat">
            <div class="tf-stat__label">{{ __('website.inventory.low_stock') }}</div>
            <div class="tf-stat__value tf-count" data-count-to="{{ $lowStockCount }}">0</div>
        </div>
    </div>



    <div class="tf-panel">
        <div class="tf-table-wrap">
            <table class="tf-table">
                <thead>
                    <tr>
                        <th>{{ __('website.fields.name') }}</th>
                        <th>{{ __('website.fields.sku') }}</th>
                        <th>{{ __('website.fields.quantity') }}</th>
                        <th>{{ __('website.fields.stock_level') }}</th>
                        <th>{{ __('website.fields.unit_cost') }}</th>
                        <th>{{ __('website.fields.selling_price') }}</th>
                        <th>{{ __('website.fields.status') }}</th>
                        <th>{{ __('website.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($spareParts as $part)
                        @php
                            $qty = (int) $part->quantity;
                            $min = max(1, (int) ($part->min_quantity ?? 5));
                            $max = max($min, (int) ($part->max_quantity ?? 20));
                            $pct = (int) min(100, round(($qty / $max) * 100));
                            $level = $qty <= $min ? 'danger' : ($qty <= (int) ceil($min * 1.5) ? 'warn' : 'ok');
                            $badge =
                                $level === 'danger'
                                    ? __('website.inventory.low')
                                    : ($level === 'warn'
                                        ? __('website.inventory.reorder')
                                        : __('website.inventory.in_stock'));
                        @endphp
                        <tr @if ($qty <= $min) data-low-stock="1" @endif>
                            <td>{{ $part->name }}</td>
                            <td>{{ $part->sku ?: '-' }}</td>
                            <td>
                                <span class="tf-count" data-count-to="{{ $qty }}">0</span>
                            </td>
                            <td>
                                <div class="tf-stock">
                                    <div class="tf-stock__meta">
                                        <span class="tf-count" data-count-to="{{ $pct }}">0</span>
                                        <span>/ {{ __('website.fields.min_level') }} {{ $min }}</span>
                                    </div>
                                    <div class="tf-stock__bar">
                                        <div class="tf-stock__fill is-{{ $level }}"
                                            data-stock-width="{{ $pct }}"></div>
                                    </div>
                                    <small>{{ $badge }}</small>
                                </div>
                            </td>

                            <td>{{ number_format((float) $part->unit_cost, 2) }}</td>
                            <td>{{ number_format((float) $part->selling_price, 2) }}</td>
                            <td>{{ __('website.status.' . $part->status) }}</td>
                            <td>
                                <div class="tf-table__actions">
                                    <a href="{{ route($routePrefix . 'spare-parts.show', $part) }}"
                                        class="tf-btn tf-btn--ghost">{{ __('website.actions.show') }}</a>

                                    @if ($isAdmin)
                                        <a href="{{ route($routePrefix . 'spare-parts.edit', $part) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}
                                        </a>
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'spare-parts.destroy', $part) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="tf-btn tf-btn--danger">
                                                {{ __('website.actions.delete') }}
                                            </button>
                                        </form>
                                    @else
                                        @canAbility('spare-parts.update')
                                        <a href="{{ route($routePrefix . 'spare-parts.edit', $part) }}"
                                            class="tf-btn tf-btn--ghost">
                                            {{ __('website.actions.edit') }}
                                        </a>
                                        @endcanAbility
                                        @canAbility('spare-parts.delete')
                                        <form method="POST"
                                            action="{{ route($routePrefix . 'spare-parts.destroy', $part) }}"
                                            onsubmit="return confirm(@json(__('website.common.confirm_delete')))">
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
                            <td colspan="8" class="tf-empty">{{ __('website.common.empty') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>


        <div style="margin-top:1rem">
            {{ $spareParts->links() }}
        </div>
    </div>
    <script>
        (function() {
            const key = 'tf_inventory_anim_done';
            const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const skip = sessionStorage.getItem(key) === '1' || reduce;

            function animateCount(el, to, duration) {
                if (skip) {
                    el.textContent = String(to);
                    return;
                }
                const start = performance.now();

                function frame(now) {
                    const t = Math.min(1, (now - start) / duration);
                    const eased = 1 - Math.pow(1 - t, 3); //تبدا الحركة سريعة ثم تتباطأ
                    el.textContent = String(Math.round(to * eased)); // العدد الي منعرضه في اللحظة الحالية أثناء الحركة
                    if (t < 1) requestAnimationFrame(frame);
                }
                requestAnimationFrame(frame);
            }
            //حركة الأرقام
            document.querySelectorAll('.tf-count[data-count-to]').forEach((el, i) => {
                const to = Number(el.getAttribute('data-count-to') || 0);
                setTimeout(() => animateCount(el, to, 900), skip ? 0 : i * 40);
            });

            const fills = document.querySelectorAll('.tf-stock__fill[data-stock-width]');
            fills.forEach((el, i) => {
                const w = el.getAttribute('data-stock-width') + '%';
                if (skip) {
                    el.style.width = w;
                    return;
                }
                el.style.width = '0%';
                setTimeout(() => {
                    el.style.width = w;
                }, 120 + i * 70);
            }); // نفذ الأمر بعد   

            if (!skip) {
                setTimeout(() => {
                    document.querySelectorAll('tr[data-low-stock="1"]').forEach((row) => {
                        row.classList.add('tf-row-pulse');
                    });
                }, 120 + fills.length * 70 + 1100);
            }

            sessionStorage.setItem(key, '1');
        })();
    </script>
@endsection
{{-- querySelector  بترجع اول عنصر  --}}
{{-- querySelectorAll  بترجع كل العناصر --}}
