@php
    /** @var \App\Models\User|null $driver */
    $profile = isset($driver) ? $driver->driverProfile : null;
@endphp

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">الاسم الكامل</label>
        <input type="text"
               name="name"
               class="form-control @error('name') is-invalid @enderror"
               value="{{ old('name', $driver->name ?? '') }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">اسم المستخدم</label>
        <input type="text"
               name="username"
               class="form-control @error('username') is-invalid @enderror"
               value="{{ old('username', $driver->username ?? '') }}">
        @error('username')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-6">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email"
               name="email"
               class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $driver->email ?? '') }}">
        @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label class="form-label">رقم الموبايل</label>
        <input type="text"
               name="phone"
               class="form-control @error('phone') is-invalid @enderror"
               value="{{ old('phone', $driver->phone ?? '') }}">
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
        @if(isset($driver))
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

<h5 class="mb-3">بيانات المركبة</h5>

<div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">نوع المركبة</label>
        <input type="text"
               name="vehicle_type"
               class="form-control @error('vehicle_type') is-invalid @enderror"
               value="{{ old('vehicle_type', $profile->vehicle_type ?? 'موتوسيكل') }}">
        @error('vehicle_type')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">رقم اللوحة</label>
        <input type="text"
               name="plate_number"
               class="form-control @error('plate_number') is-invalid @enderror"
               value="{{ old('plate_number', $profile->plate_number ?? '0') }}">
        @error('plate_number')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">منطقة العمل</label>
        <input type="text"
               name="area"
               class="form-control @error('area') is-invalid @enderror"
               value="{{ old('area', $profile->area ?? 'حدائق الأهرام') }}">
        @error('area')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label class="form-label d-block">صورة السائق</label>

    @if($profile && $profile->photo_url)
        <div class="mb-2">
            <img src="{{ $profile->photo_url }}"
                 alt="صورة السائق"
                 class="img-thumbnail"
                 style="max-height: 120px;">
        </div>
    @endif

    <input type="file"
           name="avatar"
           class="form-control @error('avatar') is-invalid @enderror"
           accept="image/*">
    @error('avatar')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    <div class="form-text">
        يُسمح بصور (jpg, jpeg, png, webp) بحد أقصى 2 ميجابايت.
    </div>
</div>

<div class="form-check mb-3">
    <input class="form-check-input"
           type="checkbox"
           id="is_active"
           name="is_active"
           value="1"
           {{ old('is_active', $profile->is_active ?? 1) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">
        حساب نشط
    </label>
</div>
