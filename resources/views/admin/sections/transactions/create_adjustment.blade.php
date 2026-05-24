@extends('admin.layout.admin_app')

@section('title', 'تسوية يدوية')

@section('content')
<div class="container-fluid">

    <h4 class="mb-3">تسجيل تسوية مالية يدوية</h4>

    <p class="text-muted">
        تُستخدم التسويات اليدوية لتصحيح الأرصدة أو تسجيل حركات خاصة خارج الدورة الطبيعية
        (لا تستخدمها بدلاً من الاستثمارات أو الاستردادات العادية).
    </p>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>برجاء مراجعة الأخطاء في النموذج.</strong>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.transactions.adjustments.store') }}" method="POST">
                @csrf

                {{-- نوع الحركة: ثابت = adjustment --}}
                <input type="hidden" name="type" value="adjustment">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">المستثمر (اختياري)</label>
                        <select name="investor_id" class="form-select">
                            <option value="">بدون</option>
                            @foreach($investors as $inv)
                                <option value="{{ $inv->id }}" {{ (int)old('investor_id') === $inv->id ? 'selected' : '' }}>
                                    {{ $inv->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('investor_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الاستثمار (اختياري)</label>
                        <select name="investment_id" class="form-select">
                            <option value="">بدون</option>
                            @foreach($investments as $invst)
                                <option value="{{ $invst->id }}" {{ (int)old('investment_id') === $invst->id ? 'selected' : '' }}>
                                    #{{ $invst->id }}
                                </option>
                            @endforeach
                        </select>
                        <small class="text-muted d-block">
                            لو اخترت استثمار، سيتم ربط التسوية به، ويمكن كذلك استنتاج المستثمر منه إن لم يُحدد.
                        </small>
                        @error('investment_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">الصفقة (اختياري)</label>
                        <select name="deal_id" class="form-select">
                            <option value="">بدون</option>
                            @foreach($deals as $dl)
                                <option value="{{ $dl->id }}" {{ (int)old('deal_id') === $dl->id ? 'selected' : '' }}>
                                    #{{ $dl->id }} - {{ $dl->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('deal_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">
                            المبلغ <span class="text-danger">*</span>
                        </label>
                        <input type="number" step="0.01" name="amount" class="form-control"
                               value="{{ old('amount') }}">
                        <small class="text-muted">
                            موجب = إضافة رصيد، سالب = خصم رصيد.
                        </small>
                        @error('amount') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">تاريخ الحركة</label>
                        <input type="date" name="trx_date" class="form-control"
                               value="{{ old('trx_date') }}">
                        <small class="text-muted">
                            لو تُركت فارغة سيُستخدم تاريخ اليوم.
                        </small>
                        @error('trx_date') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">مرجع الحركة (اختياري)</label>
                        <input type="text" name="reference" class="form-control"
                               value="{{ old('reference') }}">
                        @error('reference') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label">ملاحظات</label>
                        <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            حفظ التسوية
                        </button>
                        <a href="{{ route('admin.transactions.index') }}" class="btn btn-secondary">
                            إلغاء / رجوع
                        </a>
                    </div>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
