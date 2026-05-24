@extends('admin.layout.admin_app')

@section('title', 'تعديل بيانات السائق')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">تعديل بيانات السائق: {{ $driver->user->name ?? ('#'.$driver->id) }}</h4>

    <form action="{{ route('admin.drivers.update', $driver) }}" method="POST"
                  enctype="multipart/form-data"> 
        @csrf
        @method('PUT')

        @include('admin.sections.drivers._form', ['driver' => $driver])

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary">
                رجوع
            </a>
            <button type="submit" class="btn btn-primary">
                تحديث البيانات
            </button>
        </div>
    </form>
</div>
@endsection
