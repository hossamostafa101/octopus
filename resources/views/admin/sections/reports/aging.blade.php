@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-header">
            <h5>الآجل والمتأخرات</h5>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label>تاريخ مرجعي</label>
                        <input type="date" name="as_of" value="{{ $asOf }}" class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label>مستحق خلال (أيام)</label>
                        <input type="number" name="due_in_days" value="{{ request('due_in_days') }}"
                               class="form-control" placeholder="مثال: 7">
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="only_overdue" value="1"
                                   {{ request('only_overdue') == '1' ? 'checked' : '' }}>
                            <label class="form-check-label">متأخر فقط</label>
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">عرض</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                <tr>
                    <th>رقم الطلبية</th>
                    <th>العميل</th>
                    <th>تاريخ الطلبية</th>
                    <th>تاريخ الاستحقاق</th>
                    <th>الحالة</th>
                    <th>إجراء</th>
                </tr>
                </thead>
                <tbody>
                @forelse($orders as $order)
                    @php
                        $overdue = $order->due_date && $order->due_date < $asOf;
                    @endphp
                    <tr class="{{ $overdue ? 'table-danger' : '' }}">
                        <td>{{ $order->order_no }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->order_date }}</td>
                        <td>{{ $order->due_date ?? '-' }}</td>
                        <td>{{ $order->status }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                عرض الطلبية
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">لا يوجد نتائج</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            {{ $orders->links() }}

        </div>
    </div>

</div>
@endsection