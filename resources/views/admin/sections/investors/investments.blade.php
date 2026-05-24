@extends('admin.layout.admin_app')

@section('title', 'استثمارات المستثمر')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">استثمارات المستثمر: {{ $investor->name }}</h4>

    <div class="mb-2">
        <a href="{{ route('admin.investors.show', $investor) }}" class="btn btn-secondary btn-sm">رجوع للتفاصيل</a>
    </div>

    {{-- فلاتر بسيطة --}}
    <form method="GET" class="card mb-3 p-3">
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="active" {{ ($status ?? '') === 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="partially_returned" {{ ($status ?? '') === 'partially_returned' ? 'selected' : '' }}>مسترد جزئياً</option>
                    <option value="fully_returned" {{ ($status ?? '') === 'fully_returned' ? 'selected' : '' }}>مسترد بالكامل</option>
                    <option value="cancelled" {{ ($status ?? '') === 'cancelled' ? 'selected' : '' }}>ملغي</option>
                </select>
            </div>
            <div class="col-md-2 mt-3 mt-md-0">
                <button class="btn btn-secondary w-100" type="submit">تصفية</button>
            </div>
        </div>
    </form>

    {{-- الجدول --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>المبلغ</th>
                            <th>نظام الربح</th>
                            <th>المتوقع</th>
                            <th>تاريخ الدخول</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($investments as $inv)
                            <tr>
                                <td>{{ $inv->id }}</td>
                                <td>{{ number_format($inv->amount_paid, 2) }}</td>
                                <td>{{ $inv->profit_mode }} ({{ $inv->profit_value }})</td>
                                <td>{{ number_format($inv->expected_total_return ?? 0, 2) }}</td>
                                <td>{{ $inv->entry_date }}</td>
                                <td>{{ $inv->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد استثمارات</td>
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
