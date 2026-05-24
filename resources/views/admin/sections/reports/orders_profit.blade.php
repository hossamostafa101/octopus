@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-header">
            <h5>أرباح الطلبيات</h5>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label>من</label>
                        <input type="date" name="from" value="{{ $from }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>إلى</label>
                        <input type="date" name="to" value="{{ $to }}" class="form-control">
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
                    <th>التاريخ</th>
                    <th>إجمالي البيع</th>
                    <th>تكلفة البضاعة</th>
                    <th>مصاريف مباشرة</th>
                    <th>الربح</th>
                    <th>إجراء</th>
                </tr>
                </thead>
                <tbody>
                @foreach($orders as $order)
                    @php
                        // تعتمد على Accessors اللي في Model Order
                        $sales = $order->sales_total;
                        $cogs = $order->cogs_total;
                        $exp = $order->direct_expenses_total;
                        $profit = $order->profit;
                    @endphp
                    <tr>
                        <td>{{ $order->order_no }}</td>
                        <td>{{ $order->customer->name ?? '-' }}</td>
                        <td>{{ $order->order_date }}</td>
                        <td>{{ number_format($sales, 2) }}</td>
                        <td>{{ number_format($cogs, 2) }}</td>
                        <td>{{ number_format($exp, 2) }}</td>
                        <td class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                            {{ number_format($profit, 2) }}
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-info">
                                عرض
                            </a>
                            <a href="{{ route('admin.orders.profit', $order->id) }}" class="btn btn-sm btn-success">
                                تفاصيل الربح
                            </a>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            {{ $orders->links() }}

        </div>
    </div>

</div>
@endsection