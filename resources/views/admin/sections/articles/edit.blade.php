@extends('admin.layout.admin_app')
@section('title','تعديل مقال')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">تعديل مقال: {{ $article->title }}</h4>
  <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if(session('ok'))
  <div class="alert alert-success">{{ session('ok') }}</div>
@endif

@if($errors->any())
  <div class="alert alert-danger">  
    <strong>تحقق من الحقول:</strong>
    <ul class="mb-0">
      @foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach
    </ul>
  </div>
@endif

<form method="post" action="{{ route('admin.articles.update', $article->id) }}">
  @csrf @method('PUT')
  @include('admin.sections.articles._form', ['article'=>$article])
</form>
@endsection
