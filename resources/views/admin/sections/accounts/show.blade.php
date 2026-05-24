@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل الحساب: {{ $account->name }}</h4>

        <div>
            <a href="{{ route('admin.accounts.statement', $account) }}" class="btn btn-info">
                <i class="bi bi-journal-text"></i> كشف حساب
            </a>

            <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع لقائمة الحسابات
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body row">
            <div class="col-md-6">
                <div class="fw-bold">اسم الحساب:</div>
                <div>{{ $account->name }}</div>
            </div>

            <div class="col-md-3">
                <div class="fw-bold">الكود:</div>
                <div>{{ $account->code ?: '-' }}</div>
            </div>

            <div class="col-md-3">
                <div class="fw-bold">نوع الحساب:</div>
                <div>
                    @php
                        $typeLabel = $account->type;
                        if ($account->type === 'bank') {
                            $typeLabel = 'حساب بنكي';
                        } elseif ($account->type === 'cash') {
                            $typeLabel = 'خزنة نقدية';
                        } elseif ($account->type === 'employee_advance') {
                            $typeLabel = 'عهدة موظف';
                        } elseif ($account->type === 'other') {
                            $typeLabel = 'أخرى';
                        }
                    @endphp
                    {{ $typeLabel }}
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">مرتبط بموظف:</div>
                <div>
                    @if($account->relatedUser)
                        {{ $account->relatedUser->name }} (ID: {{ $account->relatedUser->id }})
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الافتتاحي:</div>
                <div>{{ number_format($account->opening_balance, 2) }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرصيد الحالي:</div>
                <div>{{ number_format($account->current_balance, 2) }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الحالة:</div>
                <div>
                    @if($account->status === 'active')
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-secondary">غير نشط</span>
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">تاريخ الإنشاء:</div>
                <div>{{ optional($account->created_at)->format('Y-m-d H:i') }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">آخر تحديث:</div>
                <div>{{ optional($account->updated_at)->format('Y-m-d H:i') }}</div>
            </div>
        </div>
    </div>

</div>
@endsection
