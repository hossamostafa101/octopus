@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header d-flex justify-content-between">
            <h5>قائمة الطلبيات</h5>
            <a href="{{ route('admin.orders.create') }}" class="btn btn-primary">
                + إنشاء طلبية
            </a>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>رقم الطلبية</th>
                        <th>العميل</th>
                        <th>التاريخ</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td>{{ $order->id }}</td>
                            <td>{{ $order->order_no }}</td>
                            <td>{{ $order->customer->name ?? '-' }}</td>
                            <td>{{ $order->order_date }}</td>
                            <td>{{ $order->status }}</td>
                            <td>
                                <a href="{{ route('admin.orders.show',$order->id) }}" class="btn btn-sm btn-info">عرض</a>
                                <a href="{{ route('admin.orders.edit',$order->id) }}" class="btn btn-sm btn-warning">تعديل</a>

                                <form action="{{ route('admin.orders.destroy',$order->id) }}"
                                      method="POST"
                                      style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('هل أنت متأكد؟')">
                                        حذف
                                    </button>
                                </form>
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