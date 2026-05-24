@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تعديل الصنف: {{ $item->name }}</h4>

        <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary">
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

            <form action="{{ route('admin.items.update', $item) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">اسم الصنف <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $item->name) }}" required>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الكود الداخلي (SKU)</label>
                        <input type="text" name="sku" class="form-control" value="{{ old('sku', $item->sku) }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الوحدة</label>
                        <input type="text" name="unit" class="form-control" value="{{ old('unit', $item->unit) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الفئة</label>
                        <input type="text" name="category" class="form-control" value="{{ old('category', $item->category) }}">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">حالة الضريبة</label>
                        <select name="is_vat_applicable" id="is_vat_applicable" class="form-select" required>
                            <option value="1" {{ old('is_vat_applicable', $item->is_vat_applicable ? 1 : 0) == 1 ? 'selected' : '' }}>خاضع للضريبة</option>
                            <option value="0" {{ old('is_vat_applicable', $item->is_vat_applicable ? 1 : 0) == 0 ? 'selected' : '' }}>معفي من الضريبة</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">نسبة الضريبة %</label>
                        <input type="number"
                               step="0.01"
                               min="0"
                               max="100"
                               name="vat_percent"
                               id="vat_percent"
                               class="form-control"
                               value="{{ old('vat_percent', $item->vat_percent ?? 14) }}">
                    </div>

                    <div class="col-md-12">
    <label class="form-label">الموردين الذين يوردون هذا الصنف</label>
    @php
        $selectedSuppliers = old(
            'supplier_ids',
            $item->suppliers->pluck('id')->toArray()
        );
    @endphp

    <select name="supplier_ids[]" class="form-select" multiple size="6">
        @foreach($suppliers as $supplier)
            <option value="{{ $supplier->id }}"
                @selected(in_array($supplier->id, $selectedSuppliers))>
                {{ $supplier->name }}
            </option>
        @endforeach
    </select>

    <small class="text-muted">
        يمكنك اختيار أكثر من مورد لنفس الصنف
    </small>
</div>

                    <div class="col-md-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $item->notes) }}</textarea>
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

@section('scripts')
<script>
    (function () {
        const vatStatus = document.getElementById('is_vat_applicable');
        const vatPercent = document.getElementById('vat_percent');

        function syncVatField() {
            if (!vatStatus || !vatPercent) return;

            if (vatStatus.value === '0') {
                vatPercent.value = 0;
                vatPercent.setAttribute('readonly', 'readonly');
            } else {
                vatPercent.removeAttribute('readonly');
                if (!vatPercent.value || parseFloat(vatPercent.value) === 0) {
                    vatPercent.value = 14;
                }
            }
        }

        vatStatus.addEventListener('change', syncVatField);
        syncVatField();
    })();
</script>
@endsection