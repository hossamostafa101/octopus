{{-- resources/views/admin/sections/vendors/index.blade.php --}}
@extends('admin.layout.admin_app')

@section('title', 'التجار')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">التجار</h4>
        <a href="{{ route('admin.vendors.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة تاجر جديد
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- رسائل نجاح --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- فورم الفلترة والبحث --}}
            <form method="GET" class="row g-2 mb-3">
                {{-- بحث عام --}}
                <div class="col-md-3">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control"
                           placeholder="بحث: اسم، موبايل، إيميل، عنوان...">
                </div>

                {{-- حالة التاجر --}}
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">كل الحالات</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                            قيد المراجعة
                        </option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                            مقبول
                        </option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                            مرفوض
                        </option>
                    </select>
                </div>

                {{-- حرف المنطقة --}}
                <div class="col-md-2">
                    <select name="region_letter" class="form-select">
                        <option value="">كل المناطق</option>
                        @foreach($regions as $region)
                            <option value="{{ $region }}"
                                {{ request('region_letter') == $region ? 'selected' : '' }}>
                                {{ $region }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- رقم العمارة --}}
                <div class="col-md-2">
                    <input type="text"
                           name="building_number"
                           value="{{ request('building_number') }}"
                           class="form-control"
                           placeholder="رقم العمارة">
                </div>

                {{-- من / إلى تاريخ --}}
                <div class="col-md-3">
                    <div class="input-group">
                        <input type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               class="form-control"
                               placeholder="من تاريخ">
                        <span class="input-group-text">إلى</span>
                        <input type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               class="form-control"
                               placeholder="إلى تاريخ">
                    </div>
                </div>

                {{-- الترتيب --}}
                <div class="col-md-3 mt-2">
                    <select name="sort" class="form-select">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>
                            الأحدث أولاً
                        </option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>
                            الأقدم أولاً
                        </option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>
                            حسب الاسم
                        </option>
                        <option value="building" {{ request('sort') == 'building' ? 'selected' : '' }}>
                            حسب المنطقة / العمارة
                        </option>
                        <option value="status" {{ request('sort') == 'status' ? 'selected' : '' }}>
                            حسب الحالة
                        </option>
                    </select>
                </div>

                {{-- أزرار التنفيذ / إعادة التصفية --}}
                <div class="col-md-3 mt-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> تصفية
                    </button>
                    <a href="{{ route('admin.vendors.index') }}"
                       class="btn btn-outline-secondary flex-fill">
                        مسح الفلاتر
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم التاجر</th>
                            <th>اسم المستخدم</th>
                            <th>رقم الموبايل</th>
                            <th>منطقة / عمارة</th>
                            <th>عنوان الالتقاط</th>
                            <th>الحالة</th>
                            <th class="text-end">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr>
                                <td>{{ $vendor->id }}</td>

                                {{-- هنا عدّل حسب داتابيزك: owner_name أو business_name --}}
                                <td>{{ $vendor->owner_name ?? $vendor->business_name ?? '-' }}</td>

                                <td>{{ $vendor->user->name ?? '-' }}</td>
                                <td>{{ $vendor->user->phone ?? '-' }}</td>
                                <td>
                                    @if($vendor->region_letter || $vendor->building_number)
                                        منطقة {{ $vendor->region_letter ?? '-' }} /
                                        عمارة {{ $vendor->building_number ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ \Illuminate\Support\Str::limit($vendor->pickup_address, 40) }}</td>

                                {{-- حالة التاجر --}}
                                <td>
                                    @switch($vendor->status)
                                        @case('approved')
                                            <span class="badge bg-success">مقبول</span>
                                            @break

                                        @case('pending')
                                            <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                            @break

                                        @case('rejected')
                                            <span class="badge bg-danger">مرفوض</span>
                                            @break

                                        @default
                                            <span class="badge bg-secondary">{{ $vendor->status }}</span>
                                    @endswitch
                                </td>

                                <td class="text-end">
                                    <a href="{{ route('admin.vendors.edit', $vendor) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    {{-- vendors.toggle_active --}}
                                <form method="POST" action="{{ route('admin.vendors.toggle_active', $vendor) }}"
                                    style="display:inline-block">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm {{ $vendor->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $vendor->is_active ? 'إيقاف' : 'تفعيل' }}
                                    </button>
                                </form>
                                
                                    {{-- مثال سريع: زر حذف --}}
                                    <form action="{{ route('admin.vendors.destroy', $vendor) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف هذا التاجر؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                    {{-- (اختياري) أزرار قبول/رفض سريعة لو حابب من نفس الصفحة --}}
                                    @if($vendor->status === 'pending')
                                        <form action="{{ route('admin.vendor_requests.approve', $vendor) }}"
                                              method="POST"
                                              class="d-inline">
                                            @csrf
                                            <button class="btn btn-sm btn-success"
                                                    title="قبول">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">لا توجد سجلات تجار حالياً.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @isset($vendors)
                <div class="mt-3">
                    {{ $vendors->links() }}
                </div>
            @endisset
        </div>
    </div>
</div>
@endsection
