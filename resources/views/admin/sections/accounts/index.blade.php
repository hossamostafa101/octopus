@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قائمة الحسابات (بنك / خزنة / عهدة)</h4>

        <a href="{{ route('admin.accounts.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة حساب جديد
        </a>
    </div>

    {{-- رسائل الفلاش --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- نموذج البحث والفلترة --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.accounts.index') }}" class="row g-2 align-items-end">

                <div class="col-md-4">
                    <label class="form-label">بحث بالاسم أو الكود</label>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="مثال: البنك الرئيسي / خزنة الشركة / 101">
                </div>

                <div class="col-md-3">
                    <label class="form-label">نوع الحساب</label>
                    <select name="type" class="form-select">
                        <option value="">الكل</option>
                        <option value="bank" {{ request('type') === 'bank' ? 'selected' : '' }}>بنك</option>
                        <option value="cash" {{ request('type') === 'cash' ? 'selected' : '' }}>خزنة نقدية</option>
                        <option value="employee_advance" {{ request('type') === 'employee_advance' ? 'selected' : '' }}>عهدة موظف</option>
                        <option value="other" {{ request('type') === 'other' ? 'selected' : '' }}>أخرى</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">الحالة</label>
                    <select name="status" class="form-select">
                        <option value="">الكل</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>نشط</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>غير نشط</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-secondary flex-fill">
                        <i class="bi bi-search"></i> بحث
                    </button>

                    @if(request()->hasAny(['q','type','status']) && (request('q') || request('type') || request('status')))
                        <a href="{{ route('admin.accounts.index') }}" class="btn btn-outline-secondary flex-fill">
                            مسح الفلاتر
                        </a>
                    @endif
                </div>

            </form>
        </div>
    </div>

    {{-- جدول الحسابات --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>اسم الحساب</th>
                            <th>الكود</th>
                            <th>النوع</th>
                            <th>مرتبط بـ</th>
                            <th class="text-end">رصيد افتتاحي</th>
                            <th class="text-end">الرصيد الحالي</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($accounts as $account)
                            <tr>
                                <td>{{ $account->id }}</td>
                                <td>{{ $account->name }}</td>
                                <td>{{ $account->code }}</td>
                                <td>
                                    @php
                                        $typeLabel = $account->type;
                                        if ($account->type === 'bank') {
                                            $typeLabel = 'حساب بنكي';
                                        } elseif ($account->type === 'cash') {
                                            $typeLabel = 'خزنة نقدية';
                                        } elseif ($account->type === 'employee_advance') {
                                            $typeLabel = 'عهدة موظف';
                                        } elseif ($account->type === 'other') {
                                            $typeLabel = 'أخرى';
                                        }
                                    @endphp
                                    {{ $typeLabel }}
                                </td>
                                <td>
                                    @if($account->relatedUser)
                                        {{ $account->relatedUser->name }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="text-end">{{ number_format($account->opening_balance, 2) }}</td>
                                <td class="text-end">{{ number_format($account->current_balance, 2) }}</td>
                                <td>
                                    @if($account->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @else
                                        <span class="badge bg-secondary">غير نشط</span>
                                    @endif
                                </td>
                                <td>{{ optional($account->created_at)->format('Y-m-d') }}</td>
                                <td class="text-center">

                                    <a href="{{ route('admin.accounts.statement', $account) }}"
                                       class="btn btn-sm btn-outline-info mb-1">
                                        <i class="bi bi-journal-text"></i> كشف حساب
                                    </a>

                                    <a href="{{ route('admin.accounts.edit', $account) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.accounts.destroy', $account) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الحساب؟');">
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
                                <td colspan="10" class="text-center py-4">
                                    لا توجد حسابات مسجلة حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($accounts instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="card-footer">
                    {{ $accounts->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
