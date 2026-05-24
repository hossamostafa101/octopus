@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تعديل بيانات المورد: {{ $supplier->name }}</h4>

        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">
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

    <div class="card">
        <div class="card-body">

            <form action="{{ route('admin.suppliers.update', $supplier) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">اسم المورد <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name', $supplier->name) }}"
                               required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الهاتف</label>
                        <input type="text"
                               name="phone"
                               class="form-control"
                               value="{{ old('phone', $supplier->phone) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">البريد الإلكتروني</label>
                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ old('email', $supplier->email) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الرقم الضريبي</label>
                        <input type="text"
                               name="tax_id"
                               class="form-control"
                               value="{{ old('tax_id', $supplier->tax_id) }}">
                    </div>

                    <div class="col-md-8">
                        <label class="form-label">العنوان</label>
                        <input type="text"
                               name="address"
                               class="form-control"
                               value="{{ old('address', $supplier->address) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">
                            الرصيد الافتتاحي
                            <small class="text-muted d-block">استخدم بحذر (من الأفضل ضبطه عند الإنشاء فقط)</small>
                        </label>
                        <input type="number"
                               step="0.01"
                               name="opening_balance"
                               class="form-control"
                               value="{{ old('opening_balance', $supplier->opening_balance) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الحالة</label>
                        <select name="status" class="form-select">
                            <option value="active" {{ old('status', $supplier->status) === 'active' ? 'selected' : '' }}>نشط</option>
                            <option value="inactive" {{ old('status', $supplier->status) === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                        </select>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes"
                                  class="form-control"
                                  rows="3">{{ old('notes', $supplier->notes) }}</textarea>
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
