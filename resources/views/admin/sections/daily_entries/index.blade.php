@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">اليومية</h4>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.daily_entries.report') }}" class="btn btn-outline-info">
                <i class="bi bi-graph-up"></i> تقرير اليومية
            </a>

            <a href="{{ route('admin.daily_entries.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> إضافة حركة جديدة
            </a>
        </div>
    </div>

    {{-- رسائل فلاش --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- فلاتر البحث --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.daily_entries.index') }}" class="row g-2 align-items-end">

                <div class="col-md-2">
                    <label class="form-label">من تاريخ</label>
                    <input type="date"
                           name="from"
                           value="{{ request('from') }}"
                           class="form-control">
                </div>

                <div class="col-md-2">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date"
                           name="to"
                           value="{{ request('to') }}"
                           class="form-control">
                </div>

                <div class="col-md-2">
                    <label class="form-label">نوع الحركة</label>
                    <select name="kind" class="form-select">
                        <option value="">الكل</option>
                        <option value="sale" {{ request('kind') === 'sale' ? 'selected' : '' }}>بيع</option>
                        <option value="sale_return" {{ request('kind') === 'sale_return' ? 'selected' : '' }}>مرتجع بيع</option>
                        <option value="purchase" {{ request('kind') === 'purchase' ? 'selected' : '' }}>شراء</option>
                        <option value="expense" {{ request('kind') === 'expense' ? 'selected' : '' }}>مصروف</option>
                        <option value="customer_payment" {{ request('kind') === 'customer_payment' ? 'selected' : '' }}>تحصيل من عميل</option>
                        <option value="supplier_payment" {{ request('kind') === 'supplier_payment' ? 'selected' : '' }}>سداد لمورد</option>
                        <option value="other" {{ request('kind') === 'other' ? 'selected' : '' }}>أخرى</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">المورد</label>
                    <select name="supplier_id" class="form-select">
                        <option value="">الكل</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}"
                                {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">العميل</label>
                    <select name="customer_id" class="form-select">
                        <option value="">الكل</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">الحساب (بنك/خزنة)</label>
                    <select name="account_id" class="form-select">
                        <option value="">الكل</option>
                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}"
                                {{ request('account_id') == $account->id ? 'selected' : '' }}>
                                {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4 mt-2">
                    <label class="form-label">بحث عام</label>
                    <div class="input-group">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               class="form-control"
                               placeholder="مرجع / وصف الحركة">
                        <button class="btn btn-secondary" type="submit">
                            <i class="bi bi-search"></i>
                        </button>
                        @if(request()->hasAny(['from','to','kind','supplier_id','customer_id','account_id','q']) && (request('from') || request('to') || request('kind') || request('supplier_id') || request('customer_id') || request('account_id') || request('q')))
                            <a href="{{ route('admin.daily_entries.index') }}" class="btn btn-outline-secondary">
                                مسح
                            </a>
                        @endif
                    </div>
                </div>

            </form>
        </div>
    </div>

    {{-- جدول اليومية --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>التاريخ</th>
                            <th>النوع</th>
                            <th>المورد</th>
                            <th>العميل</th>
                            <th>الحساب</th>
                            <th>المرجع</th>
                            <th class="text-end">الإجمالي</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($entries as $entry)
                            <tr>
                                <td>{{ optional($entry->entry_date)->format('Y-m-d') }}</td>
                                <td>
                                    @php
                                        $kindLabel = $entry->kind;
                                        if ($entry->kind === 'sale') {
                                            $kindLabel = 'بيع';
                                        } elseif ($entry->kind === 'sale_return') {
                                            $kindLabel = 'مرتجع بيع';
                                        } elseif ($entry->kind === 'purchase') {
                                            $kindLabel = 'شراء';
                                        } elseif ($entry->kind === 'expense') {
                                            $kindLabel = 'مصروف';
                                        } elseif ($entry->kind === 'customer_payment') {
                                            $kindLabel = 'تحصيل من عميل';
                                        } elseif ($entry->kind === 'supplier_payment') {
                                            $kindLabel = 'سداد لمورد';
                                        } elseif ($entry->kind === 'other') {
                                            $kindLabel = 'أخرى';
                                        }
                                    @endphp
                                    {{ $kindLabel }}
                                </td>
                                <td>{{ optional($entry->supplier)->name }}</td>
                                <td>{{ optional($entry->customer)->name }}</td>
                                <td>{{ optional($entry->account)->name }}</td>
                                <td>{{ $entry->reference }}</td>
                                <td class="text-end">{{ number_format($entry->total_amount, 2) }}</td>
                                <td class="text-center">

                                    <a href="{{ route('admin.daily_entries.show', $entry) }}"
                                       class="btn btn-sm btn-outline-info mb-1">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.daily_entries.edit', $entry) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.daily_entries.destroy', $entry) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه الحركة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger mb-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    لا توجد حركات مسجلة في اليومية في الفترة المحددة.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($entries instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="card-footer">
                    {{ $entries->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
