@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card mb-4">
        <div class="card-header">
            <h5>رصيد المخزون</h5>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form method="GET" class="mb-3">
                <div class="row">
                    <div class="col-md-4">
                        <input type="text" name="q" value="{{ $q ?? '' }}"
                               class="form-control"
                               placeholder="بحث باسم الصنف">
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary">بحث</button>
                    </div>
                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>الصنف</th>
                        <th>الرصيد</th>
                        <th>متوسط التكلفة</th>
                        <th>قيمة تقريبية</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)

                        @php
                            $balanceData = $balances[$item->id] ?? null;
                            $in = $balanceData->in_sum ?? 0;
                            $out = $balanceData->out_sum ?? 0;
                            $balance = $in - $out;
                        @endphp

                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ number_format($balance,2) }}</td>
                            <td>{{ number_format($item->avg_cost,2) }}</td>
                            <td>
                                {{ number_format($balance * $item->avg_cost,2) }}
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>

            {{ $items->links() }}

        </div>
    </div>


    {{-- تسوية مخزون --}}
    <div class="card">
        <div class="card-header">
            <h6>تسوية / جرد مخزون</h6>
        </div>

        <div class="card-body">

            <form action="{{ route('admin.inventory.adjustments') }}" method="POST">
                @csrf

                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>الصنف</label>
                        <select name="item_id" class="form-control" required>
                            <option value="">اختر الصنف</option>
                            @foreach(\App\Models\Item::all() as $item)
                                <option value="{{ $item->id }}">
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>الاتجاه</label>
                        <select name="direction" class="form-control" required>
                            <option value="in">زيادة</option>
                            <option value="out">نقص</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label>الكمية</label>
                        <input type="number" step="0.01" name="qty"
                               class="form-control" required>
                    </div>

                    <div class="col-md-2">
                        <label>تكلفة الوحدة (اختياري)</label>
                        <input type="number" step="0.01"
                               name="unit_cost"
                               class="form-control">
                    </div>

                    <div class="col-md-3">
                        <label>التاريخ</label>
                        <input type="date"
                               name="movement_date"
                               value="{{ date('Y-m-d') }}"
                               class="form-control"
                               required>
                    </div>
                </div>

                <div class="mb-3">
                    <label>ملاحظات</label>
                    <textarea name="notes" class="form-control"></textarea>
                </div>

                <button class="btn btn-success">حفظ التسوية</button>

            </form>

        </div>
    </div>

</div>

@endsection