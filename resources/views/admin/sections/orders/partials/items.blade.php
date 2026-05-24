<table class="table table-bordered align-middle">
    <thead>
        <tr>
            <th>الصنف</th>
            <th>الكمية</th>
            <th>السعر</th>
            <th>الخصم</th>
            <th>تكلفة وقت البيع</th>
            <th>الإجمالي</th>
        </tr>
    </thead>
    <tbody>
        @forelse($order->lines as $line)
            <tr>
                <td>{{ $line->item->name ?? '-' }}</td>
                <td>{{ number_format((float) $line->qty, 3) }}</td>
                <td>{{ number_format((float) $line->unit_price, 2) }}</td>
                <td>{{ number_format((float) ($line->discount ?? 0), 2) }}</td>
                <td>{{ number_format((float) ($line->cost_snapshot ?? 0), 2) }}</td>
                <td>{{ number_format((float) $line->line_total, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">لا توجد أصناف في هذه الطلبية</td>
            </tr>
        @endforelse
    </tbody>
</table>