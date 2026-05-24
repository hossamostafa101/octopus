@extends('admin.layout.admin_app')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">تفاصيل الصنف: {{ $item->name }}</h4>

            <div>
                <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-primary">
                    <i class="bi bi-pencil-square"></i> تعديل
                </a>

                <a href="{{ route('admin.items.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-right"></i> رجوع للقائمة
                </a>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body row">
                <div class="col-md-6">
                    <div class="fw-bold">اسم الصنف:</div>
                    <div>{{ $item->name }}</div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">الكود (SKU):</div>
                    <div>{{ $item->sku ?: '-' }}</div>
                </div>

                <div class="col-md-3">
                    <div class="fw-bold">الوحدة:</div>
                    <div>{{ $item->unit ?: '-' }}</div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="fw-bold">الفئة:</div>
                    <div>{{ $item->category ?: '-' }}</div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="fw-bold">تاريخ الإنشاء:</div>
                    <div>{{ optional($item->created_at)->format('Y-m-d H:i') }}</div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="fw-bold">آخر تحديث:</div>
                    <div>{{ optional($item->updated_at)->format('Y-m-d H:i') }}</div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="fw-bold">حالة الضريبة:</div>
                    <div>
                        @if ($item->is_vat_applicable)
                            خاضع للضريبة
                        @else
                            معفي من الضريبة
                        @endif
                    </div>
                </div>

                <div class="col-md-4 mt-3">
                    <div class="fw-bold">نسبة الضريبة:</div>
                    <div>{{ number_format((float) $item->vat_percent, 2) }}%</div>
                </div>



                <div class="col-md-12 mt-3">
                    <div class="fw-bold">الموردون:</div>
                    <div>
                        @forelse($item->suppliers as $supplier)
                            <span class="badge bg-info text-dark me-1 mb-1">{{ $supplier->name }}</span>
                        @empty
                            <span>-</span>
                        @endforelse
                    </div>
                </div>


               
            </div>
        </div>





        @if ($item->notes)
            <div class="card">
                <div class="card-header">
                    <strong>ملاحظات</strong>
                </div>
                <div class="card-body">
                    {!! nl2br(e($item->notes)) !!}
                </div>
            </div>
        @endif

    </div>
@endsection
