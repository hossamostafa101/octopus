@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تقرير اليومية (ملخص حسب نوع الحركة)</h4>

        <a href="{{ route('admin.daily_entries.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع لليومية
        </a>
    </div>

    {{-- فلترة بالتاريخ --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.daily_entries.report') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label class="form-label">من تاريخ</label>
                    <input type="date"
                           name="from"
                           class="form-control"
                           value="{{ $from }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date"
                           name="to"
                           class="form-control"
                           value="{{ $to }}">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-funnel"></i> تطبيق الفلتر
                    </button>
                </div>

                @if($from || $to)
                    <div class="col-md-3">
                        <a href="{{ route('admin.daily_entries.report') }}"
                           class="btn btn-outline-secondary w-100">
                            مسح الفلتر
                        </a>
                    </div>
                @endif

            </form>
        </div>
    </div>

    {{-- ملخص حسب النوع --}}
    <div class="card mb-3">
        <div class="card-header">
            <strong>الملخص حسب نوع الحركة</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>نوع الحركة</th>
                            <th class="text-end">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($summary as $row)
                            <tr>
                                <td>
                                    @php
                                        $kindLabel = $row->kind;
                                        if ($row->kind === 'sale') $kindLabel = 'بيع';
                                        elseif ($row->kind === 'sale_return') $kindLabel = 'مرتجع بيع';
                                        elseif ($row->kind === 'purchase') $kindLabel = 'شراء';
                                        elseif ($row->kind === 'expense') $kindLabel = 'مصروف';
                                        elseif ($row->kind === 'customer_payment') $kindLabel = 'تحصيل من عميل';
                                        elseif ($row->kind === 'supplier_payment') $kindLabel = 'سداد لمورد';
                                        elseif ($row->kind === 'other') $kindLabel = 'أخرى';
                                    @endphp
                                    {{ $kindLabel }}
                                </td>
                                <td class="text-end">{{ number_format($row->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-3">
                                    لا يوجد بيانات في الفترة المحددة.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- قائمة الحركات (اختياري – تفصيلي) --}}
    <div class="card">
        <div class="card-header">
            <strong>كل الحركات في الفترة</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>الوصف</th>
                            <th class="text-end">الإجمالي</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td>{{ optional($entry->entry_date)->format('Y-m-d') }}</td>
                                <td>{{ $entry->kind }}</td>
                                <td>{{ $entry->description }}</td>
                                <td class="text-end">{{ number_format($entry->total_amount, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3">
                                    لا توجد حركات مسجلة في هذه الفترة.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
