<form action="{{ route('admin.orders.deliver', $order->id) }}"
      method="POST"
      class="mb-3 d-inline-block">
    @csrf

    <button class="btn btn-success"
            onclick="return confirm('تأكيد تسليم الطلبية وخصم المخزون؟')">
        تسليم وخصم المخزون
    </button>
</form>

<a href="{{ route('admin.inventory.movements', ['source_type' => 'order', 'source_id' => $order->id]) }}"
   class="btn btn-outline-secondary mb-3">
    عرض في حركات المخزون العامة
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>التاريخ</th>
            <th>الصنف</th>
            <th>النوع</th>
            <th>داخل</th>
            <th>خارج</th>
            <th>المصدر</th>
            <th>ملاحظات</th>
        </tr>
    </thead>
    <tbody>
        @forelse($stockMovements as $move)
            <tr>
                <td>{{ optional($move->movement_date)->format('Y-m-d') }}</td>
                <td>{{ $move->item->name ?? '-' }}</td>
                <td>{{ $move->type }}</td>
                <td>{{ number_format((float) $move->qty_in, 3) }}</td>
                <td>{{ number_format((float) $move->qty_out, 3) }}</td>
                <td>{{ $move->source_type }} #{{ $move->source_id }}</td>
                <td>{{ $move->notes ?: '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center">لا توجد حركات مخزون لهذه الطلبية</td>
            </tr>
        @endforelse
    </tbody>
</table>