@extends('admin.layout.admin_app')

@section('title', 'تفاصيل صفقة')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>تفاصيل الصفقة: {{ $deal->name }} (#{{ $deal->id }})</h4>
        <div>
            <a href="{{ route('admin.deals.edit', $deal) }}" class="btn btn-outline-secondary btn-sm">
                تعديل
            </a>
            <a href="{{ route('admin.deals.index') }}" class="btn btn-secondary btn-sm">
                رجوع للقائمة
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- بيانات أساسية --}}
    <div class="card mb-3">
        <div class="card-header">البيانات الأساسية</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>اسم الصفقة:</strong> {{ $deal->name }}
            </div>
            <div class="col-md-4">
                <strong>الشركة:</strong> {{ $deal->company_name ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>الحالة:</strong> {{ $deal->status }}
            </div>
            <div class="col-md-4">
                <strong>تاريخ البدء:</strong> {{ $deal->start_date ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>تاريخ الانتهاء:</strong> {{ $deal->end_date ?? '-' }}
            </div>
            <div class="col-12">
                <strong>ملاحظات:</strong> {{ $deal->notes ?? '-' }}
            </div>
        </div>
    </div>

    {{-- كروت الإحصائيات --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">إجمالي التمويل</div>
                    <h5>{{ number_format($stats['total_funding'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">عدد الاستثمارات المشاركة</div>
                    <h5>{{ $stats['investments_count'] ?? 0 }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">إجمالي الربح المسجل</div>
                    <h5>{{ number_format($stats['profit_recorded'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">الأرباح المتبقية للتوزيع</div>
                    <h5>{{ number_format($stats['profit_remaining'] ?? 0, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- روابط فرعية --}}
    <div class="mb-3">
        <a href="{{ route('admin.deals.fundings', $deal) }}" class="btn btn-outline-primary btn-sm">
            التمويلات (الاستثمارات المشاركة)
        </a>
        <a href="{{ route('admin.deals.transactions', $deal) }}" class="btn btn-outline-primary btn-sm">
            الحركات المالية للصفقة
        </a>
    </div>

    {{-- قائمة مختصرة بالتمويلات --}}
    <div class="card mb-3">
        <div class="card-header">ملخص التمويلات (Top 10)</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>استثمار #</th>
                            <th>المستثمر</th>
                            <th>المبلغ الممول</th>
                            <th>تاريخ الربط</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deal->fundings->take(10) as $funding)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.investments.show', $funding->investment) }}">
                                        #{{ $funding->investment_id }}
                                    </a>
                                </td>
                                <td>{{ $funding->investment->investor->name ?? '-' }}</td>
                                <td>{{ number_format($funding->amount_allocated, 2) }}</td>
                                <td>{{ optional($funding->created_at)->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">لا توجد تمويلات بعد.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- آخر الحركات المالية على الصفقة --}}
    <div class="card mb-3">
        <div class="card-header">آخر الحركات المالية على هذه الصفقة</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>مرجع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $trx->trx_date }}</td>
                                <td>{{ $trx->type }}</td>
                                <td>{{ number_format($trx->amount, 2) }}</td>
                                <td>{{ $trx->reference ?? '-' }}</td>
                                <td>{{ $trx->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد حركات حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
