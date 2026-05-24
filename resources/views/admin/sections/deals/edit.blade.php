@extends('admin.layout.admin_app')

@section('title', 'تعديل صفقة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تعديل الصفقة رقم {{ $deal->id }}</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.deals.update', $deal) }}" method="POST">
                @csrf
                @method('PUT')
                @include('admin.sections.deals._form', [
                    'deal' => $deal,
                    'buttonText' => 'تحديث الصفقة'
                ])
            </form>
        </div>
    </div>

</div>
@endsection
