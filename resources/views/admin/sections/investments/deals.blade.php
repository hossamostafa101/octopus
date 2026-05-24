@extends('admin.layout.admin_app')

@section('title', 'صفقات الاستثمار')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">
        الصفقات المرتبطة بالاستثمار رقم {{ $investment->id }}
        @if($investment->investor)
            (المستثمر: {{ $investment->investor->name }})
        @endif
    </h4>

    <div class="mb-2">
        <a href="{{ route('admin.investments.show', $investment) }}" class="btn btn-secondary btn-sm">
            رجوع لتفاصيل الاستثمار
        </a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>اسم الصفقة</th>
                            <th>الشركة</th>
                            <th>المبلغ المخصص من هذا الاستثمار</th>
                            <th>تاريخ الربط</th>
                            <th>ملاحظات الربط</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($investment->deals as $deal)
                            <tr>
                                <td>{{ $deal->id }}</td>
                                <td>{{ $deal->name }}</td>
                                <td>{{ $deal->company_name ?? '-' }}</td>
                                <td>{{ number_format($deal->pivot->amount_allocated ?? 0, 2) }}</td>
                                <td>{{ optional($deal->pivot->created_at)->format('Y-m-d H:i') }}</td>
                                <td>{{ $deal->pivot->notes ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">لا توجد صفقات مرتبطة بهذا الاستثمار حتى الآن.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection
