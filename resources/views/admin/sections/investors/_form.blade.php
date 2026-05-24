{{-- يُستخدم في create و edit --}}
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">الاسم <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name', $investor->name ?? '') }}" required>
        @error('name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">الهاتف</label>
        <input type="text" name="phone" class="form-control"
               value="{{ old('phone', $investor->phone ?? '') }}">
        @error('phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email', $investor->email ?? '') }}">
        @error('email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">الرقم القومي / جواز السفر</label>
        <input type="text" name="national_id" class="form-control"
               value="{{ old('national_id', $investor->national_id ?? '') }}">
        @error('national_id') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">العنوان</label>
        <input type="text" name="address" class="form-control"
               value="{{ old('address', $investor->address ?? '') }}">
        @error('address') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">الحالة</label>
        <select name="status" class="form-select">
            @php
                $statusValue = old('status', $investor->status ?? 'active');
            @endphp
            <option value="active" {{ $statusValue === 'active' ? 'selected' : '' }}>نشط</option>
            <option value="inactive" {{ $statusValue === 'inactive' ? 'selected' : '' }}>متوقف</option>
            <option value="closed" {{ $statusValue === 'closed' ? 'selected' : '' }}>مغلق</option>
        </select>
        @error('status') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12">
        <label class="form-label">ملاحظات</label>
        <textarea name="notes" class="form-control" rows="3">{{ old('notes', $investor->notes ?? '') }}</textarea>
        @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">
            {{ $buttonText ?? 'حفظ' }}
        </button>
        <a href="{{ route('admin.investors.index') }}" class="btn btn-secondary">
            رجوع
        </a>
    </div>
</div>
