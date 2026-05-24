@extends('admin.layout.admin_app')

@section('content')
<div class="container py-4">
  <h3 class="mb-3">تعديل: {{ $device->name }}</h3>
  <div class="card">
    <form class="card-body" method="post" action="{{ route('admin.catalog.devices.update',$device) }}" enctype="multipart/form-data">
      @csrf @method('PUT')
      @include('admin.sections.catalog.devices._form', ['device' => $device])
      <div class="mt-3">
        <button class="btn btn-primary">تحديث</button>
        <a href="{{ route('admin.catalog.devices.index') }}" class="btn btn-outline-secondary">رجوع</a>
      </div>
    </form>
  </div>
</div>
@endsection
