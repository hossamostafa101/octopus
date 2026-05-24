@extends('admin.layout.admin_app')

@section('title','تعديل مراجعة')

@section('content')
@if (session('ok')) <div class="alert alert-success">{{ session('ok') }}</div> @endif
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="post" action="{{ route('admin.reviews.update',$review) }}" enctype="multipart/form-data">
  @csrf @method('PUT')
  @include('admin.sections.reviews._form', ['review'=>$review])
</form>
@endsection
