@extends('admin.layout.admin_app') {{-- عدّل حسب قالبك --}}

@section('content')
<div class="container">
    <h1 class="mb-4">تفاصيل طلب المورد #{{ $vendor->id }}</h1>

    <a href="{{ route('admin.vendor_requests.index') }}" class="btn btn-secondary mb-3">
        رجوع لقائمة الطلبات
    </a>

    <div class="card mb-3">
        <div class="card-header">
            بيانات أساسية
        </div>
        <div class="card-body">
            <p><strong>اسم المالك:</strong> {{ $vendor->owner_name }}</p>
            <p><strong>اسم النشاط:</strong> {{ $vendor->business_name }}</p>
            <p><strong>البريد:</strong> {{ optional($vendor->user)->email }}</p>
            <p><strong>الهاتف:</strong> {{ optional($vendor->user)->phone }}</p>
            <p><strong>العنوان النصي:</strong> {{ $vendor->pickup_address }}</p>
            <p>
                <strong>المنطقة/العمارة:</strong>
                {{ $vendor->region_letter }} / {{ $vendor->building_number }}
            </p>
            <p><strong>ملاحظات:</strong> {{ $vendor->notes }}</p>
            <p><strong>تاريخ الطلب:</strong> {{ $vendor->created_at }}</p>
        </div>
    </div>

    <div class="d-flex gap-2">
        <form action="{{ route('admin.vendor_requests.approve', $vendor) }}"
              method="POST">
            @csrf
            <button type="submit"
                    class="btn btn-success"
                    onclick="return confirm('تأكيد قبول هذا المورد؟')">
                قبول
            </button>
        </form>

        <button type="button"
                class="btn btn-danger"
                data-bs-toggle="modal"
                data-bs-target="#rejectModal">
            رفض
        </button>
    </div>

    {{-- Modal سبب الرفض --}}
    <div class="modal fade" id="rejectModal" tabindex="-1">
      <div class="modal-dialog">
        <form method="POST" action="{{ route('admin.vendor_requests.reject', $vendor) }}">
            @csrf
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">رفض طلب المورد</h5>
                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">سبب الرفض (اختياري)</label>
                    <textarea name="reason"
                              rows="3"
                              class="form-control"></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-danger">تأكيد الرفض</button>
              </div>
            </div>
        </form>
      </div>
    </div>
</div>
@endsection
