@extends('admin.layout.admin_app')

@section('title', 'تفاصيل استثمار')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>تفاصيل الاستثمار رقم: {{ $investment->id }}</h4>
        <div>
            <a href="{{ route('admin.investments.edit', $investment) }}" class="btn btn-outline-secondary btn-sm">
                تعديل
            </a>
            <a href="{{ route('admin.investments.index') }}" class="btn btn-secondary btn-sm">
                رجوع للقائمة
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- بيانات أساسية --}}
    <div class="card mb-3">
        <div class="card-header">البيانات الأساسية</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>المستثمر:</strong>
                @if($investment->investor)
                    <a href="{{ route('admin.investors.show', $investment->investor) }}">
                        {{ $investment->investor->name }}
                    </a>
                @else
                    -
                @endif
            </div>
            <div class="col-md-4">
                <strong>مبلغ الاستثمار:</strong> {{ number_format($investment->amount_paid, 2) }}
            </div>
            <div class="col-md-4">
                <strong>طريقة الربح:</strong>
                @if($investment->profit_mode === 'percent')
                    نسبة ({{ $investment->profit_value }}%)
                @else
                    مبلغ ثابت ({{ number_format($investment->profit_value, 2) }})
                @endif
            </div>
            <div class="col-md-4">
                <strong>العائد الإجمالي المتوقع:</strong>
                {{ number_format($stats['expected_total_return'] ?? 0, 2) }}
            </div>
            <div class="col-md-4">
                <strong>تاريخ الدخول:</strong> {{ $investment->entry_date ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>الحالة:</strong> {{ $investment->status }}
            </div>
            <div class="col-12">
                <strong>ملاحظات:</strong> {{ $investment->notes ?? '-' }}
            </div>
        </div>
    </div>

    {{-- كروت الإحصائيات --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">رأس المال المدفوع</div>
                    <h5>{{ number_format($stats['capital_paid'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">رأس المال المسترد</div>
                    <h5>{{ number_format($stats['capital_returned'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">الأرباح المصروفة</div>
                    <h5>{{ number_format($stats['profit_returned'] ?? 0, 2) }}</h5>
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

    {{-- روابط سريعة --}}
    <div class="mb-3">
        <a href="{{ route('admin.investments.deals', $investment) }}" class="btn btn-outline-primary btn-sm">
            الصفقات المرتبطة
        </a>
        <a href="{{ route('admin.investments.transactions', $investment) }}" class="btn btn-outline-primary btn-sm">
            حركات الاستثمار
        </a>
        @if($investment->investor)
            <a href="{{ route('admin.investors.returns', $investment->investor) }}" class="btn btn-outline-success btn-sm">
                استردادات المستثمر
            </a>
        @endif
    </div>

    {{-- الصفقات المرتبطة (مختصر) --}}
    <div class="card mb-3">
        <div class="card-header">الصفقات / المشاريع المرتبطة بهذا الاستثمار</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الصفقة</th>
                            <th>الشركة</th>
                            <th>المبلغ المخصص</th>
                            <th>تاريخ الربط</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($investment->deals as $deal)
                            <tr>
                                <td>{{ $deal->id }}</td>
                                <td>{{ $deal->name }}</td>
                                <td>{{ $deal->company_name ?? '-' }}</td>
                                <td>{{ number_format($deal->pivot->amount_allocated ?? 0, 2) }}</td>
                                <td>{{ $deal->pivot->created_at ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد صفقات مرتبطة بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- آخر الحركات --}}
    <div class="card mb-3">
        <div class="card-header">آخر الحركات على هذا الاستثمار</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>مرجع</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $row)
                            <tr>
                                <td>{{ $row->trx_date }}</td>
                                <td>{{ $row->type }}</td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->reference ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">لا توجد حركات بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- آخر الاستردادات --}}
    <div class="card mb-3">
        <div class="card-header">آخر الاستردادات لهذا الاستثمار</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>رأس المال</th>
                            <th>الأرباح</th>
                            <th>إجمالي</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestReturns as $ret)
                            <tr>
                                <td>{{ $ret->return_date }}</td>
                                <td>{{ number_format($ret->capital_amount, 2) }}</td>
                                <td>{{ number_format($ret->profit_amount, 2) }}</td>
                                <td>{{ number_format($ret->capital_amount + $ret->profit_amount, 2) }}</td>
                                <td>{{ $ret->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد استردادات بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
