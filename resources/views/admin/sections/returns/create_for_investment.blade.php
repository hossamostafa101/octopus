@extends('admin.layout.admin_app')

@section('title', 'تسجيل استرداد للاستثمار')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">
        تسجيل استرداد للاستثمار رقم {{ $investment->id }}
        @if($investment->investor)
            (المستثمر: {{ $investment->investor->name }})
        @endif
    </h4>

    <div class="mb-2">
        <a href="{{ route('admin.investments.show', $investment) }}" class="btn btn-secondary btn-sm">
            رجوع لتفاصيل الاستثمار
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-header">ملخص الاستثمار</div>
        <div class="card-body row g-3">
            <div class="col-md-4">
                <strong>المبلغ الأصلي:</strong> {{ number_format($investment->amount_paid, 2) }}
            </div>
            <div class="col-md-4">
                <strong>العائد المتوقع:</strong> {{ number_format($investment->expected_total_return ?? 0, 2) }}
            </div>
            <div class="col-md-4">
                <strong>الحالة:</strong> {{ $investment->status }}
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.investments.returns.store', $investment) }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">رأس المال المراد استرداده</label>
                        <input type="number" step="0.01" min="0" name="capital_amount" class="form-control"
                               value="{{ old('capital_amount', 0) }}">
                        @error('capital_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">الأرباح المراد صرفها</label>
                        <input type="number" step="0.01" min="0" name="profit_amount" class="form-control"
                               value="{{ old('profit_amount', 0) }}">
                        @error('profit_amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">تاريخ الاسترداد</label>
                        <input type="date" name="return_date" class="form-control"
                               value="{{ old('return_date') }}">
                        @error('return_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            حفظ كاسترداد قيد الاعتماد
                        </button>
                        <a href="{{ route('admin.investments.show', $investment) }}" class="btn btn-secondary">
                            إلغاء / رجوع
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
