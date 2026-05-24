@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">إنشاء طلبية جديدة</h5>
        </div>

        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <strong>تنبيه!</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('admin.orders.store') }}" method="POST" id="order-form">
                @csrf

                @include('admin.sections.orders._form', [
                    'order' => null,
                    'customers' => $customers,
                    'items' => $items,
                ])

                <div class="mt-4">
                    <button class="btn btn-primary">
                        <i class="bi bi-check2-circle"></i> حفظ الطلبية
                    </button>

                    <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
                        رجوع
                    </a>
                </div>
            </form>

        </div>
    </div>

</div>
@endsection