@extends('auth.layout')
@section('title','إنشاء حساب')

@section('auth-body')
  {{-- رسائل السيشن/الأخطاء --}}
  @include('auth.partials.session-status', ['status'=> session('status')])

  <form method="POST" action="{{ route('register') }}" novalidate>
    @csrf

    {{-- الاسم --}}
    <div class="mb-3">
      <label for="name" class="form-label">الاسم</label>
      <input id="name" type="text" name="name"
             class="form-control @error('name') is-invalid @enderror"
             value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="اسمك الكامل">
      @include('auth.partials.input-error', ['messages'=>$errors->get('name')])
    </div>

    {{-- البريد --}}
    <div class="mb-3">
      <label for="email" class="form-label">البريد الإلكتروني</label>
      <input id="email" type="email" name="email"
             class="form-control @error('email') is-invalid @enderror"
             value="{{ old('email') }}" required autocomplete="username" placeholder="you@example.com">
      @include('auth.partials.input-error', ['messages'=>$errors->get('email')])
    </div>

    <div class="mb-3">
  <label for="username" class="form-label">اسم المستخدم</label>
  <input id="username" type="text" name="username"
         class="form-control @error('username') is-invalid @enderror"
         value="{{ old('username') }}" placeholder="مثال: ahmed_salim">
  @include('auth.partials.input-error', ['messages'=>$errors->get('username')])
  <div class="form-text small">اتركه فارغًا لو تحب نولّده تلقائيًا من بريدك.</div>
</div>

    {{-- كلمة المرور --}}
    <div class="mb-3">
      <label for="password" class="form-label">كلمة المرور</label>
      <input id="password" type="password" name="password"
             class="form-control @error('password') is-invalid @enderror"
             required autocomplete="new-password" placeholder="••••••••">
      @include('auth.partials.input-error', ['messages'=>$errors->get('password')])
    </div>

    {{-- تأكيد كلمة المرور --}}
    <div class="mb-3">
      <label for="password_confirmation" class="form-label">تأكيد كلمة المرور</label>
      <input id="password_confirmation" type="password" name="password_confirmation"
             class="form-control @error('password_confirmation') is-invalid @enderror"
             required autocomplete="new-password" placeholder="••••••••">
      @include('auth.partials.input-error', ['messages'=>$errors->get('password_confirmation')])
    </div>

    {{-- الموافقات (GDPR/الشروط/الخصوصية) --}}
    <div class="form-check mb-2">
      <input class="form-check-input @error('accept_gdpr') is-invalid @enderror" type="checkbox"
             value="1" id="accept_gdpr" name="accept_gdpr" {{ old('accept_gdpr') ? 'checked' : '' }} required>
      <label class="form-check-label small" for="accept_gdpr">
        أوافق على معالجة بياناتي وفق القواعد المعمول بها (GDPR).
      </label>
      @include('auth.partials.input-error', ['messages'=>$errors->get('accept_gdpr')])
    </div>

    <div class="form-check mb-3">
      <input class="form-check-input @error('accept_terms') is-invalid @enderror" type="checkbox"
             value="1" id="accept_terms" name="accept_terms" {{ old('accept_terms') ? 'checked' : '' }} required>
      <label class="form-check-label small" for="accept_terms">
        أوافق على <a href="{{ url('/terms') }}" target="_blank" class="text-decoration-none">الشروط</a>
        و <a href="{{ url('/privacy') }}" target="_blank" class="text-decoration-none">سياسة الخصوصية</a>.
      </label>
      @include('auth.partials.input-error', ['messages'=>$errors->get('accept_terms')])
    </div>

    {{-- اشتراك تسويقي اختياري (غير إلزامي) --}}
    <div class="form-check mb-3">
      <input class="form-check-input" type="checkbox" value="1" id="marketing_opt_in" name="marketing_opt_in" {{ old('marketing_opt_in') ? 'checked' : '' }}>
      <label class="form-check-label small" for="marketing_opt_in">
        أوافق على استقبال تحديثات وعروض (اختياري).
      </label>
    </div>

      <div class="d-grid gap-2">
  <button id="registerBtn" class="btn btn-info text-white" type="submit" disabled>
    إنشاء حساب
  </button>
</div>

   <div class="text-center small mt-3">
  لديك حساب؟ <a href="{{ route('login') }}" class="text-decoration-none">تسجيل الدخول</a>
</div>
  </form>
@endsection

@push('scripts')
<script>
  (function(){
    const gdpr   = document.getElementById('accept_gdpr');
    const terms  = document.getElementById('accept_terms');
    const btn    = document.getElementById('registerBtn');

    function toggleBtn(){
      const ok = gdpr?.checked && terms?.checked;
      btn.disabled = !ok;
    }

    // فعّل عند التحميل الأول
    toggleBtn();

    // اربط الأحداث
    gdpr?.addEventListener('change', toggleBtn);
    terms?.addEventListener('change', toggleBtn);
  })();
</script>
@endpush