@extends('admin.layout.admin_app')

@section('title', 'تسجيل استرداد')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تسجيل استرداد (رأس مال / أرباح)</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.returns.store') }}" method="POST">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">الاستثمار <span class="text-danger">*</span></label>
                        <select name="investment_id" class="form-select" required>
                            <option value="">اختر استثمار...</option>
                            @foreach($investments as $inv)
                                <option value="{{ $inv->id }}" {{ (int)old('investment_id') === $inv->id ? 'selected' : '' }}>
                                    #{{ $inv->id }}
                                    - {{ $inv->investor?->name }}
                                    - {{ number_format($inv->amount_paid, 2) }}
                                </option>
                            @endforeach
                        </select>
                        @error('investment_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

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
                        <a href="{{ route('admin.returns.index') }}" class="btn btn-secondary">
                            إلغاء / رجوع
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
