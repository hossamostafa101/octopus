@extends('admin.layout.admin_app')

@section('title','تعديل خبر')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h4 class="mb-0">تعديل: {{ $news->title }}</h4>
  <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">رجوع</a>
</div>

@if(session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if($errors->any())
  <div class="alert alert-danger"><ul class="mb-0">
    @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
  </ul></div>
@endif

<form method="post" action="{{ route('admin.news.update',$news) }}" class="card">
  @method('PUT')
  <div class="card-body">
    @include('admin.sections.news._form', ['news'=>$news])
  </div>
  <div class="card-footer d-flex justify-content-between">
    <a class="btn btn-outline-danger" href="{{ route('admin.news.destroy',$news) }}"
       onclick="event.preventDefault(); if(confirm('حذف الخبر؟')) this.nextElementSibling.submit();">حذف</a>
    <form method="post" action="{{ route('admin.news.destroy',$news) }}" class="d-none">@csrf @method('DELETE')</form>
    <button class="btn btn-primary">حفظ</button>
  </div>
</form>
@endsection
