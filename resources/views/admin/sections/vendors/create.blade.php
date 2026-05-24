{{-- resources/views/admin/vendors/create.blade.php --}}
@extends('admin.layout.admin_app')

@section('title', 'إضافة تاجر جديد')

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">إضافة تاجر جديد</h5>
    </div>
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger">
          يوجد بعض الأخطاء في الإدخال، من فضلك راجع الحقول أدناه.
        </div>
      @endif

     <form action="{{ route('admin.vendors.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    @include('admin.sections.vendors._form')

    <div class="mt-3">
        <button type="submit" class="btn btn-primary">حفظ</button>
        <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">إلغاء</a>
    </div>
</form>

    </div>
  </div>
</div>
@endsection
