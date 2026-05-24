@extends('admin.layout.admin_app')

@section('content')

<div class="container-fluid">

    <div class="card">

        <div class="card-header">
            <h5>حركات المخزون</h5>
        </div>

        <div class="card-body">

            <form method="GET" class="mb-3">
                <div class="row">

                    <div class="col-md-3">
                        <select name="item_id" class="form-control">
                            <option value="">كل الأصناف</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}"
                                    {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                    {{ $item->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <select name="type" class="form-control">
                            <option value="">كل الأنواع</option>
                            @foreach($types as $key => $label)
                                <option value="{{ $key }}"
                                    {{ request('type') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-primary">فلترة</button>
                    </div>

                </div>
            </form>

            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>التاريخ</th>
                        <th>الصنف</th>
                        <th>النوع</th>
                        <th>دخول</th>
                        <th>خروج</th>
                        <th>تكلفة الوحدة</th>
                        <th>ملاحظات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($movements as $move)
                        <tr>
                            <td>{{ $move->movement_date }}</td>
                            <td>{{ $move->item->name ?? '-' }}</td>
                            <td>{{ $types[$move->type] ?? $move->type }}</td>
                            <td>{{ $move->qty_in }}</td>
                            <td>{{ $move->qty_out }}</td>
                            <td>{{ $move->unit_cost }}</td>
                            <td>{{ $move->notes }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $movements->links() }}

        </div>

    </div>

</div>

@endsection