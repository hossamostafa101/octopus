@extends('admin.layout.admin_app')

@section('title', 'إضافة سائق جديد')

@section('content')
<div class="container-fluid py-3">
    <h4 class="mb-3">إضافة سائق جديد</h4>

    <form action="{{ route('admin.drivers.store') }}" method="POST"
                  enctype="multipart/form-data"> 
        @csrf

        @include('admin.sections.drivers._form')

        <div class="mt-3 d-flex justify-content-between">
            <a href="{{ route('admin.drivers.index') }}" class="btn btn-outline-secondary">
                إلغاء
            </a>
            <button type="submit" class="btn btn-success">
                حفظ السائق
            </button>
        </div>
    </form>
</div>
@endsection
