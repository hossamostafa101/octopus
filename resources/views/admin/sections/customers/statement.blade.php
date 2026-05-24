@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    {{-- الهيدر --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">كشف حساب وتحليل عميل</h4>
            <h5 class="mb-0 text-muted">{{ $customer->name }}</h5>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.customers.edit', $customer) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil-square"></i> تعديل بيانات العميل
            </a>

            <a href="{{ route('admin.customers.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-right"></i> رجوع لقائمة العملاء
            </a>
        </div>
    </div>

    {{-- فلترة بالتاريخ --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.customers.statement', $customer) }}"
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
                        <a href="{{ route('admin.customers.statement', $customer) }}"
                           class="btn btn-outline-secondary w-100">
                            مسح الفلتر
                        </a>
                    </div>
                @endif

            </form>
        </div>
    </div>

    {{-- كروت التحليل السريع --}}
    <div class="row g-3 mb-3">
        <div class="col-md-3">
            <div class="card border-success h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">إجمالي المبيعات</div>
                    <div class="h5 mb-0">{{ number_format($salesTotal, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">إجمالي المرتجعات</div>
                    <div class="h5 mb-0">{{ number_format($salesReturns, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-info h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">صافي المبيعات</div>
                    <div class="h5 mb-0">{{ number_format($netSales, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">إجمالي التحصيلات من العميل</div>
                    <div class="h5 mb-0">{{ number_format($customerPayments, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">إجمالي ضريبة المبيعات على هذا العميل</div>
                    <div class="h5 mb-0">{{ number_format($salesTax, 2) }}</div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">رصيد العميل الحالي</div>
                    <div class="h5 mb-0">
                        {{ number_format($balance, 2) }}
                    </div>
                    <div class="small text-muted mt-1">
                        (صافي المبيعات - إجمالي التحصيلات)
                    </div>
                </div>
            </div>
        </div>

        {{-- كارد تقدر تستغله بعدين لعرض مصطلحات زي "عمولة" لو كانت مرتبطة بالعميل --}}
        <div class="col-md-4">
            {{-- <div class="card border-dark h-100">
                <div class="card-body">
                    <div class="text-muted small mb-1">ملاحظات تحليلية</div>
                    <div class="small">
                        يمكن استخدام هذه الخانة لاحقاً لعرض مؤشرات إضافية
                        مثل متوسط أجل السداد، عدد الفواتير، إلخ.
                    </div>
                </div>
            </div> --}}
        </div>
        @if($customer->assignedEmployee)
    <div class="small text-muted mt-1">
        الموظف المسؤول: {{ $customer->assignedEmployee->full_name }}
    </div>
@endif
    </div>

    {{-- Tabs: اليومية / التحليل التفصيلي --}}
    <div class="card">
        <div class="card-header border-bottom-0 pb-0">
            <ul class="nav nav-tabs card-header-tabs" id="customerStatementTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active"
                            id="tab-journal-tab"
                            data-coreui-toggle="tab"
                            data-bs-toggle="tab"
                            data-coreui-target="#tab-journal"
                            data-bs-target="#tab-journal"
                            type="button"
                            role="tab"
                            aria-controls="tab-journal"
                            aria-selected="true">
                        اليومية (كشف الحساب)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link"
                            id="tab-analysis-tab"
                            data-coreui-toggle="tab"
                            data-bs-toggle="tab"
                            data-coreui-target="#tab-analysis"
                            data-bs-target="#tab-analysis"
                            type="button"
                            role="tab"
                            aria-controls="tab-analysis"
                            aria-selected="false">
                        التحليل التفصيلي
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content" id="customerStatementTabsContent">

                {{-- تبويب اليومية --}}
                <div class="tab-pane fade show active"
                     id="tab-journal"
                     role="tabpanel"
                     aria-labelledby="tab-journal-tab">

                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>التاريخ</th>
                                    <th>النوع</th>
                                    <th>الحساب (بنك/خزنة)</th>
                                    <th>المورد (إن وجد)</th>
                                    <th>المرجع</th>
                                    <th>الوصف</th>
                                    <th class="text-end">الإجمالي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($entries as $entry)
                                    <tr>
                                        <td>{{ optional($entry->entry_date)->format('Y-m-d') }}</td>
                                        <td>
                                            @php
                                                $kindLabel = $entry->kind;
                                                if ($entry->kind === 'sale') $kindLabel = 'بيع';
                                                elseif ($entry->kind === 'sale_return') $kindLabel = 'مرتجع بيع';
                                                elseif ($entry->kind === 'purchase') $kindLabel = 'شراء';
                                                elseif ($entry->kind === 'expense') $kindLabel = 'مصروف';
                                                elseif ($entry->kind === 'customer_payment') $kindLabel = 'تحصيل من عميل';
                                                elseif ($entry->kind === 'supplier_payment') $kindLabel = 'سداد لمورد';
                                                elseif ($entry->kind === 'other') $kindLabel = 'أخرى';
                                            @endphp
                                            {{ $kindLabel }}
                                        </td>
                                        <td>{{ optional($entry->account)->name }}</td>
                                        <td>{{ optional($entry->supplier)->name ?: '-' }}</td>
                                        <td>{{ $entry->reference }}</td>
                                        <td>{{ $entry->description }}</td>
                                        <td class="text-end">{{ number_format($entry->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-3">
                                            لا توجد حركات مسجلة لهذا العميل في الفترة المحددة.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

                {{-- تبويب التحليل --}}
                <div class="tab-pane fade"
                     id="tab-analysis"
                     role="tabpanel"
                     aria-labelledby="tab-analysis-tab">

                    <h5 class="mb-3">تحليل مبيعات العميل حسب الأصناف</h5>

                    @if($itemsSummary->count())
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>الصنف</th>
                                        <th class="text-end">إجمالي الكمية</th>
                                        <th class="text-end">إجمالي القيمة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($itemsSummary as $row)
                                        <tr>
                                            <td>{{ $row->item_name }}</td>
                                            <td class="text-end">{{ $row->total_qty }}</td>
                                            <td class="text-end">{{ number_format($row->total_value, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted mb-0">
                            لا يوجد مبيعات مرتبطة بأصناف لهذا العميل في الفترة المحددة.
                        </p>
                    @endif

                </div>

            </div>
        </div>
    </div>

</div>
@endsection
