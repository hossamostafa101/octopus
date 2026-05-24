@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل العميل: {{ $customer->name }}</h4>

        <div>
            <a href="{{ route('admin.customers.statement', $customer) }}" class="btn btn-info">
                <i class="bi bi-journal-text"></i> كشف حساب
            </a>

            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع للقائمة
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body row">
            <div class="col-md-6">
                <div class="fw-bold">اسم العميل / الشركة:</div>
                <div>{{ $customer->name }}</div>
            </div>
            <div class="col-md-6">
                <div class="fw-bold">مسؤول الاتصال:</div>
                <div>{{ $customer->contact_person ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الهاتف:</div>
                <div>{{ $customer->phone ?: '-' }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">البريد الإلكتروني:</div>
                <div>{{ $customer->email ?: '-' }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرقم الضريبي:</div>
                <div>{{ $customer->tax_id ?: '-' }}</div>
            </div>

            <div class="col-md-8 mt-3">
                <div class="fw-bold">العنوان:</div>
                <div>{{ $customer->address ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الحالة:</div>
                <div>
                    @if($customer->status === 'active')
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-secondary">غير نشط</span>
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
    <div class="fw-bold">الموظف المسؤول:</div>
    <div>{{ optional($customer->assignedEmployee)->full_name ?: '-' }}</div>
</div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الافتتاحي:</div>
                <div>{{ number_format($customer->opening_balance, 2) }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الحالي:</div>
                <div>{{ number_format($customer->current_balance, 2) }}</div>
            </div>
        </div>
    </div>

    @if($customer->notes)
        <div class="card">
            <div class="card-header">
                <strong>ملاحظات</strong>
            </div>
            <div class="card-body">
                {!! nl2br(e($customer->notes)) !!}
            </div>
        </div>
    @endif


     @if($customer->contacts->count())
    <div class="card mt-3">
        <div class="card-header">جهات الاتصال</div>
        <div class="card-body">
            @foreach($customer->contacts as $c)
                <div class="mb-2">
                    <strong>{{ $c->name }}</strong>
                    ({{ $c->position }}) - {{ $c->phone }}
                </div>
            @endforeach
        </div>
    </div>
@endif
</div>
@endsection
