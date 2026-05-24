<table class="table table-bordered">
    <thead>
        <tr>
            <th>الوصف</th>
            <th>الصنف</th>
            <th>المدفوع له</th>
            <th>المبلغ</th>
            <th>طريقة الدفع</th>
            <th>الاستحقاق</th>
            <th>الحساب</th>
            <th>التاريخ</th>
            <th>إجراء</th>
        </tr>
    </thead>
    <tbody>
        @forelse($order->expenses as $exp)
            <tr>
                <td>{{ $exp->title }}</td>
                <td>{{ $exp->item->name ?? '-' }}</td>
                <td>{{ $exp->payee_name ?? '-' }}</td>
                <td>{{ number_format((float) $exp->amount, 2) }}</td>
                <td>{{ $exp->payment_method }}</td>
                <td>
                    @if($exp->is_credit)
                        {{ optional($exp->due_date)->format('Y-m-d') ?: '-' }}
                    @else
                        -
                    @endif
                </td>
                <td>{{ $exp->account->name ?? '-' }}</td>
                <td>{{ optional($exp->expense_date)->format('Y-m-d') ?: '-' }}</td>
                <td>
                    <form action="{{ route('admin.orders.expenses.destroy', [$order->id, $exp->id]) }}"
                          method="POST"
                          class="d-inline-block">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('حذف المصروف؟')">
                            حذف
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9" class="text-center">لا يوجد مصاريف بعد</td>
            </tr>
        @endforelse
    </tbody>
</table>