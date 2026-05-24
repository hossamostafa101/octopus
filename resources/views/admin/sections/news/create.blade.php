@extends('admin.layout.admin_app')

@section('title','خبر جديد')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">إنشاء خبر</h4>
  <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">
    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
  </ul></div>
@endif

<form method="post" action="{{ route('admin.news.store') }}" class="card">
  <div class="card-body">
    @include('admin.sections.news._form')
  </div>
  <div class="card-footer text-end">
    <button class="btn btn-primary">حفظ</button>
  </div>
</form>
@endsection
