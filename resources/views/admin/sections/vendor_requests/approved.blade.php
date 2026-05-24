@extends('admin.layout.admin_app') {{-- أو اسم الـ layout عندك --}}

@section('content')
<div class="container">
    <h1 class="mb-4">الموردون المقبولون</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($vendors->isEmpty())
        <div class="alert alert-info">لا يوجد موردون مقبولون حالياً.</div>
    @else
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>اسم المالك</th>
                    <th>اسم النشاط</th>
                    <th>البريد</th>
                    <th>الهاتف</th>
                    <th>المنطقة/العمارة</th>
                    <th>تاريخ القبول</th>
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
                        <td>{{ $vendor->approved_at }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $vendors->links() }}
    @endif
</div>
@endsection
