@extends('admin.layout.admin_app')

@section('title', 'تفاصيل استرداد')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>
            تفاصيل الاسترداد رقم: {{ $return->id }}
        </h4>

        <div class="d-flex gap-2">
            @if($return->investment)
                <a href="{{ route('admin.investments.show', $return->investment) }}" class="btn btn-outline-secondary btn-sm">
                    عرض الاستثمار
                </a>
            @endif

            <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary btn-sm">
                رجوع لقائمة الاستردادات
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    {{-- بيانات أساسية --}}
    <div class="card mb-3">
        <div class="card-header">البيانات الأساسية للاسترداد</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>المستثمر:</strong>
                @if($return->investor)
                    <a href="{{ route('admin.investors.show', $return->investor) }}">
                        {{ $return->investor->name }}
                    </a>
                @else
                    -
                @endif
            </div>

            <div class="col-md-4">
                <strong>الاستثمار رقم:</strong>
                @if($return->investment)
                    <a href="{{ route('admin.investments.show', $return->investment) }}">
                        #{{ $return->investment_id }}
                    </a>
                @else
                    -
                @endif
            </div>

            <div class="col-md-4">
                <strong>تاريخ الاسترداد:</strong>
                {{ $return->return_date ? \Carbon\Carbon::parse($return->return_date)->format('Y-m-d H:i') : '-' }}
            </div>

            <div class="col-md-4">
                <strong>رأس المال المسترد:</strong>
                {{ number_format($return->capital_amount, 2) }}
            </div>

            <div class="col-md-4">
                <strong>الأرباح المصروفة:</strong>
                {{ number_format($return->profit_amount, 2) }}
            </div>

            <div class="col-md-4">
                <strong>إجمالي الاسترداد:</strong>
                {{ number_format($return->capital_amount + $return->profit_amount, 2) }}
            </div>

            <div class="col-md-4">
                <strong>الحالة:</strong>
                @php
                    $badgeClass = match($return->status) {
                        'pending'  => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default    => 'secondary',
                    };
                @endphp
                <span class="badge bg-{{ $badgeClass }}">
                    {{ $return->status }}
                </span>
            </div>

            <div class="col-md-4">
                <strong>تم الإنشاء في:</strong>
                {{ optional($return->created_at)->format('Y-m-d H:i') ?? '-' }}
            </div>

            <div class="col-md-4">
                <strong>تم الاعتماد بواسطة:</strong>
                {{ $return->approver?->name ?? '-' }}
                @if($return->approved_at)
                    <small class="text-muted d-block">
                        في {{ \Carbon\Carbon::parse($return->approved_at)->format('Y-m-d H:i') }}
                    </small>
                @endif
            </div>

            <div class="col-12">
                <strong>ملاحظات:</strong>
                <div class="border rounded p-2 bg-light">
                    {{ $return->notes ?: 'لا توجد ملاحظات' }}
                </div>
            </div>
        </div>
    </div>

    {{-- كروت سريعة --}}
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">رأس المال</div>
                    <h5>{{ number_format($return->capital_amount, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">الأرباح</div>
                    <h5>{{ number_format($return->profit_amount, 2) }}</h5>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <div class="text-muted mb-1">الإجمالي</div>
                    <h5>{{ number_format($return->capital_amount + $return->profit_amount, 2) }}</h5>
                </div>
            </div>
        </div>
    </div>

    {{-- حركات الاستثمار المرتبطة (آخر 10 حركات) --}}
    <div class="card mb-3">
        <div class="card-header">أحدث الحركات على الاستثمار المرتبط</div>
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
                        @forelse($investmentTransactions as $trx)
                            <tr>
                                <td>{{ \Carbon\Carbon::parse($trx->trx_date)->format('Y-m-d H:i') }}</td>
                                <td>{{ $trx->type }}</td>
                                <td>{{ number_format($trx->amount, 2) }}</td>
                                <td>{{ $trx->reference ?? '-' }}</td>
                                <td>{{ $trx->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-3">
                                    لا توجد حركات حديثة على هذا الاستثمار.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- أزرار اعتماد / رفض (لو الاسترداد مازال معلق) --}}
    @if($return->status === 'pending')
        <div class="card mb-3">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    هذا الاسترداد ما زال قيد الاعتماد.
                </div>
                <div class="d-flex gap-2">
                    <form action="{{ route('admin.returns.approve', $return) }}" method="POST"
                          onsubmit="return confirm('تأكيد اعتماد هذا الاسترداد؟');">
                        @csrf
                        <button type="submit" class="btn btn-success btn-sm">
                            اعتماد الاسترداد
                        </button>
                    </form>

                    <form action="{{ route('admin.returns.reject', $return) }}" method="POST"
                          onsubmit="return confirm('رفض هذا الاسترداد؟');">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            رفض
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

</div>
@endsection
