@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">
    <h4>تفاصيل الدفع</h4>

    <p><strong>رقم الدفع:</strong> {{ $payment->id }}</p>
    <p><strong>رقم الطلبية:</strong> {{ $payment->order->quote_no }}</p>
    <p><strong>المبلغ:</strong> {{ number_format($payment->amount, 2) }}</p>
    <p><strong>طريقة الدفع:</strong> {{ ucfirst($payment->method) }}</p>
    <p><strong>التاريخ:</strong> {{ $payment->payment_date }}</p>
    <p><strong>الملاحظات:</strong> {{ $payment->notes }}</p>
</div>
@endsection