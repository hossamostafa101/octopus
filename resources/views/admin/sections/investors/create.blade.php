@extends('admin.layout.admin_app')

@section('title', 'إضافة مستثمر')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة مستثمر جديد</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء التالية:</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.investors.store') }}" method="POST">
                @csrf
                @include('admin.sections.investors._form', ['buttonText' => 'إضافة'])
            </form>
        </div>
    </div>

</div>
@endsection
