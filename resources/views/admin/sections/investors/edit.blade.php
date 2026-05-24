@extends('admin.layout.admin_app')

@section('title', 'تعديل مستثمر')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل بيانات المستثمر: {{ $investor->name }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء التالية:</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.investors.update', $investor) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.sections.investors._form', ['buttonText' => 'تحديث'])
            </form>
        </div>
    </div>

</div>
@endsection
