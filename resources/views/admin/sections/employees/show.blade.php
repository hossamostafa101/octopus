@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل الموظف: {{ $employee->full_name }}</h4>

        <div>
            <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> تعديل
            </a>

            <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع للقائمة
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <strong>بيانات الموظف</strong>
        </div>
        <div class="card-body row">

            <div class="col-md-4">
                <div class="fw-bold">الاسم الكامل:</div>
                <div>{{ $employee->full_name }}</div>
            </div>

            <div class="col-md-4">
                <div class="fw-bold">كود الموظف:</div>
                <div>{{ $employee->employee_code ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="fw-bold">الوظيفة:</div>
                <div>{{ $employee->job_title ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">القسم:</div>
                <div>{{ $employee->department ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الهاتف:</div>
                <div>{{ $employee->phone ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">البريد الإلكتروني الوظيفي:</div>
                <div>{{ $employee->email ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الرقم القومي:</div>
                <div>{{ $employee->national_id ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">تاريخ التعيين:</div>
                <div>{{ optional($employee->hire_date)->format('Y-m-d') ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الحالة:</div>
                <div>
                    @if($employee->status === 'active')
                        <span class="badge bg-success">نشط</span>
                    @else
                        <span class="badge bg-secondary">غير نشط</span>
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">نوع الراتب:</div>
                <div>
                    @php
                        $salaryTypeLabels = [
                            'monthly' => 'شهري',
                            'daily' => 'يومي',
                            'commission' => 'عمولة فقط',
                            'monthly_plus_commission' => 'شهري + عمولة',
                        ];
                    @endphp
                    {{ $salaryTypeLabels[$employee->salary_type] ?? $employee->salary_type }}
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الراتب الأساسي:</div>
                <div>{{ number_format((float) $employee->basic_salary, 2) }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">نوع العمولة:</div>
                <div>
                    @if($employee->commission_type === 'fixed')
                        مبلغ ثابت
                    @elseif($employee->commission_type === 'percent')
                        نسبة مئوية
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">قيمة العمولة:</div>
                <div>
                    @if($employee->commission_type === 'percent' && $employee->commission_value !== null)
                        {{ number_format((float) $employee->commission_value, 2) }}%
                    @elseif($employee->commission_value !== null)
                        {{ number_format((float) $employee->commission_value, 2) }}
                    @else
                        -
                    @endif
                </div>
            </div>

            <div class="col-md-8 mt-3">
                <div class="fw-bold">العنوان:</div>
                <div>{{ $employee->address ?: '-' }}</div>
            </div>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <strong>بيانات حساب الدخول</strong>
        </div>
        <div class="card-body row">

            <div class="col-md-4">
                <div class="fw-bold">اسم المستخدم:</div>
                <div>{{ optional($employee->user)->username ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="fw-bold">البريد الإلكتروني للدخول:</div>
                <div>{{ optional($employee->user)->email ?: '-' }}</div>
            </div>

            <div class="col-md-4">
                <div class="fw-bold">الدور:</div>
                <div>{{ optional(optional($employee->user)->roles->first())->name ?: '-' }}</div>
            </div>

        </div>
    </div>

    @if($employee->assignedCustomers->count())
        <div class="card mb-3">
            <div class="card-header">
                <strong>العملاء المرتبطون بهذا الموظف</strong>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($employee->assignedCustomers as $customer)
                        <div class="col-md-4 mb-2">
                            <a href="{{ route('admin.customers.show', $customer) }}" class="text-decoration-none">
                                {{ $customer->name }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    @if($employee->notes)
        <div class="card">
            <div class="card-header">
                <strong>ملاحظات</strong>
            </div>
            <div class="card-body">
                {!! nl2br(e($employee->notes)) !!}
            </div>
        </div>
    @endif

</div>
@endsection