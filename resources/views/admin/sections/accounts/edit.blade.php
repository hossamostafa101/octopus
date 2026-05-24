@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تعديل الحساب: {{ $account->name }}</h4>

        <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع لقائمة الحسابات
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

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.accounts.update', $account) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">اسم الحساب <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $account->name) }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الكود</label>
                        <input type="text"
                               name="code"
                               class="form-control"
                               value="{{ old('code', $account->code) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">نوع الحساب <span class="text-danger">*</span></label>
                        <select name="type" class="form-select" required>
                            <option value="bank" {{ old('type', $account->type) === 'bank' ? 'selected' : '' }}>حساب بنكي</option>
                            <option value="cash" {{ old('type', $account->type) === 'cash' ? 'selected' : '' }}>خزنة نقدية</option>
                            <option value="employee_advance" {{ old('type', $account->type) === 'employee_advance' ? 'selected' : '' }}>عهدة موظف</option>
                            <option value="other" {{ old('type', $account->type) === 'other' ? 'selected' : '' }}>أخرى</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">مرتبط بموظف (للعهدة)</label>
                        <select name="related_user_id" class="form-select">
                            <option value="">لا يوجد</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ old('related_user_id', $account->related_user_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} (ID: {{ $user->id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            الرصيد الافتتاحي
                            <small class="text-muted d-block">يفضل ضبطه عند إنشاء الحساب فقط</small>
                        </label>
                        <input type="number"
                               step="0.01"
                               name="opening_balance"
                               class="form-control"
                               value="{{ old('opening_balance', $account->opening_balance) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $account->status) === 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ old('status', $account->status) === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                        </select>
                    </div>

                </div>

                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check2-circle"></i> حفظ التعديلات
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
