@extends('admin.layout.admin_app') {{-- عدّل حسب قالبك --}}

@section('content')
<div class="container">
    <h1 class="mb-4">طلبات تسجيل الموردين (قيد المراجعة)</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if($vendors->isEmpty())
        <div class="alert alert-info">لا توجد طلبات جديدة حالياً.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المالك</th>
                    <th>اسم النشاط</th>
                    <th>البريد</th>
                    <th>رقم الهاتف</th>
                    <th>المنطقة/العمارة</th>
                    <th>تاريخ الطلب</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @foreach($vendors as $vendor)
                    <tr>
                        <td>{{ $vendor->id }}</td>
                        <td>{{ $vendor->owner_name }}</td>
                        <td>{{ $vendor->business_name }}</td>
                        <td>{{ optional($vendor->user)->email }}</td>
                        <td>{{ optional($vendor->user)->phone }}</td>
                        <td>{{ $vendor->region_letter }} / {{ $vendor->building_number }}</td>
                        <td>{{ $vendor->created_at }}</td>
                        <td>
                            <a href="{{ route('admin.vendor_requests.show', $vendor) }}"
                               class="btn btn-sm btn-primary">
                                تفاصيل
                            </a>
                            <form action="{{ route('admin.vendor_requests.approve', $vendor) }}"
                                  method="POST"
                                  style="display:inline-block">
                                @csrf
                                <button type="submit"
                                        class="btn btn-sm btn-success"
                                        onclick="return confirm('تأكيد قبول هذا المورد؟')">
                                    قبول
                                </button>
                            </form>
                            <button type="button"
                                    class="btn btn-sm btn-danger"
                                    data-bs-toggle="modal"
                                    data-bs-target="#rejectModal{{ $vendor->id }}">
                                رفض
                            </button>

                            {{-- Modal سبب الرفض --}}
                            <div class="modal fade" id="rejectModal{{ $vendor->id }}" tabindex="-1">
                              <div class="modal-dialog">
                                <form method="POST"
                                      action="{{ route('admin.vendor_requests.reject', $vendor) }}">
                                    @csrf
                                    <div class="modal-content">
                                      <div class="modal-header">
                                        <h5 class="modal-title">رفض طلب المورد</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $vendors->links() }}
    @endif
</div>
@endsection
