@php
    /** @var \App\Models\Investment|null $investment */
    $investment = $investment ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">المستثمر <span class="text-danger">*</span></label>
        <select name="investor_id" class="form-select" required>
            <option value="">اختر مستثمر...</option>
            @foreach($investors as $inv)
                <option value="{{ $inv->id }}"
                    {{ (int)old('investor_id', $investment->investor_id ?? 0) === $inv->id ? 'selected' : '' }}>
                    {{ $inv->name }}
                </option>
            @endforeach
        </select>
        @error('investor_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">مبلغ الاستثمار <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="amount_paid" class="form-control"
               value="{{ old('amount_paid', $investment->amount_paid ?? '') }}" required>
        @error('amount_paid') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">طريقة الربح <span class="text-danger">*</span></label>
        @php
            $pmode = old('profit_mode', $investment->profit_mode ?? 'fixed_amount');
        @endphp
        <select name="profit_mode" class="form-select" required>
            <option value="fixed_amount" {{ $pmode === 'fixed_amount' ? 'selected' : '' }}>مبلغ ثابت</option>
            <option value="percent" {{ $pmode === 'percent' ? 'selected' : '' }}>نسبة مئوية</option>
        </select>
        @error('profit_mode') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">
            قيمة الربح
            <span class="text-muted small">(مبلغ أو % حسب الاختيار)</span>
        </label>
        <input type="number" step="0.01" min="0" name="profit_value" class="form-control"
               value="{{ old('profit_value', $investment->profit_value ?? '') }}" required>
        @error('profit_value') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">العائد الإجمالي المتوقع</label>
        <input type="number" step="0.01" min="0" name="expected_total_return" class="form-control"
               value="{{ old('expected_total_return', $investment->expected_total_return ?? '') }}">
        <small class="text-muted">
            لو تركته فارغًا سيتم حسابه تلقائيًا من المبلغ + الربح.
        </small>
        @error('expected_total_return') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">تاريخ الدخول</label>
        <input type="date" name="entry_date" class="form-control"
               value="{{ old('entry_date', $investment->entry_date ?? '') }}">
        @error('entry_date') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">الحالة</label>
        @php
            $st = old('status', $investment->status ?? 'active');
        @endphp
        <select name="status" class="form-select">
            <option value="active" {{ $st === 'active' ? 'selected' : '' }}>نشط</option>
            <option value="partially_returned" {{ $st === 'partially_returned' ? 'selected' : '' }}>مسترد جزئياً</option>
            <option value="fully_returned" {{ $st === 'fully_returned' ? 'selected' : '' }}>مسترد بالكامل</option>
            <option value="cancelled" {{ $st === 'cancelled' ? 'selected' : '' }}>ملغي</option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">ملاحظات</label>
        <textarea name="notes" rows="3" class="form-control">{{ old('notes', $investment->notes ?? '') }}</textarea>
        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">
            {{ $buttonText ?? 'حفظ' }}
        </button>
        <a href="{{ route('admin.investments.index') }}" class="btn btn-secondary">
            إلغاء / رجوع
        </a>
    </div>
</div>
