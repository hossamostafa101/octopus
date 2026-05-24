@extends('admin.layout.admin_app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between">
        <h4>عرض سعر: {{ $quotation->quote_no }}</h4>

        @if($quotation->status !== 'converted')
            <form method="POST" action="{{ route('admin.quotations.convert',$quotation->id) }}">
                @csrf
                <button class="btn btn-success"
                    {{ $pendingApprovals > 0 ? 'disabled' : '' }}>
                    تحويل إلى طلبية
                </button>
            </form>
        @endif
    </div>

    <hr>

    <p><strong>العميل:</strong> {{ $quotation->customer->name ?? '-' }}</p>
    <p><strong>التاريخ:</strong> {{ $quotation->quote_date }}</p>
    <p><strong>الحالة:</strong> {{ $quotation->status }}</p>
    <p><strong>من قام بعمل عرض السعر:</strong> {{ optional($quotation->quotedBy)->name ?: '-' }}</p>

    <hr>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الصنف</th>
                <th>متاح</th>
                <th>الكمية</th>
                <th>سعر البيع</th>
                <th>التكلفة</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->lines as $line)
                <tr>
                    <td>{{ $line->item->name ?? '-' }}</td>
                    <td>{{ $stockMap[$line->item_id] ?? 0 }}</td>
                    <td>{{ $line->qty }}</td>
                    <td>{{ $line->unit_price }}</td>
                    <td>{{ $line->cost_snapshot }}</td>
                    <td>{{ $line->line_total }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h5 class="text-end">
        الإجمالي: {{ number_format($quotation->total,2) }}
    </h5>

    <hr>

    <h5>طلبات الموافقة</h5>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>الصنف</th>
                <th>السعر المطلوب</th>
                <th>الحد الأدنى</th>
                <th>الحالة</th>
                <th>إجراء</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quotation->approvals as $a)
                <tr>
                    <td>{{ $a->line->item->name ?? '-' }}</td>
                    <td>{{ $a->requested_price }}</td>
                    <td>{{ $a->min_allowed_price }}</td>
                    <td>{{ $a->status }}</td>
                    <td>
                        @if($a->status == 'pending')
                            <form method="POST" action="{{ route('admin.price_approvals.approve',$a->id) }}" style="display:inline">
                                @csrf
                                <button class="btn btn-success btn-sm">اعتماد</button>
                            </form>
                            <form method="POST" action="{{ route('admin.price_approvals.reject',$a->id) }}" style="display:inline">
                                @csrf
                                <button class="btn btn-danger btn-sm">رفض</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection