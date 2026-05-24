@extends('admin.layout.admin_app')

@section('title', 'تفاصيل حركة مالية')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>تفاصيل حركة رقم {{ $transaction->id }}</h4>
        <div>
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary btn-sm">
                رجوع لدفتر الحركات
            </a>
            @if($transaction->type === 'adjustment')
                <form action="{{ route('admin.transactions.destroy', $transaction) }}" method="POST"
                      class="d-inline"
                      onsubmit="return confirm('هل تريد حذف هذه التسوية؟');">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" type="submit">
                        حذف التسوية
                    </button>
                </form>
            @endif
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-header">البيانات الأساسية</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>التاريخ:</strong> {{ $transaction->trx_date }}
            </div>
            <div class="col-md-4">
                <strong>النوع:</strong> {{ $transaction->type }}
            </div>
            <div class="col-md-4">
                <strong>المبلغ:</strong> {{ number_format($transaction->amount, 2) }}
            </div>

            <div class="col-md-4">
                <strong>المستثمر:</strong>
                @if($transaction->investor)
                    <a href="{{ route('admin.investors.show', $transaction->investor) }}">
                        {{ $transaction->investor->name }}
                    </a>
                @else
                    -
                @endif
            </div>

            <div class="col-md-4">
                <strong>الاستثمار:</strong>
                @if($transaction->investment)
                    <a href="{{ route('admin.investments.show', $transaction->investment) }}">
                        #{{ $transaction->investment_id }}
                    </a>
                @else
                    {{ $transaction->investment_id ?? '-' }}
                @endif
            </div>

            <div class="col-md-4">
                <strong>الصفقة:</strong>
                @if($transaction->deal)
                    <a href="{{ route('admin.deals.show', $transaction->deal) }}">
                        #{{ $transaction->deal_id }}
                    </a>
                @else
                    {{ $transaction->deal_id ?? '-' }}
                @endif
            </div>

            <div class="col-md-4">
                <strong>مرجع الحركة:</strong> {{ $transaction->reference ?? '-' }}
            </div>

            <div class="col-md-4">
                <strong>تاريخ الإنشاء (سيستم):</strong> {{ $transaction->created_at }}
            </div>

            <div class="col-12">
                <strong>ملاحظات:</strong> {{ $transaction->notes ?? '-' }}
            </div>
        </div>
    </div>

</div>
@endsection
