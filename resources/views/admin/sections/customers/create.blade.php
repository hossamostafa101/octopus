@extends('admin.layout.admin_app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">إضافة عميل / شركة جديد</h4>

            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع للقائمة
            </a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>تنبيه!</strong> من فضلك راجع الأخطاء التالية:
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form action="{{ route('admin.customers.store') }}" method="POST">
                    @csrf

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label class="form-label">اسم العميل / الشركة <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">مسؤول الاتصال</label>
                            <input type="text" name="contact_person" class="form-control"
                                value="{{ old('contact_person') }}">
                        </div>

                        {{-- <div class="col-md-4">
                            <label class="form-label">الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                        </div> --}}

                        <div class="col-md-4">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">الرقم الضريبي</label>
                            <input type="text" name="tax_id" class="form-control" value="{{ old('tax_id') }}">
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">العنوان</label>
                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">الرصيد الافتتاحي</label>
                            <input type="number" step="0.01" name="opening_balance" class="form-control"
                                value="{{ old('opening_balance', 0) }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">الحالة</label>
                            <select name="status" class="form-select">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>نشط
                                </option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>غير نشط
                                </option>
                            </select>
                        </div>


                        <div class="col-md-4">
    <label class="form-label">الموظف المسؤول</label>
    <select name="assigned_employee_id" class="form-select">
        <option value="">بدون</option>
        @foreach($employees as $employee)
            <option value="{{ $employee->id }}" {{ old('assigned_employee_id') == $employee->id ? 'selected' : '' }}>
                {{ $employee->full_name }}
                @if($employee->employee_code)
                    - {{ $employee->employee_code }}
                @endif
            </option>
        @endforeach
    </select>
</div>



                        <div class="col-md-12 mt-3">
                            <label class="form-label">جهات الاتصال</label>

                            <table class="table table-bordered" id="contacts-table">
                                <thead>
                                    <tr>
                                        <th>الاسم</th>
                                        <th>الوظيفة</th>
                                        <th>الهاتف</th>
                                        <th>الإيميل</th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $contacts = old('contacts', $customer->contacts ?? []);
                                    @endphp

                                    @forelse($contacts as $i => $c)
                                        <tr>
                                            <td><input type="text" name="contacts[{{ $i }}][name]"
                                                    class="form-control" value="{{ $c['name'] ?? ($c->name ?? '') }}"></td>
                                            <td><input type="text" name="contacts[{{ $i }}][position]"
                                                    class="form-control"
                                                    value="{{ $c['position'] ?? ($c->position ?? '') }}"></td>
                                            <td><input type="text" name="contacts[{{ $i }}][phone]"
                                                    class="form-control" value="{{ $c['phone'] ?? ($c->phone ?? '') }}"></td>
                                            <td><input type="email" name="contacts[{{ $i }}][email]"
                                                    class="form-control" value="{{ $c['email'] ?? ($c->email ?? '') }}"></td>
                                            <td><button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td><input type="text" name="contacts[0][name]" class="form-control"></td>
                                            <td><input type="text" name="contacts[0][position]" class="form-control">
                                            </td>
                                            <td><input type="text" name="contacts[0][phone]" class="form-control"></td>
                                            <td><input type="email" name="contacts[0][email]" class="form-control"></td>
                                            <td><button type="button" class="btn btn-danger btn-sm remove-row">×</button>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <button type="button" class="btn btn-sm btn-primary" id="add-contact">
                                + إضافة جهة اتصال
                            </button>
                        </div>






                        <div class="col-md-12">
                            <label class="form-label">ملاحظات</label>
                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        </div>

                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check2-circle"></i> حفظ العميل
                        </button>

                        <button type="reset" class="btn btn-outline-secondary">
                            إعادة تعيين
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
@endsection


@section('scripts')
<script>
let index = 1;

document.getElementById('add-contact').addEventListener('click', function () {
    let row = `
        <tr>
            <td><input type="text" name="contacts[${index}][name]" class="form-control"></td>
            <td><input type="text" name="contacts[${index}][position]" class="form-control"></td>
            <td><input type="text" name="contacts[${index}][phone]" class="form-control"></td>
            <td><input type="email" name="contacts[${index}][email]" class="form-control"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">×</button></td>
        </tr>
    `;
    document.querySelector('#contacts-table tbody').insertAdjacentHTML('beforeend', row);
    index++;
});

document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-row')) {
        e.target.closest('tr').remove();
    }
});
</script>
@endsection