@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">
    <h4>إضافة دفعة للطلبية</h4>

    <form method="POST" action="{{ route('admin.payments.store') }}">
        @csrf

        <div class="row mb-3">
            <div class="col-md-4">
                <label>الطلبية</label>
                <select name="order_id" class="form-control" required>
                    <option value="">-- اختر الطلبية --</option>
                    @foreach($orders as $order)
                        <option value="{{ $order->id }}" {{ old('order_id') == $order->id ? 'selected' : '' }}>
                            {{ $order->order_no }} - {{ $order->customer->name?? 'لا يوجد اسم' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label>تاريخ الدفع</label>
                <input type="date" name="payment_date" class="form-control" value="{{ old('payment_date', date('Y-m-d')) }}" required>
            </div>

            <div class="col-md-4">
                <label>طريقة الدفع</label>
                <select name="method" class="form-control" required>
                    <option value="cash" {{ old('method') == 'cash' ? 'selected' : '' }}>كاش</option>
                    <option value="credit" {{ old('method') == 'credit' ? 'selected' : '' }}>حساب</option>
                    <option value="bank" {{ old('method') == 'bank' ? 'selected' : '' }}>بنك</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>المبلغ</label>
            <input type="number" name="amount" class="form-control" step="0.01" value="{{ old('amount') }}" required>
        </div>

        <div class="mb-3">
            <label>ملاحظات</label>
            <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
        </div>

        <button class="btn btn-success">حفظ</button>
    </form>
</div>
@endsection