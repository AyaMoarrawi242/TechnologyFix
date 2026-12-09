<aside class="tf-panel tf-inv-summary" id="spInventorySummary" aria-live="polite">
    <h3 class="tf-panel__title">{{ __('website.inventory.summary_title') }}</h3>
    <p class="tf-muted" style="margin:0 0 1rem;font-size:0.88rem">{{ __('website.inventory.summary_sub') }}</p>

    <div class="tf-inv-summary__preview">
        <strong data-sp-preview-name>{{ __('website.inventory.preview_untitled') }}</strong>
        {{-- قطعة بدون اسم  --}}
        <span data-sp-preview-sku>SKU —</span>
        {{-- رمز القطعة --}}
        <span data-sp-preview-qty>0 {{ __('website.fields.quantity') }}</span>
        {{-- الكمية --}}
    </div>

    <dl class="tf-inv-metrics">
        <div class="tf-inv-metrics__row tf-inv-metrics__row--profit">
            <dt>{{ __('website.inventory.profit_per_unit') }}</dt>
            {{-- ربح القطعة --}}
            <dd data-sp-profit>0.00</dd>
        </div>
        <div class="tf-inv-metrics__row">
            <dt>{{ __('website.inventory.margin_percent') }}</dt>
            {{-- هامش الربح --}}
            <dd data-sp-margin>0%</dd>
        </div>
        <div class="tf-inv-metrics__row">
            <dt>{{ __('website.inventory.stock_value') }}</dt>
            {{-- قيمة المخزون --}}
            <dd data-sp-stock-value>0.00</dd>
        </div>
    </dl>
</aside>