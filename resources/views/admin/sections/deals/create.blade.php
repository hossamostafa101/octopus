@extends('admin.layout.admin_app')

@section('title', 'إضافة صفقة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة صفقة / مشروع جديد</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.deals.store') }}" method="POST">
                @csrf
                @include('admin.sections.deals._form', [
                    'deal' => null,
                    'buttonText' => 'إضافة الصفقة'
                ])
            </form>
        </div>
    </div>

</div>
@endsection
