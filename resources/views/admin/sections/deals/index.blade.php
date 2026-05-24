@extends('admin.layout.admin_app')

@section('title', 'الصفقات / المشاريع')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>إدارة الصفقات / المشاريع</h4>
        <a href="{{ route('admin.deals.create') }}" class="btn btn-primary">
            + إضافة صفقة جديدة
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- فلاتر البحث --}}
    <form method="GET" action="{{ route('admin.deals.index') }}" class="card mb-3 p-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-3">
                <label class="form-label">بحث (اسم الصفقة / رقمها)</label>
                <input type="text" name="q" class="form-control" value="{{ $q ?? '' }}" placeholder="اكتب رقم أو جزء من الاسم">
            </div>

            <div class="col-md-3">
                <label class="form-label">اسم الشركة</label>
                <input type="text" name="company" class="form-control" value="{{ $company ?? '' }}" placeholder="اسم الشركة...">
            </div>

            <div class="col-md-2">
                <label class="form-label">الحالة</label>
                @php $st = $status ?? ''; @endphp
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="open" {{ $st === 'open' ? 'selected' : '' }}>مفتوحة</option>
                    <option value="active" {{ $st === 'active' ? 'selected' : '' }}>نشطة</option>
                    <option value="closed" {{ $st === 'closed' ? 'selected' : '' }}>منتهية</option>
                    <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>ملغاة</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">من تاريخ</label>
                <input type="date" name="from" class="form-control" value="{{ $from ?? '' }}">
            </div>

            <div class="col-md-2">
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
                            <th>اسم الصفقة</th>
                            <th>الشركة</th>
                            <th>تاريخ البدء</th>
                            <th>الحالة</th>
                            <th>إجمالي التمويل</th>
                            <th>إجمالي الأرباح</th>
                            <th class="text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($deals as $deal)
                            <tr>
                                <td>{{ $deal->id }}</td>
                                <td>
                                    <a href="{{ route('admin.deals.show', $deal) }}">
                                        {{ $deal->name }}
                                    </a>
                                </td>
                                <td>{{ $deal->company_name ?? '-' }}</td>
                                <td>{{ $deal->start_date ?? '-' }}</td>
                                <td>{{ $deal->status }}</td>
                                <td>{{ number_format($deal->capital_used ?? 0, 2) }}</td>
                                <td>{{ number_format($deal->profit_total ?? 0, 2) }}</td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.deals.show', $deal) }}" class="btn btn-outline-primary">
                                            عرض
                                        </a>
                                        <a href="{{ route('admin.deals.edit', $deal) }}" class="btn btn-outline-secondary">
                                            تعديل
                                        </a>
                                        <form action="{{ route('admin.deals.destroy', $deal) }}" method="POST"
                                              onsubmit="return confirm('حذف هذه الصفقة؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger" type="submit">حذف</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-3">لا توجد صفقات مسجلة.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3">
                {{ $deals->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
