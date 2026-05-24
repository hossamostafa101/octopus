@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل الحركة رقم #{{ $dailyEntry->id }}</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.daily_entries.edit', $dailyEntry) }}" class="btn btn-primary">
                <i class="bi bi-pencil-square"></i> تعديل
            </a>

            <a href="{{ route('admin.daily_entries.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع لليومية
            </a>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body row">
            <div class="col-md-3">
                <div class="fw-bold">التاريخ:</div>
                <div>{{ optional($dailyEntry->entry_date)->format('Y-m-d') }}</div>
            </div>

            <div class="col-md-3">
                <div class="fw-bold">النوع:</div>
                <div>
                    @php
                        $kindLabel = $dailyEntry->kind;
                        if ($dailyEntry->kind === 'sale') $kindLabel = 'بيع';
                        elseif ($dailyEntry->kind === 'sale_return') $kindLabel = 'مرتجع بيع';
                        elseif ($dailyEntry->kind === 'purchase') $kindLabel = 'شراء';
                        elseif ($dailyEntry->kind === 'expense') $kindLabel = 'مصروف';
                        elseif ($dailyEntry->kind === 'customer_payment') $kindLabel = 'تحصيل من عميل';
                        elseif ($dailyEntry->kind === 'supplier_payment') $kindLabel = 'سداد لمورد';
                        elseif ($dailyEntry->kind === 'other') $kindLabel = 'أخرى';
                    @endphp
                    {{ $kindLabel }}
                </div>
            </div>

            <div class="col-md-3">
                <div class="fw-bold">المورد:</div>
                <div>{{ optional($dailyEntry->supplier)->name ?: '-' }}</div>
            </div>

            <div class="col-md-3">
                <div class="fw-bold">العميل:</div>
                <div>{{ optional($dailyEntry->customer)->name ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">الحساب:</div>
                <div>{{ optional($dailyEntry->account)->name ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">المرجع:</div>
                <div>{{ $dailyEntry->reference ?: '-' }}</div>
            </div>

            <div class="col-md-4 mt-3">
                <div class="fw-bold">المستخدم الذي أنشأ الحركة:</div>
                <div>{{ optional($dailyEntry->creator)->name ?? '-' }}</div>
            </div>

            <div class="col-md-12 mt-3">
                <div class="fw-bold">الوصف:</div>
                <div>{{ $dailyEntry->description ?: '-' }}</div>
            </div>

        </div>
    </div>

    <div class="card mb-3">
        <div class="card-header">
            <strong>إجمالي المبالغ</strong>
        </div>
        <div class="card-body row">
            <div class="col-md-4">
                <div class="fw-bold">صافي المبلغ:</div>
                <div>{{ number_format($dailyEntry->amount, 2) }}</div>
            </div>
            <div class="col-md-4">
                <div class="fw-bold">الضريبة:</div>
                <div>{{ number_format($dailyEntry->tax_amount, 2) }}</div>
            </div>
            <div class="col-md-4">
                <div class="fw-bold">الإجمالي:</div>
                <div>{{ number_format($dailyEntry->total_amount, 2) }}</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>تفاصيل الأصناف</strong>
        </div>
        <div class="card-body">
            @if($dailyEntry->items->count())
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>الصنف</th>
                                <th>الوصف</th>
                                <th class="text-end">الكمية</th>
                                <th class="text-end">سعر الوحدة</th>
                                <th class="text-end">% الضريبة</th>
                                <th class="text-end">إجمالي السطر</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($dailyEntry->items as $line)
                                <tr>
                                    <td>{{ optional($line->item)->name }}</td>
                                    <td>{{ $line->description }}</td>
                                    <td class="text-end">{{ $line->qty }}</td>
                                    <td class="text-end">{{ number_format($line->unit_price, 2) }}</td>
                                    <td class="text-end">{{ $line->tax_percent }}</td>
                                    <td class="text-end">{{ number_format($line->line_total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">لا توجد تفاصيل أصناف لهذه الحركة.</p>
            @endif
        </div>
    </div>

</div>
@endsection
