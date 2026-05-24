@extends('admin.layout.admin_app')

@section('title','مراجعة جديدة')

@section('content')
@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
    </ul>
  </div>
@endif

<form method="post" action="{{ route('admin.reviews.store') }}" enctype="multipart/form-data">
  @csrf
  @include('admin.sections.reviews._form', ['review'=>$review])
</form>
@endsection
