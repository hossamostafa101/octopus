<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'purchase']) }}"
       class="btn btn-sm btn-outline-primary">
        + شراء
    </a>

    <a href="{{ route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'sale']) }}"
       class="btn btn-sm btn-outline-success">
        + فاتورة بيع
    </a>

    <a href="{{ route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'sale_collection']) }}"
       class="btn btn-sm btn-outline-info">
        + تحصيل
    </a>

    <a href="{{ route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'supplier_payment']) }}"
       class="btn btn-sm btn-outline-warning">
        + سداد مورد
    </a>

    <a href="{{ route('admin.daily_entries.create', ['order_id' => $order->id, 'kind' => 'expense']) }}"
       class="btn btn-sm btn-outline-danger">
        + مصروف
    </a>

    <a href="{{ route('admin.daily_entries.index', ['order_id' => $order->id]) }}"
       class="btn btn-sm btn-secondary">
        عرض في اليومية العامة
    </a>


    <form action="{{ route('admin.orders.create_sale_entry', $order->id) }}"
      method="POST"
      class="d-inline-block"
      onsubmit="return confirm('هل تريد إنشاء فاتورة بيع من أصناف الطلبية؟');">
    @csrf

    <button type="submit" class="btn btn-sm btn-success">
        إنشاء فاتورة بيع من الطلبية
    </button>
</form>



<form action="{{ route('admin.orders.create_collection_entry', $order->id) }}"
      method="POST"
      class="d-inline-block"
      onsubmit="return confirm('هل تريد إنشاء قيد تحصيل لهذه الطلبية؟');">
    @csrf

    <button type="submit" class="btn btn-sm btn-info">
        تحصيل من الطلبية
    </button>
</form>



</div>

<table class="table table-bordered table-striped align-middle">
    <thead>
        <tr>
            <th>التاريخ</th>
            <th>النوع</th>
            <th>الوصف</th>
            <th>عميل / مورد</th>
            <th>الحساب</th>
            <th>الإجمالي</th>
            <th>الاستحقاق</th>
            <th>إجراء</th>
        </tr>
    </thead>
    <tbody>
        @forelse($dailyEntries as $entry)
            @php
                $isOverdue = !$entry->is_collected && $entry->due_date && $entry->due_date->isPast();
            @endphp

            <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                <td>{{ optional($entry->entry_date)->format('Y-m-d') }}</td>
                <td>{{ $entry->kind }}</td>
                <td>{{ $entry->description ?: '-' }}</td>
                <td>{{ $entry->customer->name ?? $entry->supplier->name ?? '-' }}</td>
                <td>{{ $entry->account->name ?? '-' }}</td>
                <td>{{ number_format((float) $entry->total_amount, 2) }}</td>
                <td>{{ optional($entry->due_date)->format('Y-m-d') ?: '-' }}</td>
                <td>
                    <a href="{{ route('admin.daily_entries.edit', $entry) }}"
                       class="btn btn-sm btn-outline-primary">
                        تعديل
                    </a>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="text-center">لا توجد قيود يومية مرتبطة بهذه الطلبية</td>
            </tr>
        @endforelse
    </tbody>
</table>