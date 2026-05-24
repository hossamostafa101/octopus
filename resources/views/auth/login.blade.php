@extends('auth.layout')

@section('auth-body')

  {{-- Session Status --}}
  @include('auth.partials.session-status', ['status'=> session('status')])

  <form method="POST" action="{{ route('login') }}" novalidate>
    @csrf

    {{-- Email --}}
    <div class="mb-3">
      <label for="email" class="form-label">البريد الإلكتروني</label>
      <input id="email" type="email" name="email"
             class="form-control @error('email') is-invalid @enderror"
             value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@example.com">
      @include('auth.partials.input-error', ['messages'=>$errors->get('email')])
    </div>

    {{-- Password --}}
    <div class="mb-2">
      <div class="d-flex justify-content-between align-items-center">
        <label for="password" class="form-label mb-0">كلمة المرور</label>
        @if (Route::has('password.request'))
          <a class="small text-decoration-none" href="{{ route('password.request') }}">نسيت كلمة المرور؟</a>
        @endif
      </div>
      <div class="input-group">
        <input id="password" type="password" name="password"
               class="form-control @error('password') is-invalid @enderror"
               required autocomplete="current-password" placeholder="••••••••">
        <button class="btn btn-outline-secondary" type="button" onclick="togglePass()">
          <i class="bi bi-eye"></i>
        </button>
      </div>
      @include('auth.partials.input-error', ['messages'=>$errors->get('password')])
    </div>

    {{-- Remember --}}
    <div class="form-check my-2">
      <input class="form-check-input" type="checkbox" value="1" id="remember_me" name="remember"
             {{ old('remember') ? 'checked' : '' }}>
      <label class="form-check-label small" for="remember_me">تذكرني</label>
    </div>

    {{-- Submit --}}
    <div class="d-grid gap-2 mt-3">
      <button class="btn btn-info text-white" type="submit">تسجيل الدخول</button>
    </div>

    {{-- Link to register --}}
    @if (Route::has('register'))
    <div class="text-center small mt-3">
      ليس لديك حساب؟ <a href="{{ route('register') }}" class="text-decoration-none">إنشاء حساب</a>
    </div>
    @endif
  </form>

  @push('scripts')
  <script>
    function togglePass(){
      const i = document.getElementById('password');
      i.type = (i.type === 'password') ? 'text' : 'password';
    }
  </script>
  @endpush

@endsection
