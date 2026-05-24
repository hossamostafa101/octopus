@extends('admin.layout.admin_app')

@section('title', 'المستثمرين')

@push('styles')
<style>
    @media print {
        .no-print {
            display: none !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid">

 <div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <h4>إدارة المستثمرين</h4>
    <div class="btn-group">
        <a href="{{ route('admin.investors.create') }}" class="btn btn-primary">
            + إضافة مستثمر
        </a>

        {{-- تصدير Excel (CSV) --}}
        <a href="{{ route('admin.investors.exportCsv', request()->query()) }}"
           class="btn btn-outline-success">
            تصدير Excel
        </a>

        {{-- نسخة للطباعة / PDF - تفتح صفحة الطباعة فقط --}}
        <a href="{{ route('admin.investors.print', request()->query()) }}"
           target="_blank"
           class="btn btn-outline-danger">
            نسخة للطباعة / PDF
        </a>
    </div>
</div>


    @if(session('success'))
        <div class="alert alert-success no-print">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger no-print">{{ session('error') }}</div>
    @endif

    {{-- بحث وفلاتر --}}
    <form method="GET" action="{{ route('admin.investors.index') }}" class="card mb-3 p-3 no-print">
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <label class="form-label">بحث بالاسم / الهاتف / البريد</label>
                <input type="text" name="q" value="{{ $q ?? '' }}" class="form-control" placeholder="اكتب كلمة البحث...">
            </div>
            <div class="col-md-3">
                <label class="form-label">الحالة</label>
                <select name="status" class="form-select">
                    <option value="">الكل</option>
                    <option value="active" {{ (isset($status) && $status === 'active') ? 'selected' : '' }}>نشط</option>
                    <option value="inactive" {{ (isset($status) && $status === 'inactive') ? 'selected' : '' }}>متوقف</option>
                    <option value="closed" {{ (isset($status) && $status === 'closed') ? 'selected' : '' }}>مغلق</option>
                </select>
            </div>
            <div class="col-md-3 mt-3 mt-md-0">
                <button class="btn btn-secondary w-100" type="submit">بحث</button>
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
                            <th>الاسم</th>
                            <th>الهاتف</th>
                            <th>البريد</th>
                            <th>الحالة</th>
                            <th>تاريخ الإنشاء</th>
                            <th class="text-center no-print">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($investors as $investor)
                            <tr>
                                <td>{{ $investor->id }}</td>
                                <td>
                                    <a href="{{ route('admin.investors.show', $investor) }}">
                                        {{ $investor->name }}
                                    </a>
                                </td>
                                <td>{{ $investor->phone }}</td>
                                <td>{{ $investor->email }}</td>
                                <td>
                                    @if($investor->status === 'active')
                                        <span class="badge bg-success">نشط</span>
                                    @elseif($investor->status === 'inactive')
                                        <span class="badge bg-warning text-dark">متوقف</span>
                                    @else
                                        <span class="badge bg-secondary">مغلق</span>
                                    @endif
                                </td>
                                <td>{{ optional($investor->created_at)->format('Y-m-d') }}</td>
                                <td class="text-center no-print">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.investors.show', $investor) }}" class="btn btn-outline-primary">
                                            عرض
                                        </a>
                                        <a href="{{ route('admin.investors.edit', $investor) }}" class="btn btn-outline-secondary">
                                            تعديل
                                        </a>
                                        <form action="{{ route('admin.investors.destroy', $investor) }}" method="POST" onsubmit="return confirm('حذف المستثمر؟');">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-outline-danger" type="submit">
                                                حذف
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-3">
                                    لا توجد بيانات
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-3 no-print">
                {{ $investors->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
