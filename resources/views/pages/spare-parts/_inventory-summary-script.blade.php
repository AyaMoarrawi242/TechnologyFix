<script>
    (function() {
        const form = document.getElementById('sparePartForm');
        if (!form) return;

        const name = form.querySelector('#name');
        const sku = form.querySelector('#sku');
        const qty = form.querySelector('#quantity');
        const cost = form.querySelector('#unit_cost');
        const price = form.querySelector('#selling_price');

        const previewName = document.querySelector('[data-sp-preview-name]');
        const previewSku = document.querySelector('[data-sp-preview-sku]');
        const previewQty = document.querySelector('[data-sp-preview-qty]');
        const elProfit = document.querySelector('[data-sp-profit]');
        const elMargin = document.querySelector('[data-sp-margin]');
        const elStock = document.querySelector('[data-sp-stock-value]');

        const untitled = @json(__('website.inventory.preview_untitled'));
        const qtyLabel = @json(__('website.fields.quantity'));

        function num(el) {
            const v = parseFloat(el?.value || '0');
            // parseFloat  "تحول النص الى رقم عشري    56.75<= "56.75 "
            return Number.isFinite(v) ? v : 0;
            // isFinite هل الرقم صالح ومحدود 
        }

        function refresh() {
            const n = (name?.value || '').trim() || untitled;
            const s = (sku?.value || '').trim() || 'SKU —';
            const q = Math.max(0, Math.round(num(qty)));
            const c = num(cost);
            const p = num(price);
            const profit = p - c;
            const margin = p > 0 ? (profit / p) * 100 : 0;
            const stockVal = q * c;
            //round -تقريب الرقم الى اقرب رقم صحيح موجب    3 <=3
            if (previewName) previewName.textContent = n;
            if (previewSku) previewSku.textContent = s;
            if (previewQty) previewQty.textContent = q + ' ' + qtyLabel;
            if (elProfit) elProfit.textContent = profit.toFixed(2);
            if (elMargin) elMargin.textContent = margin.toFixed(1) + '%';
            if (elStock) elStock.textContent = stockVal.toFixed(2);
        }

        form.addEventListener('input', refresh);
        //راقب النموذج وكل ماتغيرت قيمة احد حقوله أثناء الكتابة نفذ ريفريش 
        form.addEventListener('change', refresh);
        //راقب حدث تغير القيمة 
        refresh();
    })();
</script>
