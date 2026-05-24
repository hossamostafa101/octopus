@extends('admin.layout.admin_app')

@section('title', 'تفاصيل مستثمر')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>تفاصيل المستثمر: {{ $investor->name }}</h4>
        <div>
            <a href="{{ route('admin.investors.edit', $investor) }}" class="btn btn-outline-secondary btn-sm">
                تعديل
            </a>
            <a href="{{ route('admin.investors.index') }}" class="btn btn-secondary btn-sm">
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
                <strong>الاسم:</strong> {{ $investor->name }}
            </div>
            <div class="col-md-4">
                <strong>الهاتف:</strong> {{ $investor->phone ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>البريد:</strong> {{ $investor->email ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>الرقم القومي / جواز:</strong> {{ $investor->national_id ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>العنوان:</strong> {{ $investor->address ?? '-' }}
            </div>
            <div class="col-md-4">
                <strong>الحالة:</strong>
                @if($investor->status === 'active')
                    <span class="badge bg-success">نشط</span>
                @elseif($investor->status === 'inactive')
                    <span class="badge bg-warning text-dark">متوقف</span>
                @else
                    <span class="badge bg-secondary">مغلق</span>
                @endif
            </div>
            <div class="col-md-4">
                <strong>تاريخ الإنشاء:</strong> {{ optional($investor->created_at)->format('Y-m-d H:i') }}
            </div>
            <div class="col-12">
                <strong>ملاحظات:</strong> {{ $investor->notes ?? '-' }}
            </div>
        </div>
    </div>

    {{-- كروت إحصائيات --}}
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

    {{-- روابط سريعة لباقي الصفحات --}}
    <div class="mb-3">
        <a href="{{ route('admin.investors.investments', $investor) }}" class="btn btn-outline-primary btn-sm">
            استثمارات المستثمر
        </a>
        <a href="{{ route('admin.investors.transactions', $investor) }}" class="btn btn-outline-primary btn-sm">
            حركات المستثمر
        </a>
        <a href="{{ route('admin.investors.returns', $investor) }}" class="btn btn-outline-primary btn-sm">
            الاستردادات
        </a>
        <a href="{{ route('admin.investors.statement', $investor) }}" class="btn btn-outline-success btn-sm">
            كشف حساب
        </a>
    </div>

    {{-- آخر 10 استثمارات --}}
    <div class="card mb-3">
        <div class="card-header">آخر الاستثمارات</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المبلغ</th>
                            <th>وضع الربح</th>
                            <th>تاريخ الدخول</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestInvestments as $inv)
                            <tr>
                                <td>{{ $inv->id }}</td>
                                <td>{{ number_format($inv->amount_paid, 2) }}</td>
                                <td>{{ $inv->profit_mode }} ({{ $inv->profit_value }})</td>
                                <td>{{ $inv->entry_date }}</td>
                                <td>{{ $inv->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">لا توجد استثمارات بعد</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- آخر 10 استردادات --}}
    <div class="card mb-3">
        <div class="card-header">آخر الاستردادات</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>رأس المال</th>
                            <th>الأرباح</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestReturns as $ret)
                            <tr>
                                <td>{{ $ret->id }}</td>
                                <td>{{ number_format($ret->capital_amount, 2) }}</td>
                                <td>{{ number_format($ret->profit_amount, 2) }}</td>
                                <td>{{ $ret->return_date }}</td>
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
