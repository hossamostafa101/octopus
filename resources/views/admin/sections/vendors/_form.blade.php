@php
    /** @var \App\Models\VendorProfile|null $vendor */
    $user = isset($vendor) ? $vendor->user : null;
@endphp

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">اسم صاحب النشاط</label>
        <input type="text"
               name="user_name"
               class="form-control @error('user_name') is-invalid @enderror"
               value="{{ old('user_name', $user->name ?? '') }}">
        @error('user_name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">اسم النشاط / المحل</label>
        <input type="text"
               name="vendor_name"
               class="form-control @error('vendor_name') is-invalid @enderror"
               value="{{ old('vendor_name', $vendor->business_name ?? $user->title ?? '') }}">
        @error('vendor_name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">اسم المستخدم (لتسجيل الدخول)</label>
        <input type="text"
               name="username"
               class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $user->username ?? '') }}">
        @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $user->email ?? '') }}">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">رقم الموبايل</label>
        <input type="text"
               name="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $user->phone ?? '') }}">
        @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">كلمة المرور</label>
        <input type="password"
               name="password"
               class="form-control @error('password') is-invalid @enderror">
        @if(isset($vendor))
            <div class="form-text">اتركه فارغًا إذا لم ترغب في تغيير كلمة المرور.</div>
        @endif
        @error('password')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">تأكيد كلمة المرور</label>
        <input type="password"
               name="password_confirmation"
               class="form-control">
    </div>
</div>

<hr class="my-3">

<h5 class="mb-3">بيانات الموقع</h5>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">عنوان الالتقاط</label>
        <input type="text"
               name="pickup_address"
               class="form-control @error('pickup_address') is-invalid @enderror"
               value="{{ old('pickup_address', $vendor->pickup_address ?? '') }}">
        @error('pickup_address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">البوابة</label>
        <input type="text"
               name="gate"
               class="form-control @error('gate') is-invalid @enderror"
               value="{{ old('gate', $vendor->gate ?? '') }}">
        @error('gate')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label class="form-label">حرف المنطقة</label>
        <select name="region_letter"
                class="form-select @error('region_letter') is-invalid @enderror">
            <option value="">— غير محدد —</option>
            @foreach($regionLetters as $letter)
                <option value="{{ $letter }}"
                    {{ old('region_letter', $vendor->region_letter ?? '') == $letter ? 'selected' : '' }}>
                    {{ $letter }}
                </option>
            @endforeach
        </select>
        @error('region_letter')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <label class="form-label">رقم العمارة</label>
        <input type="text"
               name="building_number"
               class="form-control @error('building_number') is-invalid @enderror"
               value="{{ old('building_number', $vendor->building_number ?? '') }}">
        @error('building_number')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-9">
        <label class="form-label">ملاحظات</label>
        <textarea name="notes"
                  rows="2"
                  class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $vendor->notes ?? '') }}</textarea>
        @error('notes')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label d-block">لوجو النشاط</label>

    @if(isset($vendor) && $vendor->logo_url)
        <div class="mb-2">
            <img src="{{ $vendor->logo_url }}"
                 alt="لوجو النشاط"
                 class="img-thumbnail"
                 style="max-height: 120px;">
        </div>
    @endif

    <input type="file"
           name="logo"
           class="form-control @error('logo') is-invalid @enderror"
           accept="image/*">
    @error('logo')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">
        يُسمح بصور (jpg, jpeg, png, webp) بحد أقصى 2 ميجابايت.
    </div>
</div>