@extends('admin.layout.admin_app')

@section('title', 'حركات الاستثمار')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">
        حركات الاستثمار رقم {{ $investment->id }}
        @if($investment->investor)
            (المستثمر: {{ $investment->investor->name }})
        @endif
    </h4>

    <div class="mb-2">
        <a href="{{ route('admin.investments.show', $investment) }}" class="btn btn-secondary btn-sm">
            رجوع لتفاصيل الاستثمار
        </a>
    </div>

    {{-- فلاتر --}}
    <form method="GET" class="card mb-3 p-3">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">نوع الحركة</label>
                <select name="type" class="form-select">
                    @php $t = $type ?? ''; @endphp
                    <option value="">الكل</option>
                    <option value="invest_in" {{ $t === 'invest_in' ? 'selected' : '' }}>إيداع استثمار</option>
                    <option value="deal_allocate" {{ $t === 'deal_allocate' ? 'selected' : '' }}>تخصيص لصفقة</option>
                    <option value="deal_profit" {{ $t === 'deal_profit' ? 'selected' : '' }}>ربح صفقة</option>
                    <option value="capital_return" {{ $t === 'capital_return' ? 'selected' : '' }}>استرداد رأس مال</option>
                    <option value="profit_return" {{ $t === 'profit_return' ? 'selected' : '' }}>صرف أرباح</option>
                    <option value="adjustment" {{ $t === 'adjustment' ? 'selected' : '' }}>تسوية / تعديل</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">من تاريخ</label>
                <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" name="to" class="form-control" value="{{ $to ?? '' }}">
            </div>
            <div class="col-md-3 mt-3 mt-md-0">
                <button class="btn btn-secondary w-100" type="submit">تصفية</button>
            </div>
        </div>
    </form>

    {{-- جدول الحركات --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>صفقة #</th>
                            <th>مرجع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $row)
                            <tr>
                                <td>{{ $row->id }}</td>
                                <td>{{ $row->trx_date }}</td>
                                <td>{{ $row->type }}</td>
                                <td>{{ number_format($row->amount, 2) }}</td>
                                <td>{{ $row->deal_id ?? '-' }}</td>
                                <td>{{ $row->reference ?? '-' }}</td>
                                <td>{{ $row->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد حركات لهذا الاستثمار.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
