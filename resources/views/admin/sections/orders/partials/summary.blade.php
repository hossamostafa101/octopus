<div class="row g-3">
    <div class="col-md-6">
        <table class="table table-bordered">
            <tr>
                <th>رقم الطلبية</th>
                <td>{{ $order->order_no }}</td>
            </tr>
            <tr>
                <th>العميل</th>
                <td>{{ $order->customer->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>التاريخ</th>
                <td>{{ optional($order->order_date)->format('Y-m-d') }}</td>
            </tr>
            <tr>
                <th>الحالة</th>
                <td>{{ $order->status }}</td>
            </tr>
            <tr>
                <th>رقم PO</th>
                <td>{{ $order->po_number ?: 'بدون PO' }}</td>
            </tr>
        </table>
    </div>

    <div class="col-md-6">
        <table class="table table-bordered">
            <tr>
                <th>نوع البيع</th>
                <td>{{ $order->is_credit ? 'آجل' : 'فوري' }}</td>
            </tr>
            <tr>
                <th>أيام الأجل</th>
                <td>{{ $order->credit_days ?: '-' }}</td>
            </tr>
            <tr>
                <th>تاريخ الاستحقاق</th>
                <td>{{ optional($order->due_date)->format('Y-m-d') ?: '-' }}</td>
            </tr>
            <tr>
                <th>البائع</th>
                <td>{{ $order->soldBy->name ?? '-' }}</td>
            </tr>
            <tr>
                <th>أنشأ بواسطة</th>
                <td>{{ $order->creator->name ?? '-' }}</td>
            </tr>
        </table>
    </div>

    @if($order->notes)
        <div class="col-md-12">
            <div class="alert alert-secondary mb-0">
                <strong>ملاحظات:</strong>
                <br>
                {!! nl2br(e($order->notes)) !!}
            </div>
        </div>
    @endif
</div>