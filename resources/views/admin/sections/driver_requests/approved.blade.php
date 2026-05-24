@extends('admin.layout.admin_app')

@section('title', 'السائقون المقبولون')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">السائقون المقبولون</h4>
        <a href="{{ route('admin.driver_requests.index') }}" class="btn btn-outline-primary btn-sm">
            الطلبات المعلقة
        </a>
    </div>

    <div class="card">
        <div class="card-body table-responsive">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-striped align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>اسم السائق</th>
                        <th>البريد الإلكتروني</th>
                        <th>رقم الموبايل</th>
                        <th>المنطقة</th>
                        <th>تاريخ القبول</th>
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
                            <td>{{ optional($driver->approved_at)->format('Y-m-d H:i') }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.driver_requests.show', $driver) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-eye"></i> عرض
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">لا توجد سجلات حالياً.</td>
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
