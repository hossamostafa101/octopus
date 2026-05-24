@extends('admin.layout.admin_app')

@section('title', 'تعديل بيانات التاجر')

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">تعديل بيانات التاجر: {{ $vendor->name }}</h5>
    </div>
    <div class="card-body">
      @if($errors->any())
        <div class="alert alert-danger">
          يوجد بعض الأخطاء في الإدخال، من فضلك راجع الحقول أدناه.
        </div>
      @endif

      <form action="{{ route('admin.vendors.update', $vendor) }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    @include('admin.sections.vendors._form')

    <div class="mt-3">
        <button type="submit" class="btn btn-primary">تحديث</button>
        <a href="{{ route('admin.vendors.index') }}" class="btn btn-secondary">رجوع</a>
    </div>
</form>

    </div>
  </div>
</div>
@endsection
