@extends('frontend.layout.site')

@section('title', $device->title)

@push('head')
<style>
:root { --radius: 16px; }

.device-hero{
  --accent: {{ $accent }};
  color:#fff; border-radius: var(--radius);
  background:
    radial-gradient(1200px 600px at -10% -20%, rgba(255,255,255,.10) 0%, transparent 60%),
    linear-gradient(135deg, var(--accent) 0%, #0f0f11 70%);
  padding: clamp(12px, 3vw, 22px);
  box-shadow: 0 14px 30px rgba(0,0,0,.25);
}

/* responsive two-column hero; stacks on small screens */
.device-hero-grid{
  display:grid; align-items:center; gap: clamp(12px, 3vw, 28px);
  grid-template-columns: minmax(140px, clamp(180px, 28vw, 280px)) 1fr;
}
@media (max-width: 768px){
  .device-hero-grid{ grid-template-columns: 1fr; text-align:center; }
}

/* big, clean phone preview */
.hero-thumb{
  aspect-ratio: 9/12;
  width: 100%;
  height: auto;
  object-fit: contain;
  background:#fff;
  border-radius: 16px;
  box-shadow: 0 12px 30px rgba(0,0,0,.35);
}

/* title + meta chips */
.device-title{
  font-size: clamp(1.25rem, 3.2vw, 2.1rem);
  line-height: 1.2; margin: 0 0 .25rem 0;
}
.meta-chips{
  display:flex; flex-wrap:wrap; gap:8px 10px;
  justify-content:flex-start;
}
@media (max-width: 768px){ .meta-chips{ justify-content:center; } }

.badge-chip{
  background: rgba(255,255,255,.16);
  color:#fff; border:1px solid rgba(255,255,255,.25);
  padding: .45rem .7rem;
  border-radius: 999px;
  font-size: clamp(1rem, 2.4vw, 1.2rem);
  backdrop-filter: blur(3px);
}

/* ===== Specs table ===== */
.specs-wrap{margin-top:18px}
.specs-table{width:100%; border-collapse:separate; border-spacing:0 12px;}
.specs-row{background:#fff;border-radius:14px; overflow:hidden; box-shadow:0 4px 14px rgba(0,0,0,.06)}
.specs-head{
  min-width:150px; font-weight:700; text-transform:uppercase; color:#fff; letter-spacing:.02em;
  background: linear-gradient(90deg, {{ $accent }}, {{ $accent }}CC);
  padding:12px 16px;
}








/* Zebra for spec rows (kv) */
.specs-body .kv {
  display:grid;
  grid-template-columns:220px 1fr;
  gap:12px;
  padding:10px 12px;
  border-bottom:1px dashed #eef2f6;
  border-radius:10px;
}
.specs-body .kv:nth-child(odd){
  background:
    linear-gradient(90deg, {{ $accent }}1a 0 10%, transparent 100%) #f3f7fc;
  border-color:transparent;
}
.specs-body .kv:last-child{ border-bottom:none }
.kv .k{ color:#6b7280; font-weight:600 }
.kv .v{ color:#0f172a }

/* Pills for متاح / غير متاح */
.flag{
  display:inline-flex; align-items:center; gap:6px;
  padding:2px 10px; border-radius:999px; font-weight:700; font-size:.85rem;
  line-height:1.8;
  border:1px solid transparent;
}
.flag-yes{ background:#eaf7ef; color:#15803d; border-color:#c7ead2; }
.flag-no { background:#fdecec; color:#b91c1c; border-color:#f7c6c6; }
.flag .bi{ font-size:1rem; opacity:.9 }

/* Camera card zebra too */
.cam-row{
  display:grid; grid-template-columns:180px 1fr; gap:10px;
  padding:8px 12px; border-bottom:1px dashed #e6ebef; border-radius:10px;
}
.cam-row:nth-child(odd){ background:#f9fbfd; border-color:transparent; }
.cam-row:last-child{ border-bottom:none }

/* Responsiveness */
@media (max-width: 992px){ .specs-body .kv{ grid-template-columns:170px 1fr } }
@media (max-width: 768px){
  .specs-body .kv{ grid-template-columns:1fr }
  .cam-row{ grid-template-columns:1fr }
}



/* Device cards polish */
.dev-card{border:1px solid #e9ecef; border-radius:14px; overflow:hidden; background:#fff; transition:transform .18s ease, box-shadow .18s ease}
.dev-card:hover{transform:translateY(-2px); box-shadow:0 10px 22px rgba(15,23,42,.08)}
.dev-thumb-wrap{position:relative; background:linear-gradient(180deg,#f8fafc,#f1f5f9)}
.dev-thumb-wrap .ratio{--bs-aspect-ratio: 133%;} /* taller preview */
.dev-thumb{object-fit:contain; width:100%; height:100%}
.dev-badge{position:absolute; top:8px; left:8px; background:#0f172a; color:#fff; border-radius:999px; padding:.25rem .5rem; font-size:.72rem; opacity:.95}
.dev-title{font-size:clamp(.95rem, 2.6vw, 1.05rem); line-height:1.25}
.dev-meta{font-size:.8rem; color:#64748b}
.dev-specs .badge{background:#f1f5f9; color:#0f172a; border:1px solid #e2e8f0; font-weight:500}


.device-hero{
  --accent: {{ $accent }};
  background: linear-gradient(120deg,
              color-mix(in srgb, var(--accent) 85%, #000 0%) 0%,
              color-mix(in srgb, var(--accent), #0f0f11 70%) 70%);
  color:#fff; border-radius:var(--radius); padding:14px 16px; position:relative;
  box-shadow:0 10px 30px rgba(0,0,0,.25);
}
.device-hero-grid{
  display:grid; grid-template-columns: 180px 1fr; gap:16px; align-items:center;
}
.hero-thumb{
  width:100%; aspect-ratio:3/5; object-fit:contain; border-radius:14px;
  background:#fff; box-shadow:0 8px 24px rgba(0,0,0,.25);
}
.device-title{ font-size:1.6rem; margin:0 0 .25rem; }
.meta-chips{ display:flex; flex-wrap:wrap; gap:.4rem .5rem; margin-bottom:.6rem; }
.badge-chip{
  background: rgba(255,255,255,.16); color:#fff; padding:6px 10px;
  border-radius:999px; font-size:.82rem; display:inline-flex; align-items:center; gap:.35rem;
  backdrop-filter: blur(3px);
}
.stat-grid{
  display:grid; grid-template-columns: repeat(4, minmax(0,1fr));
  gap:8px; border-top:1px solid rgba(255,255,255,.15); padding-top:10px;
}
.stat{
  background: rgba(0,0,0,.18); border:1px solid rgba(255,255,255,.08);
  border-radius:12px; padding:10px; min-height:70px; display:flex; gap:10px; align-items:center;
}
.stat i{ font-size:1.25rem; opacity:.95 }
.stat .v{ font-weight:700; line-height:1.05; font-size:1.05rem }
.stat .k{ font-size:.75rem; opacity:.85; margin-top:2px }
.hero-actions{
  display:flex; gap:10px; margin-top:10px; flex-wrap:wrap;
  border-top:1px solid rgba(255,255,255,.15); padding-top:10px;
}
.hero-actions a{
  display:flex; align-items:center; gap:.4rem; text-decoration:none; color:#fff;
  padding:6px 10px; border-radius:10px; background:rgba(0,0,0,.2); border:1px solid rgba(255,255,255,.08);
}
.hero-actions a:hover{ background:rgba(0,0,0,.28) }
.hero-actions .pill{ background:#fff; color:#111; }
@media (max-width: 992px){
  .device-hero-grid{ grid-template-columns: 140px 1fr; }
  .stat-grid{ grid-template-columns: repeat(3,1fr); }
  .device-title{ font-size:1.35rem; }
}
@media (max-width: 576px){
  .device-hero{ padding:12px; }
  .device-hero-grid{ grid-template-columns: 1fr; }
  .hero-thumb{ max-width: 280px; margin-inline:auto; }
  .stat-grid{ grid-template-columns: repeat(2,1fr); }
}



/* —— GSMArena-like header ——————————————————————— */
.review-header{position:relative;margin-bottom:14px}
.review-header::after{
  content:""; position:absolute; inset:-30px -30px -40px -30px; z-index:-1;
  background-image:url('{{ $device->image_url ?? '' }}');
  background-size:cover; background-position:center;
  filter: blur(30px) saturate(1.2) brightness(0.8);
}
.article-info-line{position:relative; padding:12px 16px; border-radius:14px 14px 0 0;
  background:linear-gradient(180deg, rgba(0,0,0,.35), rgba(0,0,0,.15)); color:#fff}
.specs-phone-name-title{font-size:1.6rem; font-weight:800; letter-spacing:.2px; margin:0}
.social-share{list-style:none; margin:0; padding:0; display:flex; gap:6px; float:right}
.social-share .share{display:grid; place-items:center; width:34px; height:34px; border-radius:8px;
  background:rgba(255,255,255,.14)}
.social-share .share i{opacity:.95}

.center-stage{display:grid; grid-template-columns:140px 1fr; gap:16px;
  background:linear-gradient(135deg, {{ $accent }} 0%, #0f1a22 65%);
  color:#fff; border-radius:0 0 14px 14px; padding:14px 16px}
.specs-photo-main img{width:140px; height:140px; object-fit:cover; border-radius:12px;
  box-shadow:0 14px 40px rgba(0,0,0,.35); background:#fff}
.specs-spotlight-features{list-style:none; margin:0; padding:0; display:grid;
  grid-template-columns: repeat(7, minmax(120px,1fr)); gap:10px; align-items:stretch}
.specs-spotlight-features > li{background:rgba(255,255,255,.12); border-radius:12px; padding:10px 12px;
  display:flex; flex-direction:column; justify-content:center; min-height:78px}
.specs-brief{grid-column: span 2; background:rgba(255,255,255,.18)}
.specs-brief-accent{display:block; font-size:.95rem; margin-bottom:4px; opacity:.95}
.specs-spotlight-features strong.accent{font-size:1.25rem; line-height:1.1}
.specs-spotlight-features .accent-battery,
.specs-spotlight-features .accent-camera{font-size:1.4rem}
.specs-spotlight-features .help{background:rgba(0,0,0,.18)}
.article-info-meta{display:flex; flex-wrap:wrap; gap:8px; list-style:none; padding:12px 0 0; margin:0}
.article-info-meta a{display:inline-flex; gap:8px; align-items:center;
  background:#fff; color:#0e1b24; padding:8px 12px; border-radius:10px; text-decoration:none; font-weight:600}
.article-info-meta .icon{opacity:.65}

/* Mobile */
@media (max-width: 992px){
  .center-stage{grid-template-columns:110px 1fr}
  .specs-photo-main img{width:110px; height:110px}
  .specs-spotlight-features{grid-template-columns: repeat(3, minmax(100px,1fr))}
  .specs-brief{grid-column: span 3}
}
@media (max-width: 576px){
  .center-stage{grid-template-columns:1fr}
  .specs-photo-main{order:1; margin-bottom:6px}
  .specs-photo-main img{width:140px; height:140px}
  .specs-spotlight-features{grid-template-columns: repeat(2, minmax(120px,1fr))}
  .specs-brief{grid-column: span 2}
}

/* ====== GSMArena-like hero (clean dimensions) ====== */
.gsa-hero{
  position:relative; overflow:hidden; border-radius:18px;
  padding:14px 16px 12px;
  color:#fff;
  z-index:1; /* keep above content nearby, below search if needed */
  background: linear-gradient(135deg, rgba(15,18,22,.85), rgba(6,9,12,.92));
  box-shadow: 0 16px 40px rgba(0,0,0,.28);
}
/* blurred art from device image */
.gsa-hero::before{
  content:""; position:absolute; inset:-30% -10% -30% -10%;
  background-image: var(--gsa-bg);
  background-size: cover; background-position:center;
  filter: blur(38px) saturate(120%) opacity(.35);
  transform: scale(1.2);
  z-index:-2;
}
.gsa-hero::after{
  content:""; position:absolute; inset:0;
  background:
    radial-gradient(60% 80% at 75% 10%, rgba(255,255,255,.10), transparent 60%),
    linear-gradient(135deg, rgba(0,0,0,.40), rgba(0,0,0,.55));
  z-index:-1;
}

/* header */
.gsa-hero__head{display:flex;align-items:center;justify-content:space-between;margin-bottom:6px}
.gsa-hero__title{font-weight:700;letter-spacing:.2px;
  font-size:clamp(1.1rem, .9rem + 1.2vw, 1.6rem);
  text-shadow:0 2px 8px rgba(0,0,0,.25);
}

/* main grid — one system for all tiles */
.gsa-hero__grid{
  display:grid; gap:12px; align-items:stretch;
  grid-template-columns: 170px 1fr 1fr 240px; /* photo | facts | stat | stat (wide) */
}
@media (max-width:1200px){ .gsa-hero__grid{ grid-template-columns: 160px 1fr 1fr; } }
@media (max-width:992px) { .gsa-hero__grid{ grid-template-columns: 150px 1fr; } }
@media (max-width:576px) { .gsa-hero__grid{ grid-template-columns: 1fr; } }

/* photo block */
.gsa-hero__photo{
  margin:0; padding:10px; border-radius:16px;
  background: rgba(255,255,255,.08);
  display:flex; align-items:center; justify-content:center;
}
.gsa-hero__photo img{
  width:100%; height:auto; max-height: clamp(200px, 28vh, 260px);
  aspect-ratio: 2/4; object-fit: contain;
  filter: drop-shadow(0 16px 20px rgba(0,0,0,.45));
}

/* brief facts */
.gsa-hero__facts{
  list-style:none; margin:0; padding:12px; border-radius:16px;
  background: rgba(255,255,255,.08);
  display:flex; flex-direction:column; gap:8px;
  min-height: 120px;
}
.gsa-hero__facts .row{display:flex; align-items:center; gap:8px; line-height:1.1;
  font-size: clamp(.86rem, .8rem + .2vw, .95rem);}
.gsa-ico{opacity:.95}

/* generic tile */
.gsa-tile{
  border-radius:16px; background: rgba(255,255,255,.06);
  min-height: 120px; padding:12px;
  display:flex; align-items:center; justify-content:center; text-align:center;
}
.gsa-tile .big{font-weight:700; font-size:clamp(1rem, .85rem + .9vw, 1.35rem)}
.gsa-tile .sub{font-size:.82rem; opacity:.9}

/* spec “chips” look */
.gsa-chip{flex-direction:column; gap:4px}

/* bottom nav */
.gsa-hero__nav{display:flex;flex-wrap:wrap;gap:8px;margin-top:10px}
.gsa-hero__nav .btn{border-radius:10px;}

/* RTL niceties */
[dir="rtl"] .gsa-hero__grid{direction:rtl}
[dir="rtl"] .gsa-hero__facts .row i{margin-left:6px;margin-right:0}



</style>
@endpush


@section('content')

@php

$fallbackLogo = [
'samsung' => 'https://1000logos.net/wp-content/uploads/2018/09/Samsung-Logo-500x281.png',
'apple' => 'https://1000logos.net/wp-content/uploads/2018/09/Apple-Logo-500x281.png',
'huawei' => 'https://1000logos.net/wp-content/uploads/2018/08/Huawei-Logo-500x281.png',
'nokia' => 'https://1000logos.net/wp-content/uploads/2017/03/Nokia-Logo-500x281.png',
'sony' => 'https://1000logos.net/wp-content/uploads/2021/05/Sony-logo-500x281.png',
'lg' => 'https://1000logos.net/wp-content/uploads/2017/03/LG-Logo-500x281.png',
'htc' => 'https://1000logos.net/wp-content/uploads/2021/05/HTC-logo-500x281.png',
'motorola' => 'https://1000logos.net/wp-content/uploads/2018/09/Motorola-Logo-500x281.png',
'lenovo' => 'https://1000logos.net/wp-content/uploads/2017/12/Lenovo-logo-500x281.png',

'xiaomi' => 'https://1000logos.net/wp-content/uploads/2021/08/Xiaomi-logo-500x281.png',
'google' => 'https://1000logos.net/wp-content/uploads/2018/09/Google-Logo-500x281.png',
'honor' => 'https://1000logos.net/wp-content/uploads/2023/07/Honor-Logo-500x281.png',
'oppo' => 'https://1000logos.net/wp-content/uploads/2018/09/OPPO-Logo-500x281.png',
'realme' => 'https://1000logos.net/wp-content/uploads/2018/09/Realme-Logo-500x281.png',
'oneplus' => 'https://1000logos.net/wp-content/uploads/2022/11/OnePlus-Logo-500x281.png',
// 'nothing' => 'https://1000logos.net/wp-content/uploads/2022/03/Nothing-Logo.png',
'vivo' => 'https://1000logos.net/wp-content/uploads/2022/02/Vivo-Logo-500x281.png',
'meizu' => 'https://1000logos.net/wp-content/uploads/2020/02/Meizu-Logo-500x281.png',

'asus' => 'https://1000logos.net/wp-content/uploads/2016/10/Asus-Logo-500x281.png',
'alcatel' => 'https://1000logos.net/wp-content/uploads/2020/05/Alcatel-Logo-500x281.png',
'zte' => 'https://1000logos.net/wp-content/uploads/2018/08/ZTE-Logo-500x281.png',
'microsoft'=> 'https://1000logos.net/wp-content/uploads/2018/09/Microsoft-Logo-500x281.png',
// 'umidigi' => 'https://1000logos.net/wp-content/uploads/2020/07/Umidigi-Logo.png',
// 'coolpad' => 'https://1000logos.net/wp-content/uploads/2017/05/Coolpad-Logo.png',
// 'oscal' => 'https://1000logos.net/wp-content/uploads/2023/03/Oscal-Logo.png',
'sharp' => 'https://1000logos.net/wp-content/uploads/2021/05/Sharp-logo-500x300.png',
'micromax' => 'https://1000logos.net/wp-content/uploads/2021/05/Micromax-logo-500x300.png',

'infinix' => 'https://1000logos.net/wp-content/uploads/2018/09/Infinix-Logo-500x281.png',
'ulefone' => 'https://1000logos.net/wp-content/uploads/2018/09/Ulefone-Logo-500x281.png',
'tecno' => 'https://1000logos.net/wp-content/uploads/2018/09/Tecno-Mobile-Logo-500x281.png',
'doogee' => 'https://1000logos.net/wp-content/uploads/2020/04/Doogee-Logo-500x313.png',
'blackview'=> 'https://1000logos.net/wp-content/uploads/2018/09/Blackview-Logo-500x281.png',
'cubot' => 'https://1000logos.net/wp-content/uploads/2018/09/Cubot-Logo-500x281.png',
'oukitel' => 'https://1000logos.net/wp-content/uploads/2018/09/Oukitel-Logo-500x281.png',
'itel' => 'https://1000logos.net/wp-content/uploads/2018/09/Itel-Logo-500x281.png',
'tcl' => 'https://1000logos.net/wp-content/uploads/2020/08/TCL-Logo-500x281.png',
];

$brandsList = [
'samsung','apple','huawei','nokia','sony','lg','htc','motorola','lenovo',
'xiaomi','google','honor','oppo','realme','oneplus',
// 'nothing',
'vivo','meizu',
'asus','alcatel','zte','microsoft',
// 'umidigi','coolpad','oscal',
'sharp','micromax',
'infinix','ulefone','tecno','doogee','blackview','cubot','oukitel','itel','tcl'
];

function brand_logo_src($slug){
$local = public_path("frontend/assets/img/brands/{$slug}.png");
if (file_exists($local)) {
return asset("public/frontend/assets/img/brands/{$slug}.png");
}
// صورة افتراضية صغيرة رمادية (ضعها أنت مثلًا _placeholder.png)
return asset('public/frontend/assets/img/brands/_placeholder.png');
}

// حوّل لاسم+سلَج لروابط نظيفة
$brands = collect($brandsList)->map(function($slug) use ($fallbackLogo) {
return [
'slug' => $slug,
'name' => strtoupper($slug),
'logo' => $fallbackLogo[$slug] ?? asset('public/frontend/assets/img/brands/_placeholder.png'),
];
})->all();


// helpers inside specSections()
$flag = function ($v) {
    $ok   = (bool)$v;
    $txt  = $ok ? 'متاح' : 'غير متاح';
    $icon = $ok ? 'bi-check-circle' : 'bi-x-circle';
    $cls  = $ok ? 'flag-yes' : 'flag-no';
    return "<span class=\"flag $cls\"><i class=\"bi $icon\"></i>$txt</span>";
};
$R = fn($label, $value, $raw=false) => $raw ? [$label, (string)$value, 'raw'] : [$label, (string)$value];

@endphp

<div class="container my-3 row g-3">

  {{-- HERO --}}
  {{-- HERO --}}
      <section class="col-lg-9 z-1">

{{-- HERO --}}



@include('frontend.partials.device-hero', ['device'=>$device, 'accent'=>$accent, 'hero'   => $hero])




      @include('frontend.partials.buy-amazon', ['device'=>$device])

  {{-- SPECS --}}
  <div class="specs-wrap">
    <table class="specs-table">
      <tbody>
        @foreach($sections as $title => $rows)
          <tr class="specs-row">
            <td class="specs-head">{{ $title }}</td>
            <td class="specs-body">
            @foreach($rows as $r)
  <div class="kv">
    <div class="k">{{ $r[0] }}</div>
    <div class="v">
      @php $isRaw = is_array($r) && isset($r[2]) && $r[2] === 'raw'; @endphp
      {!! $isRaw ? $r[1] : e($r[1]) !!}
    </div>
  </div>
@endforeach

            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  @if(!empty($similar))
  <div class="mt-4">
    <div class="card">
      <div class="card-header bg-light">
        <h5 class="mb-0">أجهزة مشابهة</h5>
      </div>
      <div class="card-body">
        <div class="row g-3">
          @foreach($similar as $s)
            <div class="col-6 col-md-4 col-xl-3">
              <article class="dev-card h-100">
                <a href="{{ $s['url'] }}" class="text-decoration-none text-dark">
                  <div class="dev-thumb-wrap">
                    <div class="ratio ratio-3x4">
                      <img src="{{ $s['img'] }}"
                           class="dev-thumb" alt="{{ $s['name'] }}" loading="lazy"
                           onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}'">
                    </div>

                    @if(!empty($s['brand'])) <span class="dev-badge brand">{{ $s['brand'] }}</span> @endif
                    @if(!empty($s['fiveg'])) <span class="dev-badge fiveg">5G</span> @endif
                    @if(!empty($s['year']))  <span class="dev-badge yearx">{{ $s['year'] }}</span> @endif
                  </div>
                </a>

                <div class="p-2">
                  <a href="{{ $s['url'] }}" class="text-decoration-none text-dark">
                    <h3 class="dev-title clamp-1 mb-1">{{ $s['name'] }}</h3>
                  </a>
                  @if(!empty($s['brand']))
                    <div class="dev-meta small text-muted">{{ $s['brand'] }}</div>
                  @endif
                </div>
              </article>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endif


  {{-- ================= COMMENTS ================= --}}
<div id="comments" class="mt-4">
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h5 class="mb-0">التعليقات</h5>
      <div class="small text-muted">
        @if($ratingCount)
          <span class="me-2">التقييم:</span>
          <span aria-label="average rating">
            @for($i=1;$i<=5;$i++)
              <i class="bi {{ $i <= floor($ratingAvg) ? 'bi-star-fill' : ($i-0.5 <= $ratingAvg ? 'bi-star-half' : 'bi-star') }}"></i>
            @endfor
            <span class="ms-1">{{ $ratingAvg }}/5 ({{ $ratingCount }})</span>
          </span>
        @endif
      </div>
    </div>

    <div class="card-body">

      {{-- Flash --}}
      @if(session('ok'))
        <div class="alert alert-success small">{{ session('ok') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger small">
          <ul class="mb-0">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
          </ul>
        </div>
      @endif

      {{-- Create comment form --}}
      <form method="post" action="{{ route('devices.comments.store',$device) }}" class="mb-4" id="comment-form">
        @csrf
        <input type="hidden" name="parent_id" id="comment-parent-id">

        {{-- honeypot (hidden) --}}
        <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off">

        <div class="row g-2 align-items-center">
          <div class="col-12 col-md-9">
            <label class="form-label small">اكتب تعليقك</label>
            <textarea name="body" class="form-control" rows="3" required>{{ old('body') }}</textarea>
          </div>

          <div class="col-6 col-md-3">
            <label class="form-label small">التقييم</label>
            <select name="rating" class="form-select">
              <option value="">بدون</option>
              @for($i=5;$i>=1;$i--)
                <option value="{{ $i }}" @selected(old('rating')==$i)>{{ $i }} / 5</option>
              @endfor
            </select>
          </div>

          @guest
          <div class="col-6 col-md-3">
            <label class="form-label small">الاسم</label>
            <input name="guest_name" class="form-control" value="{{ old('guest_name') }}" placeholder="اسمك">
          </div>
          <div class="col-6 col-md-3">
            <label class="form-label small">البريد</label>
            <input type="email" name="guest_email" class="form-control" value="{{ old('guest_email') }}" placeholder="example@mail.com">
          </div>
          @endguest

          <div class="col-12">
            <button class="btn btn-info text-white">إرسال</button>
            <button class="btn btn-outline-secondary d-none" id="cancel-reply" type="button">إلغاء الرد</button>
          </div>
        </div>
      </form>

      {{-- List --}}
      @if($comments->count())
        <div class="vstack gap-3">
          @foreach($comments as $c)
            <div class="border rounded p-3">
              <div class="d-flex justify-content-between align-items-start">
                <div>
                  <div class="fw-semibold">{{ $c->user?->name ?? $c->guest_name ?? 'مستخدم' }}</div>
                  <div class="text-muted small">{{ $c->created_at->diffForHumans() }}</div>
                </div>
                <div class="small">
                  @if($c->rating)
                    @for($i=1;$i<=5;$i++)
                      <i class="bi {{ $i <= $c->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                    @endfor
                  @endif
                </div>
              </div>
              <div class="mt-2">{!! nl2br(e($c->body)) !!}</div>

              <div class="mt-2 d-flex gap-2">
                <button class="btn btn-sm btn-outline-secondary reply-btn" data-id="{{ $c->id }}">رد</button>
                @auth
                  {{-- Example: show delete for admins; wire policy later --}}
                  @can('delete',$c)
                  <form method="post" action="{{ route('devices.comments.destroy',$c) }}" onsubmit="return confirm('حذف التعليق؟')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">حذف</button>
                  </form>
                  @endcan
                @endauth
              </div>

              {{-- Replies --}}
              @if($c->replies->count())
                <div class="mt-3 ps-3 border-start">
                  @foreach($c->replies as $r)
                    <div class="mb-3">
                      <div class="d-flex justify-content-between">
                        <div class="fw-semibold">{{ $r->user?->name ?? $r->guest_name ?? 'مستخدم' }}</div>
                        <div class="text-muted small">{{ $r->created_at->diffForHumans() }}</div>
                      </div>
                      <div class="small">{!! nl2br(e($r->body)) !!}</div>
                    </div>
                  @endforeach
                </div>
              @endif
            </div>
          @endforeach
        </div>

        <nav class="mt-3">
          {{ $comments->appends(request()->except('cpage'))->onEachSide(1)->links('pagination::bootstrap-5') }}
        </nav>
      @else
        <div class="text-muted">لا توجد تعليقات بعد — كن أول من يضيف تعليقًا.</div>
      @endif

    </div>
  </div>
</div>

      </section>

       {{-- العمود الصغير (كما اتفقنا سابقًا) --}}
    <aside class="col-lg-3">
        {{-- البحث --}}
        <div class="card mb-3"  style="border-color: #e9ecef">
            <div class="card-body">
                <h6 class="card-title mb-3">ابحث</h6>
                <form action="{{ url('/search') }}" method="get">
                    <div class="position-relative">
                        <i class="bi bi-search search-icon"></i>
                        {{-- <input name="q" class="form-control search-input" placeholder="ابحث عن جهاز…"> --}}
                        <input id="homeSearch" type="search" class="form-control" placeholder="ابحث عن هاتف…"
                            data-adv-modal="#advancedSearch" />
                    </div>
                </form>
            </div>
        </div>
        <div class="card mb-3 phone-finder-compact" style="border-color: #e9ecef">
            <div class="card-header">
                <div class="title"><i class="bi bi-filter-circle"></i><span>PHONE FINDER</span></div>
            </div>

            {{-- https://twseela.com/gsmcompare/devices?q=&brand%5B%5D=Samsung --}}
            <div class="card-body">
                <div class="brands-grid justify-items-center" style="justify-items: center">
                    @foreach($brands as $b)
                    {{-- <a href="{{ url('/brands/'.$b['slug']) }}" class="brand-tile" title="{{ $b['name'] }}"> --}}
                        <a href="{{ url('/devices?q=&brand%5B%5D='.$b['slug']) }}" class="brand-tile"
                            title="{{ $b['name'] }}">
                            <img src="{{ $b['logo'] }}" alt="{{ $b['name'] }}" loading="lazy"
                                referrerpolicy="no-referrer">

                        </a>
                        @endforeach
                </div>
            </div>


            <div class="card-footer d-flex justify-content-between align-items-center">
                <a href="{{ url('/brands') }}"><i class="bi bi-grid-3x3-gap"></i> ALL BRANDS</a>
                <a href="{{ url('/news?type=rumors') }}"><i class="bi bi-broadcast"></i> RUMOR MILL</a>
            </div>
        </div>
        {{-- أحدث الأجهزة --}}
        {{-- أحدث الأجهزة (شبكة كروت) --}}
        <div class="card border-gray-400 mb-3" style="border-color: #e9ecef">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="card-title mb-0">
                        <i class="bi bi-stars text-warning me-1"></i> أحدث الأجهزة
                    </h5>
                    <a href="{{ url('/devices?sort=newest') }}" class="small link-info text-decoration-none">عرض
                        الكل</a>
                </div>

                <div class="row g-3 row-cols-2 row-cols-sm-2 row-cols-lg-2">
                    @foreach($newest as $d)
                    <div class="col">
                        <a href="{{ $d['url'] }}" class="text-decoration-none text-dark">
                            <div class="card h-100 position-relative q-card">
                                <span class="badge bg-info position-absolute top-0 start-0 m-2">{{ $d['badge'] }}</span>
                                <div class="p-3 d-grid" style="place-items:center;height:150px">
                                    <img src="{{ $d['img'] }}" alt="{{ $d['name'] }}" class="img-fluid"
                                        style="max-height:130px;object-fit:contain">
                                </div>
                                <div class="card-body pt-0">
                                    <div class="fw-semibold small text-truncate">{{ $d['name'] }}</div>
                                    @if(!empty($d['brand']))
                                    <div class="text-muted small">{{ $d['brand'] }}</div>
                                    @endif
                                </div>
                            </div>
                        </a>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- إعلان --}}
        {{-- <div class="card text-center text-muted p-5 mb-3">مساحة إعلانية 300×250</div> --}}
        <div class="card mb-3">
            <div class="card-body p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.sidebar'),
                'style' => 'display:block;min-height:250px;min-width:300px;margin:auto',
                'format' => 'rectangle'
                ])
            </div>
        </div>



        {{-- الأكثر بحثًا --}}
        <div class="card mb-3"  style="border-color: #e9ecef">
            <div class="card-body">
                <h6 class="card-title mb-3">الأكثر بحثًا</h6>

                <div class="row row-cols-2 row-cols-sm-2 row-cols-md-2 row-cols-xl-2 g-3">
                    @forelse($mostSearched as $d)
                    <div class="col">
                        <a href="{{ $d['url'] }}" class="dev-card d-block text-decoration-none">
                            <div class="dev-thumb-wrap ratio ratio-3x4">
                                <img src="{{ $d['img'] ?? asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}"
                                    alt="{{ $d['name'] }}" class="dev-thumb">

                                {{-- intentionally no badge here --}}
                            </div>
                            <div class="p-2">
                                <h3 class="dev-title clamp-1">{{ $d['name'] }}</h3>
                                @if(!empty($d['brand']))
                                <div class="dev-meta small text-muted">{{ $d['brand'] }}</div>
                                @endif
                            </div>
                        </a>
                    </div>
                    @empty
                    <div class="col-12 text-muted small">لا توجد بيانات بعد</div>
                    @endforelse
                </div>

            </div>
        </div>


    </aside>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const form = document.getElementById('comment-form');
  const parentInput = document.getElementById('comment-parent-id');
  const cancelBtn = document.getElementById('cancel-reply');

  document.querySelectorAll('.reply-btn').forEach(btn=>{
    btn.addEventListener('click', e=>{
      const id = e.currentTarget.dataset.id;
      parentInput.value = id;
      cancelBtn.classList.remove('d-none');
      // scroll to form & focus
      form.scrollIntoView({behavior:'smooth', block:'center'});
      form.querySelector('textarea[name="body"]').focus();
    });
  });

  cancelBtn?.addEventListener('click', ()=>{
    parentInput.value = '';
    cancelBtn.classList.add('d-none');
  });
});
</script>
@endpush
