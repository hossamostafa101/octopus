@extends('admin.layout.admin_app')
@section('title','مقال جديد')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">إنشاء مقال</h4>
  <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if($errors->any())
  <div class="alert alert-danger">
    <strong>تحقق من الحقول:</strong>
    <ul class="mb-0">
      @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
  </div>
@endif

<form method="post" action="{{ route('admin.articles.store') }}">
  @csrf
  @include('admin.sections.articles._form', ['article' => new \App\Models\Article()])
</form>
@endsection
