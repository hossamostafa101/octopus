@extends('admin.layout.admin_app')

@section('title', 'السائقون')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">السائقون</h4>
        <a href="{{ route('admin.drivers.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> إضافة سائق جديد
        </a>
    </div>

    @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>الاسم</th>
                            <th>رقم الموبايل</th>
                            <th>نوع المركبة</th>
                            <th>رقم اللوحة</th>
                            <th>المنطقة</th>
                            <th class="text-center">الحالة</th>
                            <th class="text-end">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $driver)
                        <tr>
                            <td>{{ $driver->id }}</td>
                            <td>{{ $driver->user->name ?? '-' }}</td>
                            <td>{{ $driver->user->phone ?? '-' }}</td>
                            <td>{{ $driver->vehicle_type ?? '-' }}</td>
                            <td>{{ $driver->plate_number ?? '-' }}</td>
                            <td>{{ $driver->area ?? '-' }}</td>
                            <td class="text-center">
                                @if($driver->is_active)
                                <span class="badge bg-success">مفعل</span>
                                @else
                                <span class="badge bg-secondary">موقوف</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.drivers.edit', $driver->user_id) }}"
                                    class="btn btn-sm btn-outline-primary">
                                    تعديل
                                </a>

                                <form action="{{ route('admin.drivers.destroy', $driver->user_id) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا السائق؟');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">
                                        حذف
                                    </button>
                                </form>

                                {{-- drivers.toggle_active --}}
                                <form method="POST" action="{{ route('admin.drivers.toggle_active', $driver) }}"
                                    style="display:inline-block">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-sm {{ $driver->is_active ? 'btn-outline-secondary' : 'btn-outline-success' }}">
                                        {{ $driver->is_active ? 'إيقاف' : 'تفعيل' }}
                                    </button>
                                </form>


                                <form method="POST" action="{{ route('admin.drivers.request_location', $driver) }}"
                                    style="display:inline-block">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        طلب الموقع
                                    </button>
                                </form>
                                 @if($driver->driver_last_lat && $driver->driver_last_lng)
                        <button type="button"
                                class="btn btn-sm btn-outline-success"
                                data-bs-toggle="modal"
                                data-bs-target="#mapModal"
                                data-lat="{{ $driver->driver_last_lat }}"
                                data-lng="{{ $driver->driver_last_lng }}"
                                data-title="موقع السائق للطلب {{ 'أخر تحديث'.$driver->driver_last_location_at ?? '#'.$driver->id }}">
                            <i class="bi bi-map"></i> عرض على الخريطة
                        </button>
                        @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                لا يوجد سائقون حاليًا.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($drivers, 'links'))
            <div class="p-3">
                {{ $drivers->links() }}
            </div>
            @endif
        </div>
    </div>
</div>



{{-- Dialog الخريطة --}}
<div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="mapModalLabel">موقع السائق</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body p-0">
                <div id="orderMap" style="height: 400px; width: 100%;"></div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('head')

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

@endpush

@push('scripts')
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
    let map = null;
    let marker = null;
    const modalEl = document.getElementById('mapModal');

    // لما الـ modal يفتح، نقرأ الإحداثيات من الزر اللي ضغط عليه
    modalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;

        const lat = parseFloat(button.getAttribute('data-lat'));
        const lng = parseFloat(button.getAttribute('data-lng'));
        const title = button.getAttribute('data-title') || 'موقع السائق';

        document.getElementById('mapModalLabel').textContent = title;
        // نخزن القيم على الـ modal عشان نستخدمها بعد ما المودال يُعرض بالكامل
        modalEl.dataset.lat = lat;
        modalEl.dataset.lng = lng;
    });

    // بعد ما الـ modal يظهر فعلاً (عشان يكون الـ div واخد حجم)
    modalEl.addEventListener('shown.bs.modal', function () {
        const lat = parseFloat(modalEl.dataset.lat);
        const lng = parseFloat(modalEl.dataset.lng);

        if (!map) {
            map = L.map('orderMap').setView([lat, lng], 16);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
            }).addTo(map);

            marker = L.marker([lat, lng]).addTo(map);
        } else {
            map.setView([lat, lng], 16);
            marker.setLatLng([lat, lng]);
        }

        // لو الخريطة كانت متركبة قبل ما الـ div ياخد حجم، ده بيصلّحها
        setTimeout(function () {
            map.invalidateSize();
        }, 100);
    });
});
</script>
@endpush