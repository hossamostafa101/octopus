@extends('admin.layout.admin_app')

@section('title', 'تفاصيل طلب سائق')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">تفاصيل طلب سائق</h4>
        <a href="{{ route('admin.driver_requests.index') }}" class="btn btn-outline-secondary btn-sm">
            ← العودة لقائمة الطلبات
        </a>
    </div>

    <div class="row">
        <div class="col-md-7">
            <div class="card mb-3">
                <div class="card-header">
                    بيانات الحساب
                </div>
                <div class="card-body">
                    <p><strong>الاسم:</strong> {{ $driver->user->name ?? '-' }}</p>
                    <p><strong>البريد الإلكتروني:</strong> {{ $driver->user->email ?? '-' }}</p>
                    <p><strong>رقم الموبايل:</strong> {{ $driver->user->phone ?? '-' }}</p>
                    <p><strong>تاريخ إنشاء الحساب:</strong>
                        {{ optional($driver->user->created_at)->format('Y-m-d H:i') }}
                    </p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    بيانات السائق
                </div>
                <div class="card-body">
                    <p><strong>المنطقة:</strong> {{ $driver->area ?? 'حدائق الأهرام' }}</p>
                    <p><strong>نوع المركبة:</strong> {{ $driver->vehicle_type ?? 'دراجة نارية' }}</p>
                    <p><strong>رقم اللوحة:</strong> {{ $driver->plate_number ?? '-' }}</p>

                    <p>
                        <strong>الحالة الحالية:</strong>
                        @if($driver->status === 'pending')
                            <span class="badge bg-warning text-dark">قيد المراجعة</span>
                        @elseif($driver->status === 'approved')
                            <span class="badge bg-success">مقبول</span>
                        @elseif($driver->status === 'rejected')
                            <span class="badge bg-danger">مرفوض</span>
                        @else
                            <span class="badge bg-secondary">{{ $driver->status }}</span>
                        @endif
                    </p>

                    <p><strong>نشط:</strong>
                        @if($driver->is_active)
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-secondary">غير نشط</span>
                        @endif
                    </p>

                    @if($driver->rejection_reason)
                        <p><strong>سبب الرفض:</strong> {{ $driver->rejection_reason }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card mb-3">
                <div class="card-header">
                    إجراءات على الطلب
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if(session('info'))
                        <div class="alert alert-info">{{ session('info') }}</div>
                    @endif

                    @if($driver->status === 'pending')
                        <form action="{{ route('admin.driver_requests.approve', $driver) }}"
                              method="POST"
                              class="mb-2"
                              onsubmit="return confirm('تأكيد قبول هذا السائق؟');">
                            @csrf
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-check2-circle"></i> قبول الطلب
                            </button>
                        </form>

                        <form action="{{ route('admin.driver_requests.reject', $driver) }}"
                              method="POST"
                              onsubmit="return confirm('تأكيد رفض هذا الطلب؟');">
                            @csrf
                            <div class="mb-2">
                                <label for="reason" class="form-label">سبب الرفض (اختياري)</label>
                                <textarea name="reason" id="reason" rows="3"
                                          class="form-control"
                                          placeholder="سبب رفض الطلب (اختياري)">{{ old('reason') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-outline-danger w-100">
                                <i class="bi bi-x-circle"></i> رفض الطلب
                            </button>
                        </form>
                    @elseif($driver->status === 'approved')
                        <div class="alert alert-success">
                            هذا السائق <strong>مقبول</strong> منذ
                            {{ optional($driver->approved_at)->format('Y-m-d H:i') }}.
                        </div>
                    @elseif($driver->status === 'rejected')
                        <div class="alert alert-danger">
                            هذا الطلب <strong>مرفوض</strong>
                            @if($driver->rejection_reason)
                                <br>السبب: {{ $driver->rejection_reason }}
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
