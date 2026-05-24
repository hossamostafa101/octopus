@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0">الطلبية / عملية التوريد - {{ $order->order_no }}</h5>
                <small class="text-muted">
                    العميل: {{ $order->customer->name ?? '-' }}
                    |
                    التاريخ: {{ optional($order->order_date)->format('Y-m-d') }}
                    |
                    الحالة: {{ $order->status }}
                </small>
            </div>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.orders.edit', $order) }}" class="btn btn-sm btn-primary">
                    تعديل
                </a>

                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">
                    رجوع
                </a>
            </div>
        </div>

        <div class="card-body">

            <div class="row g-3 mb-3">
                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">قيمة البيع</div>
                        <strong>{{ number_format($summary['daily_sales_total'] ?: $summary['order_sales_total'], 2) }}</strong>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">المشتريات</div>
                        <strong>{{ number_format($summary['purchases_total'], 2) }}</strong>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">المصاريف</div>
                        <strong>{{ number_format($summary['order_expenses_total'] + $summary['daily_expenses_total'], 2) }}</strong>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">المحصل</div>
                        <strong>{{ number_format($summary['collections_total'], 2) }}</strong>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">المتبقي</div>
                        <strong>{{ number_format($summary['remaining_to_collect'], 2) }}</strong>
                    </div>
                </div>

                <div class="col-md-2">
                    <div class="border rounded p-2">
                        <div class="text-muted small">ربح تقديري</div>
                        <strong>{{ number_format($summary['estimated_profit'], 2) }}</strong>
                    </div>
                </div>
            </div>

            <div class="mb-3">
                @if(empty($order->po_number))
                    <span class="badge bg-danger">بدون PO</span>
                @else
                    <span class="badge bg-success">PO: {{ $order->po_number }}</span>
                @endif

                @if($sales->isEmpty())
                    <span class="badge bg-warning text-dark">لم يتم إصدار فاتورة بيع</span>
                @endif

                @if($summary['remaining_to_collect'] > 0)
                    <span class="badge bg-info text-dark">يوجد مبلغ لم يتم تحصيله</span>
                @endif
            </div>

            <ul class="nav nav-tabs" id="orderTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" data-coreui-toggle="tab" data-coreui-target="#tab-summary" type="button">
                        الملخص
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-items" type="button">
                        الأصناف
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-daily" type="button">
                        اليومية
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-expenses" type="button">
                        المصاريف
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-inventory" type="button">
                        التسليم والمخزون
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-tasks" type="button">
                        التاسكات
                    </button>
                </li>

                <li class="nav-item">
                    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-analysis" type="button">
                        التحليل
                    </button>
                </li>

                <li class="nav-item">
    <button class="nav-link" data-coreui-toggle="tab" data-coreui-target="#tab-timeline" type="button">
        خط سير العملية
    </button>
</li>

            </ul>

            <div class="tab-content border border-top-0 p-3">
                <div class="tab-pane fade show active" id="tab-summary">
                    @include('admin.sections.orders.partials.summary')
                </div>

                <div class="tab-pane fade" id="tab-items">
                    @include('admin.sections.orders.partials.items')
                </div>

                <div class="tab-pane fade" id="tab-daily">
                    @include('admin.sections.orders.partials.daily')
                </div>

                <div class="tab-pane fade" id="tab-expenses">
                    @include('admin.sections.orders.partials.expenses')
                </div>

                <div class="tab-pane fade" id="tab-inventory">
                    @include('admin.sections.orders.partials.inventory')
                </div>

                <div class="tab-pane fade" id="tab-tasks">
                    @include('admin.sections.orders.partials.tasks')
                </div>

                <div class="tab-pane fade" id="tab-analysis">
                    @include('admin.sections.orders.partials.analysis')
                </div>
                <div class="tab-pane fade" id="tab-timeline">
    @include('admin.sections.orders.partials.timeline')
</div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    (function() {
        const methodEl = document.getElementById('expense_payment_method');
        if (!methodEl) return;

        const accountWrap = document.getElementById('expense_account_wrap');
        const accountEl = document.getElementById('expense_account_id');
        const creditDaysWrap = document.getElementById('expense_credit_days_wrap');
        const dueDateWrap = document.getElementById('expense_due_date_wrap');

        function toggleExpensePaymentFields() {
            const method = methodEl.value;

            if (method === 'credit') {
                if (accountWrap) accountWrap.style.display = 'none';
                if (creditDaysWrap) creditDaysWrap.style.display = '';
                if (dueDateWrap) dueDateWrap.style.display = '';
                if (accountEl) accountEl.value = '';
            } else {
                if (accountWrap) accountWrap.style.display = '';
                if (creditDaysWrap) creditDaysWrap.style.display = 'none';
                if (dueDateWrap) dueDateWrap.style.display = 'none';
            }
        }

        methodEl.addEventListener('change', toggleExpensePaymentFields);
        toggleExpensePaymentFields();
    })();
</script>
@endsection