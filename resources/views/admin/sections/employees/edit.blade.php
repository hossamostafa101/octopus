@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تعديل بيانات الموظف: {{ $employee->full_name }}</h4>

        <a href="{{ route('admin.employees.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع للقائمة
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>تنبيه!</strong> من فضلك راجع الأخطاء التالية:
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $currentRole = old('role_name', optional(optional($employee->user)->roles->first())->name);
    @endphp

    <form action="{{ route('admin.employees.update', $employee) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="card mb-3">
            <div class="card-header">
                <strong>بيانات الموظف</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">كود الموظف</label>
                        <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code', $employee->employee_code) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                        <input type="text" name="full_name" class="form-control" value="{{ old('full_name', $employee->full_name) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الوظيفة</label>
                        <input type="text" name="job_title" class="form-control" value="{{ old('job_title', $employee->job_title) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">القسم</label>
                        <input type="text" name="department" class="form-control" value="{{ old('department', $employee->department) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الهاتف</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">البريد الإلكتروني الوظيفي</label>
                        <input type="email" name="work_email" class="form-control" value="{{ old('work_email', $employee->email) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الرقم القومي</label>
                        <input type="text" name="national_id" class="form-control" value="{{ old('national_id', $employee->national_id) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">تاريخ التعيين</label>
                        <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', optional($employee->hire_date)->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ old('status', $employee->status) === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">نوع الراتب <span class="text-danger">*</span></label>
                        <select name="salary_type" id="salary_type" class="form-select" required>
                            <option value="monthly" {{ old('salary_type', $employee->salary_type) === 'monthly' ? 'selected' : '' }}>شهري</option>
                            <option value="daily" {{ old('salary_type', $employee->salary_type) === 'daily' ? 'selected' : '' }}>يومي</option>
                            <option value="commission" {{ old('salary_type', $employee->salary_type) === 'commission' ? 'selected' : '' }}>عمولة فقط</option>
                            <option value="monthly_plus_commission" {{ old('salary_type', $employee->salary_type) === 'monthly_plus_commission' ? 'selected' : '' }}>شهري + عمولة</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الراتب الأساسي</label>
                        <input type="number" step="0.01" min="0" name="basic_salary" class="form-control" value="{{ old('basic_salary', $employee->basic_salary) }}">
                    </div>

                    <div class="col-md-4 commission-fields">
                        <label class="form-label">نوع العمولة</label>
                        <select name="commission_type" class="form-select">
                            <option value="">بدون</option>
                            <option value="fixed" {{ old('commission_type', $employee->commission_type) === 'fixed' ? 'selected' : '' }}>مبلغ ثابت</option>
                            <option value="percent" {{ old('commission_type', $employee->commission_type) === 'percent' ? 'selected' : '' }}>نسبة مئوية</option>
                        </select>
                    </div>

                    <div class="col-md-4 commission-fields">
                        <label class="form-label">قيمة العمولة</label>
                        <input type="number" step="0.01" min="0" name="commission_value" class="form-control" value="{{ old('commission_value', $employee->commission_value) }}">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">العنوان</label>
                        <input type="text" name="address" class="form-control" value="{{ old('address', $employee->address) }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $employee->notes) }}</textarea>
                    </div>

                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <strong>بيانات حساب الدخول</strong>
            </div>
            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-4">
                        <label class="form-label">اسم المستخدم <span class="text-danger">*</span></label>
                        <input type="text" name="username" class="form-control" value="{{ old('username', optional($employee->user)->username) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">البريد الإلكتروني للدخول <span class="text-danger">*</span></label>
                        <input type="email" name="login_email" class="form-control" value="{{ old('login_email', optional($employee->user)->email) }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الدور / الصلاحية</label>
                        <select name="role_name" class="form-select">
                            <option value="">بدون دور</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}" {{ $currentRole === $role->name ? 'selected' : '' }}>
                                    {{ $role->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">كلمة المرور الجديدة</label>
                        <input type="password" name="password" class="form-control">
                        <small class="text-muted">اتركها فارغة إذا كنت لا تريد تغييرها</small>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">تأكيد كلمة المرور الجديدة</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check2-circle"></i> حفظ التعديلات
            </button>
        </div>
    </form>

</div>
@endsection

@section('scripts')
<script>
    (function () {
        const salaryType = document.getElementById('salary_type');
        const commissionFields = document.querySelectorAll('.commission-fields');

        function toggleCommissionFields() {
            const val = salaryType ? salaryType.value : '';
            const show = ['commission', 'monthly_plus_commission'].includes(val);

            commissionFields.forEach(el => {
                el.style.display = show ? '' : 'none';
            });
        }

        if (salaryType) {
            salaryType.addEventListener('change', toggleCommissionFields);
            toggleCommissionFields();
        }
    })();
</script>
@endsection