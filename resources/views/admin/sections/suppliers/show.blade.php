@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل المورد: {{ $supplier->name }}</h4>

        <div>
            <a href="{{ route('admin.suppliers.statement', $supplier) }}" class="btn btn-info">
                <i class="bi bi-journal-text"></i> كشف حساب
            </a>

            <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع للقائمة
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body row">
            <div class="col-md-4">
                <div class="fw-bold">الاسم:</div>
                <div>{{ $supplier->name }}</div>
            </div>
            <div class="col-md-4">
                <div class="fw-bold">الهاتف:</div>
                <div>{{ $supplier->phone ?: '-' }}</div>
            </div>
            <div class="col-md-4">
                <div class="fw-bold">البريد الإلكتروني:</div>
                <div>{{ $supplier->email ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرقم الضريبي:</div>
                <div>{{ $supplier->tax_id ?: '-' }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">العنوان:</div>
                <div>{{ $supplier->address ?: '-' }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">الحالة:</div>
                <div>
                    @if($supplier->status === 'active')
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-secondary">غير نشط</span>
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الافتتاحي:</div>
                <div>{{ number_format($supplier->opening_balance, 2) }}</div>
            </div>
            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الحالي:</div>
                <div>{{ number_format($supplier->current_balance, 2) }}</div>
            </div>
        </div>
    </div>

    @if($supplier->notes)
        <div class="card">
            <div class="card-header">
                <strong>ملاحظات</strong>
            </div>
            <div class="card-body">
                {!! nl2br(e($supplier->notes)) !!}
            </div>
        </div>
    @endif

</div>
@endsection
