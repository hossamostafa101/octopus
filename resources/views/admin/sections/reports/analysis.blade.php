@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-header">
            <h5>تحليل (مبيعات / تكلفة / مصاريف طلبية / صافي)</h5>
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
                    <th>تكلفة البضاعة (COGS)</th>
                    <td>{{ number_format($cogsTotal, 2) }}</td>
                </tr>
                <tr>
                    <th>مصاريف الطلبية المباشرة</th>
                    <td>{{ number_format($directExpenses, 2) }}</td>
                </tr>
                <tr>
                    <th>صافي الربح</th>
                    <td class="{{ $profit >= 0 ? 'text-success' : 'text-danger' }}">
                        {{ number_format($profit, 2) }}
                    </td>
                </tr>
            </table>

        </div>
    </div>

</div>
@endsection