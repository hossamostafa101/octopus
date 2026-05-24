@extends('admin.layout.admin_app')

@section('title', 'دفتر الحركات المالية')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>دفتر الحركات المالية</h4>
        <a href="{{ route('admin.transactions.adjustments.create') }}" class="btn btn-primary">
            + تسجيل تسوية يدوية
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- فلاتر البحث --}}
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="card mb-3 p-3">
        <div class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label">نوع الحركة</label>
                @php $t = $type ?? ''; @endphp
                <select name="type" class="form-select">
                    <option value="">الكل</option>
                    <option value="invest_in" {{ $t === 'invest_in' ? 'selected' : '' }}>إيداع استثمار</option>
                    <option value="deal_allocate" {{ $t === 'deal_allocate' ? 'selected' : '' }}>تخصيص استثمار لصفقة</option>
                    <option value="deal_profit" {{ $t === 'deal_profit' ? 'selected' : '' }}>ربح صفقة</option>
                    <option value="capital_return" {{ $t === 'capital_return' ? 'selected' : '' }}>استرداد رأس مال</option>
                    <option value="profit_return" {{ $t === 'profit_return' ? 'selected' : '' }}>صرف أرباح</option>
                    <option value="adjustment" {{ $t === 'adjustment' ? 'selected' : '' }}>تسوية يدوية</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">المستثمر</label>
                <select name="investor_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($investors as $inv)
                        <option value="{{ $inv->id }}" {{ (int)($investorId ?? 0) === $inv->id ? 'selected' : '' }}>
                            {{ $inv->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">الاستثمار</label>
                <select name="investment_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($investments as $invst)
                        <option value="{{ $invst->id }}" {{ (int)($investmentId ?? 0) === $invst->id ? 'selected' : '' }}>
                            #{{ $invst->id }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">الصفقة</label>
                <select name="deal_id" class="form-select">
                    <option value="">الكل</option>
                    @foreach($deals as $dl)
                        <option value="{{ $dl->id }}" {{ (int)($dealId ?? 0) === $dl->id ? 'selected' : '' }}>
                            #{{ $dl->id }} - {{ $dl->name }}
                        </option>
                    @endforeach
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

            <div class="col-md-3">
                <label class="form-label">بحث في المرجع / الملاحظات</label>
                <input type="text" name="q" class="form-control" value="{{ $q ?? '' }}" placeholder="اكتب جزء من المرجع أو الملاحظات">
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
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>المستثمر</th>
                            <th>استثمار #</th>
                            <th>صفقة #</th>
                            <th>مرجع</th>
                            <th>ملاحظات</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $trx->id }}</td>
                                <td>{{ $trx->trx_date }}</td>
                                <td>{{ $trx->type }}</td>
                                <td>{{ number_format($trx->amount, 2) }}</td>
                                <td>
                                    @if($trx->investor)
                                        <a href="{{ route('admin.investors.show', $trx->investor) }}">
                                            {{ $trx->investor->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($trx->investment)
                                        <a href="{{ route('admin.investments.show', $trx->investment) }}">
                                            #{{ $trx->investment_id }}
                                        </a>
                                    @else
                                        {{ $trx->investment_id ?? '-' }}
                                    @endif
                                </td>
                                <td>
                                    @if($trx->deal)
                                        <a href="{{ route('admin.deals.show', $trx->deal) }}">
                                            #{{ $trx->deal_id }}
                                        </a>
                                    @else
                                        {{ $trx->deal_id ?? '-' }}
                                    @endif
                                </td>
                                <td>{{ $trx->reference ?? '-' }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($trx->notes ?? '-', 40) }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.transactions.show', $trx) }}" class="btn btn-outline-primary">
                                            عرض
                                        </a>
                                        @if($trx->type === 'adjustment')
                                            <form action="{{ route('admin.transactions.destroy', $trx) }}" method="POST"
                                                  onsubmit="return confirm('هل تريد حذف هذه التسوية؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-outline-danger" type="submit">
                                                    حذف
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-3">لا توجد حركات مسجلة.</td>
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
