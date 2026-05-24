@extends('admin.layout.admin_app')

@section('title', 'استردادات المستثمر')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">استردادات المستثمر: {{ $investor->name }}</h4>

    <div class="mb-2">
        <a href="{{ route('admin.investors.show', $investor) }}" class="btn btn-secondary btn-sm">
            رجوع للتفاصيل
        </a>
    </div>

    {{-- فلاتر --}}
    <form method="GET" class="card mb-3 p-3">
        <div class="row g-2">
            <div class="col-md-4">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>قيد الاعتماد</option>
                    <option value="approved" {{ ($status ?? '') === 'approved' ? 'selected' : '' }}>معتمد</option>
                    <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>
            <div class="col-md-2 mt-3 mt-md-0">
                <button class="btn btn-secondary w-100" type="submit">تصفية</button>
            </div>
        </div>
    </form>

    {{-- جدول الاستردادات --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>استثمار #</th>
                            <th>رأس المال</th>
                            <th>الأرباح</th>
                            <th>إجمالي</th>
                            <th>التاريخ</th>
                            <th>الحالة</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($returns as $ret)
                            <tr>
                                <td>{{ $ret->id }}</td>
                                <td>{{ $ret->investment_id }}</td>
                                <td>{{ number_format($ret->capital_amount, 2) }}</td>
                                <td>{{ number_format($ret->profit_amount, 2) }}</td>
                                <td>{{ number_format($ret->capital_amount + $ret->profit_amount, 2) }}</td>
                                <td>{{ $ret->return_date }}</td>
                                <td>{{ $ret->status }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">لا توجد استردادات</td>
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
