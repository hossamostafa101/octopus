
@push('head')
<style>
  /* ===== Social icons (glass + glow) ===== */
.q-soc{
  --soc-bg: rgba(255,255,255,.06);
  --soc-shadow: rgba(13,202,240,.25);
  width: 36px; height: 36px; border-radius: 999px;
  display: grid; place-items: center;
  border: 1px solid rgba(255,255,255,.22);
  background: var(--soc-bg); color:#fff;
  backdrop-filter: blur(6px);
  box-shadow: 0 2px 10px rgba(0,0,0,.15);
  transition: transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
}
.q-soc:hover{ transform: translateY(-2px); box-shadow: 0 10px 24px var(--soc-shadow); border-color: rgba(255,255,255,.35); }
.q-soc i{ font-size: 1rem; line-height: 1; }

/* Brand colors */
.q-soc[data-net="fb"]{ --soc-bg: rgba(24,119,242,.12); --soc-shadow: rgba(24,119,242,.35); }
.q-soc[data-net="x"] { --soc-bg: rgba(255,255,255,.06); --soc-shadow: rgba(255,255,255,.25); }
.q-soc[data-net="ig"]{
  --soc-bg: radial-gradient(circle at 30% 30%, rgba(255,255,255,.18) 0 28%, transparent 30%) ,
            linear-gradient(135deg, #f56040, #f77737, #fcaf45, #bc2a8d);
  --soc-shadow: rgba(252,175,69,.35);
}
.q-soc[data-net="yt"]{ --soc-bg: rgba(255,0,0,.12); --soc-shadow: rgba(255,0,0,.35); }
.q-soc[data-net="tg"]{ --soc-bg: rgba(0,136,204,.14); --soc-shadow: rgba(0,136,204,.35); }

/* ===== Quick nav pills (were bottom row) — stay visible always ===== */
.q-quick-wrap{
  display:flex; align-items:center; gap:.4rem; margin-inline-start:.5rem;
  overflow:auto; overscroll-behavior: contain; padding-block:.15rem;
}
.q-quick{
  --grad: linear-gradient(90deg,#0dcaf0,#6f42c1);
  border-radius: 999px; padding:.25rem .65rem; font-weight:700; font-size:.85rem;
  color:#fff; text-decoration:none; white-space:nowrap;
  background: var(--grad);
  box-shadow: 0 6px 16px rgba(13,202,240,.22);
  transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
}
.q-quick:hover{ transform: translateY(-1px); box-shadow:0 10px 22px rgba(13,202,240,.28); }

/* light/outline variant (لروابط ثانوية) */
.q-quick--outline{
  background: transparent; color:#fff; border:1px solid rgba(255,255,255,.35);
  box-shadow:none;
}
.q-quick--outline:hover{ background: rgba(255,255,255,.08); }

/* تخفيف إزدحام على الشاشات الصغيرة: تقلّص الأيقونات قليلاً */
@media (max-width: 575.98px){
  .q-soc{ width:32px;height:32px }
  .q-quick{ font-size:.8rem; padding:.2rem .55rem; }
}

/* اختياري: إخفاء شريط التمرير */
.q-quick-wrap::-webkit-scrollbar{ height:8px }
.q-quick-wrap::-webkit-scrollbar-thumb{ background:#495057; border-radius:6px }


/* ===== HERO (قارنلي) — Neon/Glass ===== */
.q-hero{
  position:relative; overflow:hidden; border-radius:1.25rem;
  color:#fff; padding:2.2rem 1.4rem;
  background: radial-gradient(1200px 520px at 80% -20%, rgba(13,202,240,.22), transparent 60%),
             radial-gradient(1000px 480px at -20% 120%, rgba(132,94,247,.18), transparent 65%),
             linear-gradient(180deg, #2a2e35, #211f2c 55%, #1a1b22);
  border:1px solid rgba(255,255,255,.08);
  box-shadow:0 30px 60px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.04);
}

/* طبقات زخرفية */
.q-hero::before{
  content:""; position:absolute; inset:-20% -10% -10% -10%;
  background:
    radial-gradient(600px 220px at 15% 15%, rgba(240,101,149,.25), transparent 60%),
    radial-gradient(480px 220px at 85% 65%, rgba(13,202,240,.25), transparent 60%),
    conic-gradient(from 220deg at 50% 50%, rgba(255,255,255,.05) 0 25%, transparent 0 100%);
  filter: blur(20px);
  z-index:0;
}
.q-hero::after{
  content:""; position:absolute; inset:0; pointer-events:none; z-index:1;
  background:
    radial-gradient(circle at 30% 30%, rgba(255,255,255,.06) 0 2px, transparent 3px) 0 0/22px 22px repeat,
    radial-gradient(circle at 70% 60%, rgba(255,255,255,.05) 0 2px, transparent 3px) 0 0/28px 28px repeat;
  opacity:.35;
  animation: qStar 18s linear infinite;
}
@keyframes qStar{ to{ transform: translateY(-12px); } }

/* موجة/شريط نيون */
.q-ribbon{
  position:absolute; inset-inline:6%; top:56%; height:12px; border-radius:999px; z-index:0;
  background: linear-gradient(90deg, transparent, rgba(13,202,240,.75), rgba(132,94,247,.85), rgba(240,101,149,.7), transparent);
  filter: blur(1px);
}

/* محتوى الهيرو */
.q-hero .hero-inner{ position:relative; z-index:2; }
.q-hero .title{ font-weight:900; font-size:clamp(1.6rem, 2.4vw + 1rem, 2.4rem); line-height:1.15; margin:0; }
.q-hero .title .grad{ background:linear-gradient(90deg,#0dcaf0,#845ef7 55%,#f06595); -webkit-background-clip:text; background-clip:text; color:transparent; }
.q-hero .lead{ color:#c7ccd1; }

/* زر CTA */
.q-hero .cta{
  --grad: linear-gradient(90deg,#0dcaf0,#6f42c1);
  display:inline-flex; align-items:center; gap:.35rem;
  background:var(--grad); color:#fff; border:none;
  padding:.55rem .85rem; border-radius:.9rem; font-weight:800; box-shadow:0 12px 26px rgba(13,202,240,.25);
}
.q-hero .cta .dot{ width:8px; height:8px; border-radius:999px; background:#fff; opacity:.9; }

/* سلايدر الميزانية */
.q-budget{
  background:rgba(0,0,0,.25); border:1px solid rgba(255,255,255,.12); border-radius:1rem;
  padding:.75rem; backdrop-filter: blur(6px);
}
.q-budget .label{ color:#cdd3d9; font-weight:700; }
.q-budget .pill{
  background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18);
  color:#fff; font-weight:800; padding:.35rem .7rem; border-radius:.75rem; white-space:nowrap;
}
.q-budget input[type=range]{ width:100%; appearance:none; height:10px; background:transparent; }
.q-budget input[type=range]::-webkit-slider-runnable-track{
  height:10px; border-radius:999px; background:linear-gradient(90deg,#0dcaf0,#6f42c1);
  opacity:.8; box-shadow: inset 0 0 0 1px rgba(255,255,255,.18);
}
.q-budget input[type=range]::-webkit-slider-thumb{
  appearance:none; margin-top:-6px; width:22px; height:22px; border-radius:999px;
  background:#fff; border:2px solid #0dcaf0; box-shadow:0 0 0 6px rgba(13,202,240,.25);
}
.q-budget input[type=range]::-moz-range-track{ height:10px; border-radius:999px; background:linear-gradient(90deg,#0dcaf0,#6f42c1); }
.q-budget input[type=range]::-moz-range-thumb{
  width:22px;height:22px;border-radius:999px;background:#fff;border:2px solid #0dcaf0; box-shadow:0 0 0 6px rgba(13,202,240,.25);
}

/* شرائح سريعة */
.q-chips{ display:flex; flex-wrap:wrap; gap:.4rem; }
.q-chip{
  border:1px solid rgba(255,255,255,.2); color:#e9ecef; padding:.25rem .6rem; border-radius:999px; font-weight:700;
  text-decoration:none; background:rgba(255,255,255,.06);
}
.q-chip:hover{ color:#fff; background:rgba(255,255,255,.12); }

/* عمود العروض */
.q-deals{
  background:rgba(0,0,0,.28); border:1px solid rgba(255,255,255,.12); border-radius:1rem;
  padding:.6rem; backdrop-filter: blur(6px);
}
.q-deals .deal{ display:flex; gap:.55rem; align-items:center; padding:.3rem; border-radius:.6rem; }
.q-deals .deal + .deal{ margin-top:.2rem; }
.q-deals img{ width:44px;height:44px;object-fit:contain;background:#fff;border-radius:.5rem; border:1px solid #eef0f2; }
.q-deals .name{ font-weight:700; line-height:1.1; color:#f8f9fa; }
.q-deals .price{ color:#fff; font-weight:900; }
.q-deals .old{ color:#adb5bd; text-decoration: line-through; font-weight:700; }

/* توزيع الأعمدة */

</style>
@endpush


<section class="q-hero">
  <!-- هيدر زجاجي داخل الهيرو -->
  <div class="q-hero-header">
    <div class="container">
      <div class="d-flex align-items-center gap-2">

        <!-- Menu -->
        <button class="btn btn-link text-white p-0 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="فتح القائمة">
          <i class="bi bi-list" style="font-size:1.6rem"></i>
        </button>

        <!-- Logo -->
        <a href="{{ url('/') }}" class="d-flex align-items-center text-decoration-none text-white">
          <img src="{{ asset('public/frontend/assets/img/qarenly/logod.png') }}" alt="قارنلي" class="me-2" style="height:48px;width:auto">
          {{-- <strong class="fs-5">{{ __('messages.site_name') }}</strong> --}}
        </a>

        <!-- Quick pills -->
       <div class="q-quick-wrap d-none d-lg-flex">
    <a href="{{ url('/devices') }}" class="q-quick">{{ __('messages.devices') }}</a>
    <a href="{{ url('/reviews') }}" class="q-quick q-quick--outline">{{ __('messages.reviews') }}</a>
    <a href="{{ url('/news') }}" class="q-quick q-quick--outline">{{ __('messages.news') }}</a>
</div>


        <!-- Search -->
        <form class="d-none d-lg-flex ms-auto flex-grow-1"
              onsubmit="window.location.href='{{ url('/devices') }}?q='+encodeURIComponent(document.getElementById('topSearch').value);return false;">
          <div class="search-wrap" style="width: -webkit-fill-available;">
            <i class="bi bi-search search-icon"></i>
            <input id="topSearch" autocomplete="off" class="form-control search-input q-search-dark" placeholder="ابحث عن جهاز أو براند…">
            <div id="topSuggest" class="search-suggest dropdown-menu w-100 mt-1"></div>
          </div>
        </form>

        <!-- Actions -->
        {{-- <nav class="ms-2 d-none d-md-flex align-items-center gap-1">
          <a href="{{ url('/compare') }}" class="btn btn-outline-light btn-sm position-relative">
            مقارنة
            <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-info">2</span>
          </a>
          <a href="{{ url('/favorites') }}" class="btn btn-outline-light btn-sm">المفضلة</a>
          <a href="{{ url('/login') }}" class="btn btn-outline-light btn-sm">دخول</a>
        </nav> --}}

        <!-- Social -->
        <div class="d-none d-lg-flex align-items-center gap-2 ms-2 w-auto">
          <a class="q-soc" data-net="fb" href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          <a class="q-soc" data-net="x"  href="#" aria-label="X / Twitter"><i class="bi bi-twitter-x"></i></a>
          <a class="q-soc" data-net="ig" href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
          <a class="q-soc" data-net="yt" href="#" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
          <a class="q-soc" data-net="tg" href="#" aria-label="Telegram"><i class="bi bi-telegram"></i></a>
        </div>

        <div class="dropdown ms-2">
  <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
    {{ app()->getLocale() === 'ar' ? 'العربية' : (app()->getLocale() === 'fr' ? 'Français' : 'English') }}
  </button>
  {{-- <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item" href="{{ route('lang.switch','ar') }}">{{ __('messages.lang.ar') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('lang.switch','en') }}">{{ __('messages.lang.en') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('lang.switch','fr') }}">{{ __('messages.lang.fr') }}</a></li>
  </ul> --}}
</div>


        {{-- ===== Actions: Login/Register OR User menu ===== --}}
{{-- <div class="d-flex align-items-center gap-2 ms-auto mx-2"> --}}
  {{-- @guest --}}
    {{-- <a href="{{ route('login') }}" class="btn btn-sm btn-outline-light"> --}}
      {{-- <i class="bi bi-box-arrow-in-right"></i> تسجيل الدخول --}}
    {{-- </a> --}}
    {{-- @if (Route::has('register')) --}}
      {{-- <a href="{{ route('register') }}" class="btn btn-sm btn-info text-white"> --}}
        {{-- <i class="bi bi-person-plus"></i> إنشاء حساب --}}
      {{-- </a> --}}
    {{-- @endif --}}
  {{-- @endguest --}}

  {{-- @auth --}}
    {{-- <div class="dropdown"> --}}
      {{-- <a class="d-flex align-items-center text-decoration-none text-light" href="#" data-bs-toggle="dropdown" aria-expanded="false"> --}}
        {{-- <img src="{{ Auth::user()->avatar_url ?? asset('public/frontend/assets/img/qarenly/avatar-placeholder.png') }}"
             {{-- class="rounded-circle me-2 avatar-24" alt="avatar"> --}} 
        {{-- <span class="small">{{ \Illuminate\Support\Str::limit(Auth::user()->name, 14) }}</span> --}}
        {{-- <i class="bi bi-caret-down-fill ms-1 small"></i> --}}
      {{-- </a> --}}
      {{-- <ul class="dropdown-menu dropdown-menu-end"> --}}
        {{-- <li><a class="dropdown-item" href="{{ url('/dashboard') }}"><i class="bi bi-speedometer2 me-1"></i> لوحة التحكم</a></li> --}}
        {{-- <li><a class="dropdown-item" href="{{ url('/profile') }}"><i class="bi bi-person me-1"></i> الملف الشخصي</a></li> --}}
        {{-- <li><hr class="dropdown-divider"></li> --}}
        {{-- <li> --}}
          {{-- <form method="POST" action="{{ route('logout') }}"> --}}
            {{-- @csrf --}}
            {{-- <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i> تسجيل الخروج</button> --}}
          {{-- </form> --}}
        {{-- </li> --}}
      {{-- </ul> --}}
    {{-- </div> --}}
  {{-- @endauth --}}
{{-- </div> --}}

      </div>
    </div>
  </div>

  @if (Route::currentRouteNamed('home'))
  {{-- كود الـ HERO --}}

  <!-- جسم الهيرو (نفس السابق) -->
  <span class="q-ribbon"></span>
  <div class="hero-inner">
    <div class="container">
      <div class="row g-3 align-items-center">
        <form class="ms-auto flex-grow-1 d-lg-none w-100 mt-8"
          onsubmit="window.location.href='{{ url('/devices') }}?q='+encodeURIComponent(document.getElementById('topSearch').value);return false;">
          <div class="search-wrap">
            <i class="bi bi-search search-icon"></i>
            <input id="topSearch" autocomplete="off" class="form-control search-input q-search-dark" placeholder="ابحث عن جهاز أو براند…">
            <div id="topSuggest" class="search-suggest dropdown-menu w-100 mt-1"></div>
          </div>
        </form>
        <div class="col-lg-9">
           <h1 class="title mb-4 mt-4">
              {{ __('messages.hero_title_before') }} <span class="grad">{{ __('messages.hero_title_highlight') }}</span> {{ __('messages.hero_title_after') }}
            </h1>
          <p class="lead mb-3">{{ __('messages.hero_lead') }}</p>

          <div class="q-budget mb-3">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="label">{{ __('messages.budget') }}</span>
                <span id="budgetPill" class="pill">
                  {!! __('messages.budget_less_than', ['amount' => '<span id="budgetNum">400</span>']) !!}
                </span>
              </div>
              <input id="budgetRange" type="range" min="100" max="2000" step="25" value="400"
                     aria-label="{{ __('messages.budget_aria') }}">
              <div class="mt-2 d-flex gap-2">
                <a href="{{ url('/devices') }}" class="btn btn-outline-light fw-bold">{{ __('messages.show_devices') }}</a>
              </div>
            </div>

          <div class="row g-2">
           <div class="col-12 col-md-8 q-chips mb-2">
                <a class="q-chip" href="{{ url('/devices?battery_min=5000') }}">{{ __('messages.chip.battery_5000') }}</a>
                <a class="q-chip" href="{{ url('/devices?price_to=300') }}">{{ __('messages.chip.under_300') }}</a>
                <a class="q-chip" href="{{ url('/devices?ram_min=4') }}">{{ __('messages.chip.ram_gt_4') }}</a>
                <a class="q-chip" href="{{ url('/devices?charging_speed=67') }}">{{ __('messages.chip.charge_gt_67') }}</a>
              </div>

          <div class="col-12 col-md-4 q-chips mb-2">
            <a class="q-chip" href="#" data-adv-modal="#advancedSearch">{{ __('messages.chip.search_by_specs') }}</a>
          </div>
          </div>
        </div>

        {{-- <div class="col-lg-3">
          <div class="q-deals">
            <div class="d-flex align-items-center justify-content-between mb-2">
              <div class="fw-bold">{{ __('messages.deals_today') }}</div>
              <a href="{{ url('/deals') }}" class="btn btn-sm btn-outline-light">{{ __('messages.more') }}</a>
            </div>

            <a href="#" class="deal text-decoration-none">
              <img src="{{ asset('public/frontend/assets/img/qarenly/phones/j.jpg') }}" alt="">
              <div class="flex-grow-1">
                <div class="name small">vivo iQOO 15</div>
                <div class="d-flex gap-2 align-items-baseline">
                  <span class="price">$693</span> <span class="old small">$729</span>
                </div>
              </div>
            </a>

            <a href="#" class="deal text-decoration-none">
              <img src="{{ asset('public/frontend/assets/img/qarenly/phones/e.jpg') }}" alt="">
              <div class="flex-grow-1">
                <div class="name small">vivo X300 Pro</div>
                <div class="d-flex gap-2 align-items-baseline">
                  <span class="price">$937</span> <span class="old small">$1,009</span>
                </div>
              </div>
            </a>
          </div>
        </div> --}}

        <div class="col-lg-3">
  <div class="q-deals">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <div class="fw-bold">{{ __('messages.deals_today') }}</div>
      {{-- <a href="{{ url('/deals') }}" class="btn btn-sm btn-outline-light">{{ __('messages.more') }}</a> --}}
    </div>

    @forelse($deals as $deal)
      <a href="{{ $deal['url'] }}" class="deal text-decoration-none">
        <img src="{{ $deal['img'] }}" alt="{{ $deal['name'] }}"
             onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}'">
        <div class="flex-grow-1">
          <div class="name small clamp-1">{{ $deal['name'] }}</div>
          @if($deal['price'])
            <div class="d-flex gap-2 align-items-baseline">
              <span class="price">{{ $deal['curr']==='USD' ? '$' : $deal['curr'].' ' }}{{ $deal['price'] }}</span>
              @if(!empty($deal['old']) && (float)$deal['old'] > (float)$deal['price'])
                <span class="old small">{{ $deal['curr']==='USD' ? '$' : $deal['curr'].' ' }}{{ $deal['old'] }}</span>
              @endif
            </div>
          @endif
        </div>
      </a>
    @empty
      <div class="text-white-50 small">لا توجد عروض الآن</div>
    @endforelse
  </div>
</div>


      </div>
    </div>
  </div>

@endif

  @includeIf('frontend.partials.mobile_offcanvas')
</section>



@push('scripts')
<script>
/* تصغير الهيدر أثناء التمرير */
document.addEventListener('scroll', ()=>{
  const hdr = document.querySelector('.q-hero-header');
  if(!hdr) return;
  hdr.classList.toggle('is-compact', window.scrollY > 10);
}, {passive:true});

/* سلايدر الميزانية */
document.addEventListener('DOMContentLoaded', ()=>{
  const r=document.getElementById('budgetRange'), num=document.getElementById('budgetNum'), link=document.getElementById('budgetLink');
  function upd(){ const v=parseInt(r.value||'400',10); num.textContent=v.toLocaleString('en-US'); link.href="{{ url('/devices') }}?price_to="+v; }
  r?.addEventListener('input', upd); upd();
});

/* بحث الاقتراحات (نفس منطقك السابق) */
(function(){
  const ENDPOINT = "{{ route('search.suggest') }}";
  const inp  = document.getElementById('topSearch');
  const menu = document.getElementById('topSuggest');
  if(!inp || !menu) return;

  let hideTimer=null, t;
  const deb = (fn,ms=200)=>{ clearTimeout(t); t=setTimeout(fn,ms); };

  function deviceRow(it){
    return `<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-url="${it.url}">
              <img class="ss-thumb" src="${it.img}" alt=""><span class="flex-grow-1">${it.name}${it.brand?`<small class="text-muted d-block">${it.brand}${it.chip?' • '+it.chip:''}</small>`:''}</span>
            </button>`;
  }
  function brandRow(it){
    const logo = it.logo?`<img class="ss-thumb" src="${it.logo}" alt="">`:`<i class="bi bi-grid-3x3-gap"></i>`;
    return `<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-url="${it.url}">${logo}<span>${it.name}</span></button>`;
  }
  function render(q,data){
    const parts=[];
    parts.push(`<div class="ss-head"><span class="q-badge">${q||'...'}</span>
      <div class="ms-auto d-flex gap-1">
        <button type="button" class="btn btn-sm btn-outline-secondary ss-go">بحث</button>
        <a class="btn btn-sm btn-outline-secondary" href="{{ url('/devices') }}?q=${encodeURIComponent(q)}">الكل</a>
      </div></div>`);
    if(data.devices?.length){ parts.push(`<div class="section-title">الأجهزة</div>${data.devices.map(deviceRow).join('')}`); }
    if(data.brands?.length){ parts.push(`<div class="section-title">البراندات</div>${data.brands.map(brandRow).join('')}`); }
    if(!data.devices?.length && !data.brands?.length){ parts.push(`<div class="p-3 text-center text-muted small">لا توجد نتائج</div>`); }
    menu.innerHTML=parts.join(''); menu.classList.add('show');
  }

  async function fetchAndShow(){
    const q = inp.value.trim(); if(!q){ menu.classList.remove('show'); return; }
    menu.innerHTML = `<div class="ss-head"><span class="q-badge">${q}</span></div><div class="p-3 text-center text-muted small">جارٍ البحث…</div>`;
    menu.classList.add('show');
    try{
      const res=await fetch(ENDPOINT+"?q="+encodeURIComponent(q),{headers:{'X-Requested-With':'XMLHttpRequest'}});
      if(!res.ok) throw new Error('http');
      render(q, await res.json());
    }catch(e){
      menu.innerHTML = `<div class="p-3 text-danger small">تعذّر جلب النتائج</div>`;
    }
  }

  inp.addEventListener('input', ()=>deb(fetchAndShow,200));
  inp.addEventListener('focus', ()=>deb(fetchAndShow,0));
  inp.addEventListener('blur', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
  menu.addEventListener('mouseenter', ()=>clearTimeout(hideTimer));
  menu.addEventListener('mouseleave', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
  menu.addEventListener('mousedown', e=>{
    const it=e.target.closest('.dropdown-item'); if(it){ e.preventDefault(); location.href=it.dataset.url; }
    if(e.target.closest('.ss-go')){ e.preventDefault(); location.href=`{{ url('/devices') }}?q=${encodeURIComponent(inp.value.trim())}`; }
  });
})();
</script>
@endpush
