@extends('admin.layout.admin_app')

@section('title', 'كشف حساب مستثمر')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">كشف حساب المستثمر: {{ $investor->name }}</h4>

    <div class="mb-2">
        <a href="{{ route('admin.investors.show', $investor) }}" class="btn btn-secondary btn-sm">
            رجوع للتفاصيل
        </a>
    </div>

    {{-- فلاتر التاريخ --}}
    <form method="GET" class="card mb-3 p-3">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">من تاريخ</label>
                <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}">
            </div>
            <div class="col-md-3 mt-3 mt-md-0">
                <button class="btn btn-secondary w-100" type="submit">تحديث</button>
            </div>
        </div>
    </form>

    {{-- إحصائيات --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">إجمالي رأس المال المدفوع</div>
                    <h5>{{ number_format($stats['total_paid'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">رأس المال المسترد</div>
                    <h5>{{ number_format($stats['total_capital_returned'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">الأرباح المصروفة</div>
                    <h5>{{ number_format($stats['total_profit_returned'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">رأس المال المتبقي</div>
                    <h5>{{ number_format($stats['capital_remaining'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- جدول الحركات (transactions) --}}
    <div class="card mb-3">
        <div class="card-header">الحركات (Transactions)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>استثمار #</th>
                            <th>صفقة #</th>
                            <th>مرجع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trx as $row)
                            <tr>
                                <td>{{ $row->trx_date }}</td>
                                <td>{{ $row->type }}</td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->investment_id ?? '-' }}</td>
                                <td>{{ $row->deal_id ?? '-' }}</td>
                                <td>{{ $row->reference ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد حركات في الفترة المختارة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- جدول الاستردادات --}}
    <div class="card mb-3">
        <div class="card-header">الاستردادات</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>استثمار #</th>
                            <th>رأس المال</th>
                            <th>الأرباح</th>
                            <th>إجمالي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $ret)
                            <tr>
                                <td>{{ $ret->return_date }}</td>
                                <td>{{ $ret->investment_id }}</td>
                                <td>{{ number_format($ret->capital_amount, 2) }}</td>
                                <td>{{ number_format($ret->profit_amount, 2) }}</td>
                                <td>{{ number_format($ret->capital_amount + $ret->profit_amount, 2) }}</td>
                                <td>{{ $ret->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد استردادات في الفترة المختارة</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
