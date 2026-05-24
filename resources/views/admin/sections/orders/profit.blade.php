@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">
        <div class="card-header">
            <h5>ربح الطلبية - {{ $order->order_no }}</h5>
        </div>

        <div class="card-body">

            <p><strong>إجمالي البيع:</strong> {{ $order->sales_total }}</p>
            <p><strong>تكلفة البضاعة:</strong> {{ $order->cogs_total }}</p>
            <p><strong>مصاريف مباشرة:</strong> {{ $order->direct_expenses_total }}</p>

            <hr>

            <h4 class="text-success">
                صافي الربح: {{ $order->profit }}
            </h4>

            <hr>

<p><strong>فترة حساب المصروفات العامة:</strong> {{ $from }} إلى {{ $to }}</p>
<p><strong>إجمالي مصروفات عامة للفترة:</strong> {{ number_format($overheadTotal, 2) }}</p>
<p><strong>نسبة المصروفات العامة:</strong> {{ number_format($overheadRate * 100, 2) }}%</p>
<p><strong>نصيب الطلبية من المصروفات العامة:</strong> {{ number_format($overheadAllocated, 2) }}</p>

<h4 class="{{ $profitAfterOverhead >= 0 ? 'text-success' : 'text-danger' }}">
    الربح بعد تحميل المصروفات العامة: {{ number_format($profitAfterOverhead, 2) }}
</h4>
        </div>
    </div>

</div>

@endsection