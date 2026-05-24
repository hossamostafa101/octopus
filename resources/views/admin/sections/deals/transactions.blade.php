@extends('admin.layout.admin_app')

@section('title', 'حركات الصفقة')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">
        الحركات المالية للصفقة: {{ $deal->name }} (#{{ $deal->id }})
    </h4>

    <div class="mb-2">
        <a href="{{ route('admin.deals.show', $deal) }}" class="btn btn-secondary btn-sm">
            رجوع لتفاصيل الصفقة
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء.</strong>
        </div>
    @endif

    {{-- فورم تسجيل ربح للصفقة --}}
    <div class="card mb-3">
        <div class="card-header">تسجيل ربح على مستوى الصفقة</div>
        <div class="card-body">
            <form action="{{ route('admin.deals.profit', $deal) }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">مبلغ الربح</label>
                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control"
                               value="{{ old('amount') }}">
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">تاريخ الحركة</label>
                        <input type="date" name="trx_date" class="form-control" value="{{ old('trx_date') }}">
                        @error('trx_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">
                            تسجيل الربح
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- فورم توزيع أرباح على الاستثمارات --}}
    <div class="card mb-3">
        <div class="card-header">توزيع أرباح الصفقة على الاستثمارات المشاركة</div>
        <div class="card-body">
            <p class="text-muted">
                الأرباح المتبقية للتوزيع:
                <strong>{{ number_format($deal->profit_total - \App\Models\Transaction::where('deal_id', $deal->id)->where('type','profit_return')->sum('amount'), 2) }}</strong>
            </p>
            <form action="{{ route('admin.deals.distribute_profit', $deal) }}" method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label">مبلغ سيتم توزيعه</label>
                        <input type="number" step="0.01" min="0.01" name="amount" class="form-control"
                               value="{{ old('amount') }}">
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">تاريخ التوزيع</label>
                        <input type="date" name="distribution_date" class="form-control"
                               value="{{ old('distribution_date') }}">
                        @error('distribution_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">ملاحظات</label>
                        <input type="text" name="notes" class="form-control" value="{{ old('notes') }}">
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-success w-100" type="submit">
                            توزيع الأرباح
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- فلاتر الحركات --}}
    <form method="GET" class="card mb-3 p-3">
        <div class="row g-2">
            <div class="col-md-3">
                <label class="form-label">نوع الحركة</label>
                @php $t = $type ?? ''; @endphp
                <select name="type" class="form-select">
                    <option value="">الكل</option>
                    <option value="deal_allocate" {{ $t === 'deal_allocate' ? 'selected' : '' }}>تخصيص استثمار</option>
                    <option value="deal_profit" {{ $t === 'deal_profit' ? 'selected' : '' }}>ربح صفقة</option>
                    <option value="profit_return" {{ $t === 'profit_return' ? 'selected' : '' }}>توزيع أرباح للمستثمرين</option>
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
        <div class="card-header">الحركات المالية للصفقة</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المبلغ</th>
                            <th>استثمار #</th>
                            <th>مرجع</th>
                            <th>ملاحظات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $trx)
                            <tr>
                                <td>{{ $trx->id }}</td>
                                <td>{{ $trx->trx_date }}</td>
                                <td>{{ $trx->type }}</td>
                                <td>{{ number_format($trx->amount, 2) }}</td>
                                <td>{{ $trx->investment_id ?? '-' }}</td>
                                <td>{{ $trx->reference ?? '-' }}</td>
                                <td>{{ $trx->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">لا توجد حركات مسجلة.</td>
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
