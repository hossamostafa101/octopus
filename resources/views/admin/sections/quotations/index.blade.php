@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h4>عروض الأسعار</h4>
        <a href="{{ route('admin.quotations.create') }}" class="btn btn-primary">
            + إضافة عرض سعر
        </a>
    </div>

    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="بحث برقم أو ملاحظات">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">-- الحالة --</option>
                @foreach($statuses as $key => $label)
                    <option value="{{ $key }}" {{ ($status ?? '') == $key ? 'selected' : '' }}>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="customer_id" class="form-control">
                <option value="">-- العميل --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ ($customerId ?? '') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-success w-100">فلترة</button>
        </div>
    </form>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>رقم العرض</th>
                <th>العميل</th>
                <th>التاريخ</th>
                <th>من عمل العرض</th>
                <th>الحالة</th>
                <th>الإجمالي</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotations as $q)
                <tr>
                    <td>{{ $q->id }}</td>
                    <td>{{ $q->quote_no }}</td>
                    <td>{{ $q->customer->name ?? '-' }}</td>
                    <td>{{ $q->quote_date }}</td>
                    <td>{{ optional($q->quotedBy)->name ?: '-' }}</td>
                    <td>{{ $statuses[$q->status] ?? $q->status }}</td>
                    <td>{{ number_format($q->total,2) }}</td>
                    <td>
                        <a href="{{ route('admin.quotations.show',$q->id) }}" class="btn btn-sm btn-info">عرض</a>
                        <a href="{{ route('admin.quotations.edit',$q->id) }}" class="btn btn-sm btn-warning">تعديل</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $quotations->links() }}

</div>
@endsection