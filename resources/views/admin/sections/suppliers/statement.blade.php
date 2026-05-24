@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">كشف حساب المورد: {{ $supplier->name }}</h4>

        <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-right"></i> رجوع لقائمة الموردين
        </a>
    </div>

    {{-- معلومات أساسية عن المورد --}}
    <div class="card mb-3">
        <div class="card-body row">
            <div class="col-md-3">
                <div class="fw-bold">الهاتف:</div>
                <div>{{ $supplier->phone ?: '-' }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-bold">الرقم الضريبي:</div>
                <div>{{ $supplier->tax_id ?: '-' }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-bold">الرصيد الافتتاحي:</div>
                <div>{{ number_format($openingBalance, 2) }}</div>
            </div>
            <div class="col-md-3">
                <div class="fw-bold">الرصيد النهائي (حسب الفترة):</div>
                <div>{{ number_format($closingBalance, 2) }}</div>
            </div>
        </div>
    </div>

    {{-- فلترة بالتاريخ --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.suppliers.statement', $supplier) }}"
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
                        <a href="{{ route('admin.suppliers.statement', $supplier) }}"
                           class="btn btn-outline-secondary w-100">
                            مسح الفلتر
                        </a>
                    </div>
                @endif

            </form>
        </div>
    </div>

    {{-- كشف الحساب --}}
    <div class="card">
        <div class="card-header">
            <strong>تفاصيل الحركة</strong>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>الوصف</th>
                            <th class="text-end">المبلغ</th>
                            <th class="text-end">إجمالي (مع الضريبة)</th>
                            <th class="text-end">الرصيد التراكمي</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- سطر الرصيد الافتتاحي --}}
                        <tr>
                            <td colspan="5" class="text-start">
                                رصيد افتتاحي
                            </td>
                            <td class="text-end">
                                {{ number_format($openingBalance, 2) }}
                            </td>
                        </tr>

                        @forelse($entries as $entry)
                            <tr>
                                <td>{{ optional($entry->entry_date)->format('Y-m-d') }}</td>
                                <td>
                                    @php
                                        $kindLabel = $entry->kind;
                                        if ($entry->kind === 'purchase') {
                                            $kindLabel = 'شراء من المورد';
                                        } elseif ($entry->kind === 'supplier_payment') {
                                            $kindLabel = 'سداد للمورد';
                                        } elseif ($entry->kind === 'expense_from_supplier') {
                                            $kindLabel = 'مصروف من المورد';
                                        }
                                    @endphp
                                    {{ $kindLabel }}
                                </td>
                                <td>{{ $entry->description }}</td>
                                <td class="text-end">{{ number_format($entry->amount, 2) }}</td>
                                <td class="text-end">{{ number_format($entry->total_amount, 2) }}</td>
                                <td class="text-end">
                                    {{ number_format($entry->running_balance ?? 0, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    لا توجد حركات في الفترة المحددة.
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
