<div class="row g-3">
    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">قيمة البيع من الطلبية</div>
            <h5>{{ number_format($summary['order_sales_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">فواتير البيع من اليومية</div>
            <h5>{{ number_format($summary['daily_sales_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">إجمالي المشتريات</div>
            <h5>{{ number_format($summary['purchases_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">مصاريف الطلبية</div>
            <h5>{{ number_format($summary['order_expenses_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">مصروفات اليومية</div>
            <h5>{{ number_format($summary['daily_expenses_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">المحصل</div>
            <h5>{{ number_format($summary['collections_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">المتبقي للتحصيل</div>
            <h5>{{ number_format($summary['remaining_to_collect'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">سداد الموردين</div>
            <h5>{{ number_format($summary['supplier_payments_total'], 2) }}</h5>
        </div>
    </div>

    <div class="col-md-4">
        <div class="border rounded p-3">
            <div class="text-muted">الربح التقديري</div>
            <h5>{{ number_format($summary['estimated_profit'], 2) }}</h5>
        </div>
    </div>
</div>