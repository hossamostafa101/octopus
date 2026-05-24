@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-header">
            <h5>تحميل المصروفات على المبيعات (لكل 1000)</h5>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row g-2">
                    <div class="col-md-3">
                        <label>من</label>
                        <input type="date" name="from" value="{{ $from }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>إلى</label>
                        <input type="date" name="to" value="{{ $to }}" class="form-control">
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">عرض</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered">
                <tr>
                    <th>إجمالي المبيعات</th>
                    <td>{{ number_format($salesTotal, 2) }}</td>
                </tr>
                <tr>
    <th>إجمالي المصروفات العامة</th>
    <td>{{ number_format($overheadTotal, 2) }}</td>
</tr>
                <tr>
                    <th>نسبة المصروفات من المبيعات</th>
                    <td>{{ number_format($rate * 100, 2) }}%</td>
                </tr>
                <tr>
                    <th>مصاريف لكل 1000 مبيعات</th>
                    <td class="text-primary">{{ number_format($per1000, 2) }}</td>
                </tr>
            </table>

            <div class="alert alert-warning mt-3">
                ملاحظة: هذا التقرير حاليًا يعتمد على <strong>مصاريف الطلبيات المباشرة</strong>.
                لو عندك مصروفات عامة (إيجار/مرتبات) في <strong>daily_entries</strong> نربطه بها ليكون مطابقًا لطريقة العميل.
            </div>

        </div>
    </div>

</div>
@endsection