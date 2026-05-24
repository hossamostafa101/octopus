@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قائمة الموظفين</h4>

        <a href="{{ route('admin.employees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة موظف جديد
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.employees.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="بحث بالاسم / الكود / الوظيفة / القسم / الهاتف">
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">كل الحالات</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </div>

                @if(request('q') || request('status'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary w-100">
                            مسح
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الكود</th>
                            <th>الاسم</th>
                            <th>اسم المستخدم</th>
                            <th>الدور</th>
                            <th>الوظيفة</th>
                            <th>القسم</th>
                            <th>الهاتف</th>
                            <th>نوع الراتب</th>
                            <th>الحالة</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $employee)
                            <tr>
                                <td>{{ $employee->id }}</td>
                                <td>{{ $employee->employee_code ?: '-' }}</td>
                                <td>{{ $employee->full_name }}</td>
                                <td>{{ optional($employee->user)->username ?: '-' }}</td>
                                <td>{{ optional(optional($employee->user)->roles->first())->name ?: '-' }}</td>
                                <td>{{ $employee->job_title ?: '-' }}</td>
                                <td>{{ $employee->department ?: '-' }}</td>
                                <td>{{ $employee->phone ?: '-' }}</td>
                                <td>
                                    @php
                                        $salaryTypeLabels = [
                                            'monthly' => 'شهري',
                                            'daily' => 'يومي',
                                            'commission' => 'عمولة فقط',
                                            'monthly_plus_commission' => 'شهري + عمولة',
                                        ];
                                    @endphp
                                    {{ $salaryTypeLabels[$employee->salary_type] ?? $employee->salary_type }}
                                </td>
                                <td>
                                    @if($employee->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-secondary">غير نشط</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.employees.show', $employee) }}"
                                       class="btn btn-sm btn-outline-info mb-1">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.employees.edit', $employee) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.employees.destroy', $employee) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الموظف وحساب الدخول المرتبط به؟');">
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
                                <td colspan="11" class="text-center py-4">
                                    لا يوجد موظفون مسجلون حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($employees instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="card-footer">
                    {{ $employees->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection