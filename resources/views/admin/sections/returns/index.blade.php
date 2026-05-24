@extends('admin.layout.admin_app')

@section('title', 'الاستردادات')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>إدارة الاستردادات</h4>
        <a href="{{ route('admin.returns.create') }}" class="btn btn-primary">
            + تسجيل استرداد
        </a>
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

    {{-- فلاتر --}}
    <form method="GET" action="{{ route('admin.returns.index') }}" class="card mb-3 p-3">
        <div class="row g-2 align-items-end">

            <div class="col-md-3">
                <label class="form-label">الحالة</label>
                @php $st = $status ?? ''; @endphp
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="pending" {{ $st === 'pending' ? 'selected' : '' }}>قيد الاعتماد</option>
                    <option value="approved" {{ $st === 'approved' ? 'selected' : '' }}>معتمد</option>
                    <option value="rejected" {{ $st === 'rejected' ? 'selected' : '' }}>مرفوض</option>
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
                            #{{ $invst->id }} - {{ number_format($invst->amount_paid, 2) }}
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

            <div class="col-12 col-md-2 mt-3">
                <button class="btn btn-secondary w-100" type="submit">تصفية</button>
            </div>

        </div>
    </form>

    {{-- الجدول --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>تاريخ الاسترداد</th>
                            <th>المستثمر</th>
                            <th>استثمار #</th>
                            <th>رأس المال</th>
                            <th>الأرباح</th>
                            <th>الإجمالي</th>
                            <th>الحالة</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $ret)
                            <tr>
                                <td>{{ $ret->id }}</td>
                                <td>{{ $ret->return_date }}</td>
                                <td>
                                    @if($ret->investor)
                                        <a href="{{ route('admin.investors.show', $ret->investor) }}">
                                            {{ $ret->investor->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($ret->investment)
                                        <a href="{{ route('admin.investments.show', $ret->investment) }}">
                                            #{{ $ret->investment_id }}
                                        </a>
                                    @else
                                        #{{ $ret->investment_id }}
                                    @endif
                                </td>
                                <td>{{ number_format($ret->capital_amount, 2) }}</td>
                                <td>{{ number_format($ret->profit_amount, 2) }}</td>
                                <td>{{ number_format($ret->capital_amount + $ret->profit_amount, 2) }}</td>
                                <td>
                                    @if($ret->status === 'pending')
                                        <span class="badge bg-warning text-dark">قيد الاعتماد</span>
                                    @elseif($ret->status === 'approved')
                                        <span class="badge bg-success">معتمد</span>
                                    @else
                                        <span class="badge bg-danger">مرفوض</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.returns.show', $ret) }}" class="btn btn-outline-primary">
                                            عرض
                                        </a>
                                        @if($ret->status === 'pending')
                                            <form action="{{ route('admin.returns.approve', $ret) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('اعتماد هذا الاسترداد؟');">
                                                @csrf
                                                <button class="btn btn-outline-success" type="submit">
                                                    اعتماد
                                                </button>
                                            </form>
                                            <form action="{{ route('admin.returns.reject', $ret) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('رفض هذا الاسترداد؟');">
                                                @csrf
                                                <button class="btn btn-outline-danger" type="submit">
                                                    رفض
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-3">لا توجد استردادات مسجلة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $returns->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
