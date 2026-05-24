@extends('admin.layout.admin_app')
@section('title','تعديل مستخدم')

@section('content')
<div class="card">
  <div class="card-body">
    <h5 class="card-title mb-3">تعديل: {{ $user->name }}</h5>

    @if($errors->any())
      <div class="alert alert-danger small">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

<form method="post" action="{{ route('admin.user.update', ['id' => $user->id]) }}">
      @csrf @method('PUT')

      <div class="row g-2">
        <div class="col-md-6">
          <label class="form-label">الاسم</label>
          <input name="name" class="form-control" required value="{{ old('name',$user->name) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">اسم المستخدم (اختياري)</label>
          <input name="username" class="form-control" value="{{ old('username',$user->username) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">البريد</label>
          <input type="email" name="email" class="form-control" required value="{{ old('email',$user->email) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">الهاتف</label>
          <input name="phone" class="form-control" value="{{ old('phone',$user->phone) }}">
        </div>
        <div class="col-md-6">
          <label class="form-label">كلمة المرور الجديدة (اختياري)</label>
          <input type="password" name="password" class="form-control">
          <div class="form-text small">اتركها فارغة إن لم ترغب في التغيير.</div>
        </div>
      </div>

      <div>
        <label class="form-label">الأدوار</label>
        <select name="roles[]" class="form-select" multiple size="6">
          @foreach($roles as $id => $name)
            <option value="{{ $id }}" {{ in_array($id,$userRoleIds) ? 'selected' : '' }}>{{ $name }}</option>
          @endforeach
        </select>
      </div>

      <div class="d-flex gap-2">
        <button class="btn btn-info text-white">تحديث</button>
        <a href="{{ route('admin.user.index') }}" class="btn btn-outline-secondary">رجوع</a>
      </div>
    </form>
  </div>
</div>
@endsection
