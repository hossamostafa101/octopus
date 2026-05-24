@extends('admin.layout.admin_app')
@section('content')
<div class="container py-4">
  <h3 class="mb-3">{{ isset($brand) ? 'تعديل علامة' : 'إضافة علامة' }}</h3>

  <div class="card">
    <div class="card-body">
      <form method="post" action="{{ isset($brand) ? route('admin.catalog.brands.update',$brand) : route('admin.catalog.brands.store') }}">
        @csrf
        @if(isset($brand)) @method('PUT') @endif

        <div class="mb-3">
          <label class="form-label">اسم العلامة</label>
          <input type="text" name="name" class="form-control" required value="{{ old('name', $brand->name ?? '') }}">
        </div>

        <div class="mb-3">
          <label class="form-label">أسماء بديلة (اختياري)</label>
          <input type="text" name="aliases[]" class="form-control mb-2" placeholder="اسم بديل 1">
          <input type="text" name="aliases[]" class="form-control mb-2" placeholder="اسم بديل 2">
          {{-- ممكن تعمل JavaScript لإضافة حقول ديناميكية لاحقًا --}}
        </div>

        <button class="btn btn-primary">{{ isset($brand) ? 'تحديث' : 'حفظ' }}</button>
        <a href="{{ route('admin.catalog.brands.index') }}" class="btn btn-light">رجوع</a>
      </form>
    </div>
  </div>
</div>
@endsection
