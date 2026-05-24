@extends('admin.layout.admin_app')
@section('title','تعديل وسم')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">تعديل وسم</h4>
  <a href="{{ route('admin.news-tags.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<form method="post" action="{{ route('admin.news-tags.update',$tag) }}" class="card">
  @csrf @method('PUT')
  <div class="card-body row g-3">
    <div class="col-md-6">
      <label class="form-label">الاسم</label>
      <input name="name" class="form-control" value="{{ old('name',$tag->name) }}" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Slug</label>
      <input name="slug" class="form-control" value="{{ old('slug',$tag->slug) }}">
    </div>
  </div>
  <div class="card-footer d-flex justify-content-between">
    <a class="btn btn-outline-danger" href="{{ route('admin.news-tags.destroy',$tag) }}"
       onclick="event.preventDefault(); if(confirm('حذف الوسم؟')) this.nextElementSibling.submit();">حذف</a>
    <form method="post" action="{{ route('admin.news-tags.destroy',$tag) }}" class="d-none">@csrf @method('DELETE')</form>
    <button class="btn btn-primary">حفظ</button>
  </div>
</form>
@endsection
