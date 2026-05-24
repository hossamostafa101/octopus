@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">قائمة الأصناف</h4>

        <a href="{{ route('admin.items.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة صنف جديد
        </a>
    </div>

    {{-- رسائل الفلاش --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- نموذج البحث --}}
    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.items.index') }}" class="row g-2">
                <div class="col-md-4">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="بحث بالاسم / الكود / الفئة">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search"></i> بحث
                    </button>
                </div>

                @if(request('q'))
                    <div class="col-md-2">
                        <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary w-100">
                            مسح البحث
                        </a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- جدول الأصناف --}}
    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>الكود (SKU)</th>
                            <th>الوحدة</th>
                            <th>الفئة</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الضريبة</th>
<th>النسبة</th>
                            <th class="text-center">العمليات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->sku }}</td>
                                <td>{{ $item->unit }}</td>
                                <td>{{ $item->category }}</td>
                                <td>{{ optional($item->created_at)->format('Y-m-d') }}</td>
                                <td>
    @if($item->is_vat_applicable)
        <span class="badge bg-success">خاضع</span>
    @else
        <span class="badge bg-secondary">معفي</span>
    @endif
</td>
<td>{{ number_format((float) $item->vat_percent, 2) }}%</td>
                                <td class="text-center">

                                    {{-- عرض --}}
                                    <a href="{{ route('admin.items.show', $item) }}"
                                       class="btn btn-sm btn-outline-info mb-1">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    {{-- تعديل --}}
                                    <a href="{{ route('admin.items.edit', $item) }}"
                                       class="btn btn-sm btn-outline-primary mb-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    {{-- حذف --}}
                                    <form action="{{ route('admin.items.destroy', $item) }}"
                                          method="POST"
                                          class="d-inline-block"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا الصنف؟');">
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
                                <td colspan="7" class="text-center py-4">
                                    لا توجد أصناف مسجلة حتى الآن.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($items instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="card-footer">
                    {{ $items->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
