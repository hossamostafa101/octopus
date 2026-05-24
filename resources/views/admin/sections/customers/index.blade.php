@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قائمة العملاء / الشركات</h4>

        <a href="{{ route('admin.customers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة عميل جديد
        </a>
    </div>

    {{-- رسائل فلاش --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- نموذج البحث --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.customers.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="بحث بالاسم / مسؤول الاتصال / الهاتف / الرقم الضريبي">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </div>

                @if(request('q'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary w-100">
                            مسح البحث
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- جدول العملاء --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم العميل / الشركة</th>
                            <th>مسؤول الاتصال</th>
                            <th>الهاتف</th>
                            <th>الرقم الضريبي</th>
                            <th class="text-end">رصيد افتتاحي</th>
                            <th class="text-end">الرصيد الحالي</th>
                            <th>الحالة</th>
                            <th>الموظف المسؤول</th>
                            <th>تاريخ الإنشاء</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customers as $customer)
                            <tr>
                                <td>{{ $customer->id }}</td>
                                <td>{{ $customer->name }}</td>
                                <td>{{ $customer->contact_person }}</td>
                                <td>{{ $customer->phone }}</td>
                                <td>{{ $customer->tax_id }}</td>
                                <td class="text-end">{{ number_format($customer->opening_balance, 2) }}</td>
                                <td class="text-end">{{ number_format($customer->current_balance, 2) }}</td>
                                <td>
                                    @if($customer->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-secondary">غير نشط</span>
                                    @endif
                                </td>
                                <td>{{ optional($customer->assignedEmployee)->full_name ?: '-' }}</td>
                                <td>{{ optional($customer->created_at)->format('Y-m-d') }}</td>
                                <td class="text-center">

                                    <a href="{{ route('admin.customers.statement', $customer) }}"
                                       class="btn btn-sm btn-outline-info mb-1">
                                        <i class="bi bi-journal-text"></i> كشف حساب
                                    </a>

                                    <a href="{{ route('admin.customers.edit', $customer) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.customers.destroy', $customer) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا العميل؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger mb-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    لا يوجد عملاء مسجلون حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($customers instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="card-footer">
                    {{ $customers->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
