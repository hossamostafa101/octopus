@php
    /** @var \App\Models\Deal|null $deal */
    $deal = $deal ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">اسم الصفقة / المشروع <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $deal->name ?? '') }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">اسم الشركة</label>
        <input type="text" name="company_name" class="form-control"
               value="{{ old('company_name', $deal->company_name ?? '') }}">
        @error('company_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">تاريخ البدء</label>
        <input type="date" name="start_date" class="form-control"
               value="{{ old('start_date', $deal->start_date ?? '') }}">
        @error('start_date') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">تاريخ الانتهاء</label>
        <input type="date" name="end_date" class="form-control"
               value="{{ old('end_date', $deal->end_date ?? '') }}">
        @error('end_date') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">الحالة</label>
        @php $st = old('status', $deal->status ?? 'open'); @endphp
        <select name="status" class="form-select">
            <option value="open" {{ $st === 'open' ? 'selected' : '' }}>مفتوحة</option>
            <option value="active" {{ $st === 'active' ? 'selected' : '' }}>نشطة</option>
            <option value="closed" {{ $st === 'closed' ? 'selected' : '' }}>منتهية</option>
            <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>ملغاة</option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">ملاحظات</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $deal->notes ?? '') }}</textarea>
        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">
            {{ $buttonText ?? 'حفظ' }}
        </button>
        <a href="{{ route('admin.deals.index') }}" class="btn btn-secondary">
            إلغاء / رجوع
        </a>
    </div>
</div>
