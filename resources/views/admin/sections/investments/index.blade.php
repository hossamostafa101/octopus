@extends('admin.layout.admin_app')

@section('title', 'الاستثمارات')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>إدارة الاستثمارات</h4>
        <a href="{{ route('admin.investments.create') }}" class="btn btn-primary">
            + إضافة استثمار
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- فلاتر البحث --}}
    <form method="GET" action="{{ route('admin.investments.index') }}" class="card mb-3 p-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">بحث (ID / مبلغ / اسم مستثمر)</label>
                <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="اكتب كلمة البحث...">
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

            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                @php $st = $status ?? ''; @endphp
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="active" {{ $st === 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="partially_returned" {{ $st === 'partially_returned' ? 'selected' : '' }}>مسترد جزئياً</option>
                    <option value="fully_returned" {{ $st === 'fully_returned' ? 'selected' : '' }}>مسترد بالكامل</option>
                    <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">من تاريخ</label>
                <input type="date" name="from" value="{{ $from ?? '' }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label">إلى تاريخ</label>
                <input type="date" name="to" value="{{ $to ?? '' }}" class="form-control">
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
                            <th>المستثمر</th>
                            <th>المبلغ</th>
                            <th>نظام الربح</th>
                            <th>العائد المتوقع</th>
                            <th>تاريخ الدخول</th>
                            <th>الحالة</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($investments as $investment)
                            <tr>
                                <td>{{ $investment->id }}</td>
                                <td>
                                    @if($investment->investor)
                                        <a href="{{ route('admin.investors.show', $investment->investor) }}">
                                            {{ $investment->investor->name }}
                                        </a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ number_format($investment->amount_paid, 2) }}</td>
                                <td>
                                    @if($investment->profit_mode === 'percent')
                                        نسبة ({{ $investment->profit_value }}%)
                                    @else
                                        مبلغ ثابت ({{ number_format($investment->profit_value, 2) }})
                                    @endif
                                </td>
                                <td>{{ number_format($investment->expected_total_return ?? 0, 2) }}</td>
                                <td>{{ $investment->entry_date ?? '-' }}</td>
                                <td>{{ $investment->status }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.investments.show', $investment) }}" class="btn btn-outline-primary">
                                            عرض
                                        </a>
                                        <a href="{{ route('admin.investments.edit', $investment) }}" class="btn btn-outline-secondary">
                                            تعديل
                                        </a>
                                        <form action="{{ route('admin.investments.destroy', $investment) }}" method="POST"
                                              onsubmit="return confirm('حذف هذا الاستثمار؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger" type="submit">
                                                حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3">لا توجد استثمارات</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-3">
                {{ $investments->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
