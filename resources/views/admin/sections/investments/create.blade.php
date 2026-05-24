@extends('admin.layout.admin_app')

@section('title', 'إضافة استثمار')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">إضافة استثمار جديد</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.investments.store') }}" method="POST">
                @csrf
                @include('admin.sections.investments._form', [
                    'investment' => null,
                    'buttonText' => 'إضافة الاستثمار'
                ])
            </form>
        </div>
    </div>

</div>
@endsection
