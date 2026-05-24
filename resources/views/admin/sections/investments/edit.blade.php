@extends('admin.layout.admin_app')

@section('title', 'تعديل استثمار')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل استثمار رقم: {{ $investment->id }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.investments.update', $investment) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.sections.investments._form', [
                    'investment' => $investment,
                    'buttonText' => 'تحديث الاستثمار'
                ])
            </form>
        </div>
    </div>

</div>
@endsection
