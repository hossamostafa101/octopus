@extends('admin.layout.admin_app')

@section('title', 'طلبات السائقين')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">طلبات السائقين المعلقة</h4>
        <a href="{{ route('admin.driver_requests.approved') }}" class="btn btn-outline-success btn-sm">
            السائقون المقبولون
        </a>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('info'))
                <div class="alert alert-info">{{ session('info') }}</div>
            @endif

            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم السائق</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الموبايل</th>
                        <th>المنطقة</th>
                        <th>تاريخ الطلب</th>
                        <th class="text-end">إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $driver)
                        <tr>
                            <td>{{ $driver->id }}</td>
                            <td>{{ $driver->user->name ?? '-' }}</td>
                            <td>{{ $driver->user->email ?? '-' }}</td>
                            <td>{{ $driver->user->phone ?? '-' }}</td>
                            <td>{{ $driver->area ?? '-' }}</td>
                            <td>{{ optional($driver->created_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.driver_requests.show', $driver) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> عرض
                                </a>

                                <form action="{{ route('admin.driver_requests.approve', $driver) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('تأكيد قبول هذا السائق؟');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-success">
                                        <i class="bi bi-check2-circle"></i> قبول
                                    </button>
                                </form>

                                <form action="{{ route('admin.driver_requests.reject', $driver) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('تأكيد رفض هذا الطلب؟');">
                                    @csrf
                                    <input type="hidden" name="reason" value="">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-x-circle"></i> رفض
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">
                                لا توجد طلبات سائقين معلقة حالياً.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if($drivers instanceof \Illuminate\Pagination\AbstractPaginator)
                <div class="mt-3">
                    {{ $drivers->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
