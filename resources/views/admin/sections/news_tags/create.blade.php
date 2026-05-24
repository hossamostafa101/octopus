@extends('admin.layout.admin_app')
@section('title','وسم جديد')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">إضافة وسم</h4>
  <a href="{{ route('admin.news-tags.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('admin.news-tags.store') }}" class="card">
  @csrf
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">الاسم</label>
      <input name="name" class="form-control" value="{{ old('name') }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Slug (اختياري)</label>
      <input name="slug" class="form-control" value="{{ old('slug') }}">
    </div>
  </div>
  <div class="card-footer text-end">
    <button class="btn btn-primary">حفظ</button>
  </div>
</form>
@endsection
