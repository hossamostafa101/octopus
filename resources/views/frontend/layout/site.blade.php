<!doctype html>
{{-- <html lang="ar" dir="rtl"> --}}
{{-- <html lang="{{ app()->getLocale() }}" dir="{{ $dir ?? 'rtl' }}"> --}}

<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','قارنلي')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
  <!-- Cairo font (variable & static weights) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

{{-- @if(config('services.adsense.client'))
  <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client={{ config('services.adsense.client') }}" crossorigin="anonymous"></script>
@endif --}}

  {{-- @include('frontend.partials.meta', ['model' => $device ?? $article ?? $news ?? $review ?? null]) --}}

  {{-- @stack('head') --}}
  <style>
    /* ===== Global typography (Cairo) ===== */
:root{
  --font-sans: "Cairo", system-ui, -apple-system, "Segoe UI", Roboto,
               "Helvetica Neue", Arial, "Noto Sans Arabic",
               "Apple Color Emoji", "Segoe UI Emoji", "Noto Color Emoji",
               sans-serif;

  /* Make Bootstrap use Cairo everywhere */
  --bs-body-font-family: var(--font-sans);
}

/* Base */
html{ -webkit-text-size-adjust:100%; }
body{
  font-family: var(--font-sans);
  line-height: 1.65;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* Headings / emphasis */
h1,h2,h3,h4,h5,h6,.h1,.h2,.h3,.h4,.h5,.h6{ 
  font-weight: 700; 
  line-height: 1.25;
}
strong,b,.fw-semibold{ font-weight: 600; }
small,.small{ font-weight: 500; }

/* Buttons / nav feel bolder with Cairo */
.btn, .nav-link{ font-weight: 700; }

/* Align digits for prices/spec tables */
.price, .table, .badge, .dev-specs .badge, .dev-actions, .pagination {
  font-variant-numeric: tabular-nums;
}

/* Optional: slightly tighter for big displays */
.display-1,.display-2,.display-3{ letter-spacing: .1px; }

.container,
.container-fluid,
.container-xxl,
.container-xl,
.container-lg,
.container-md,
.container-sm {
  --cui-gutter-x: 1.5rem;
  --cui-gutter-y: 0;
  width: 100%;
  padding-right: calc(var(--cui-gutter-x) * 0.5);
  padding-left: calc(var(--cui-gutter-x) * 0.5);
  margin-right: auto;
  margin-left: auto;
}

@media (min-width: 576px) {
  .container-sm, .container {
    max-width: 540px;
  }
}
@media (min-width: 768px) {
  .container-md, .container-sm, .container {
    max-width: 720px;
  }
}
@media (min-width: 992px) {
  .container-lg, .container-md, .container-sm, .container {
    max-width: 960px;
  }
}
@media (min-width: 1200px) {
  .container-xl, .container-lg, .container-md, .container-sm, .container {
    max-width: 1200px !important;
  }
}
@media (min-width: 1400px) {
  .container-xxl, .container-xl, .container-lg, .container-md, .container-sm, .container {
    max-width: 1320px;
  }
}

.avatar-24{width:24px;height:24px;object-fit:cover}


.gdpr-banner{z-index:999999 !important}





    .sticky-shadow {
      box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
    }

    .logo-badge {
      width: 40px;
      height: 40px;
      border: 1px solid rgba(0, 0, 0, .08);
      background: rgba(13, 202, 240, .12);
      display: grid;
      place-items: center;
      border-radius: .5rem;
    }

    .search-input {
      border: 1px solid #e9ecef;
      height: 40px;
      border-radius: .5rem;
      padding-inline: .75rem 2.0rem;
    }

    .search-input:focus {
      outline: none;
      border-color: #0dcaf0;
      box-shadow: 0 0 0 .15rem rgba(13, 202, 240, .25);
    }

    .search-icon {
      position: absolute;
      inset-inline-start: .5rem;
      inset-block-start: 50%;
      transform: translateY(-50%);
      color: #6c757d;
    }

    .ratio-thumb {
      background: #f1f3f5;
      border-radius: .5rem;
    }

    /* الزر العائم */
    .fab-qarinli {
      position: fixed;
      inset-inline-start: 16px;
      inset-block-end: 16px;
      z-index: 1050;
      border-radius: 999px;
      padding: .85rem 1.1rem;
      font-weight: 700;
      box-shadow: 0 8px 24px rgba(13, 202, 240, .35);
    }

    /* Compact Phone Finder */
    /* Phone Finder بشعارات مضغوطة */
    .phone-finder-compact .card-header {
      background: #d57916;
      color: #fff;
      padding: .35rem .6rem;
    }

    .phone-finder-compact .card-body {
      padding: .6rem;
    }

    .phone-finder-compact .card-footer {
      padding: .35rem .6rem
    }

    .phone-finder-compact .card-footer a {
      color: #6c757d;
      text-decoration: none !important;
      font-size: .8rem;
      display: inline-flex;
      align-items: center;
      gap: .3rem;
    }

    /* شبكة الشعارات */
    /* Phone Finder logos — COZY (بديل) */
    .phone-finder-compact .brands-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      justify-items: center
      /* أقل من 6 */
      gap: .2rem;
      /* فراغ متوسط */
    }

    @media (max-width: 991.98px) {
      .phone-finder-compact .brands-grid {
        grid-template-columns: repeat(4, 1fr);
      }
    }

    @media (max-width: 575.98px) {
      .phone-finder-compact .brands-grid {
        grid-template-columns: repeat(3, 1fr);
      }
    }

    .phone-finder-compact .brand-tile {
      padding: .15rem;
    }

    .phone-finder-compact .brand-tile img {
      height: 26px;
      object-fit: contain;
    }





/* Deals */
.card .fw-bold.price-red{color:#d81f26}

/* عمود إعلان ثالث */
.ad-col-sticky{ position: sticky; top: 80px; } /* عدّل top حسب ارتفاع الهيدر */
.ad-box{ border:1px solid #e9ecef; border-radius:.5rem; }
.ad-box + .ad-box{ margin-top: .75rem; }        /* مسافة بين وحدات الإعلان */




/* Container grid like the screenshot (2 columns on md+) */
  .aps-filters-inputs{
    display:grid;
    grid-template-columns: 1fr;
    gap:.5rem;
  }
  @media (min-width:768px){
    .aps-filters-inputs{ grid-template-columns: 1fr 1fr; }
  }
  .aps-filters-inputs > li{
    position:relative;
    margin:0;
  }

  /* Bar look */
  .aps-select-label{ position:relative; width:100%; }
  .aps-select-box{
    width:100%;
    background:#f8fafc;           /* subtle light background */
    border:1px solid #e5e7eb;
    border-radius:12px;
    padding:.55rem 2rem .55rem .75rem;
    font-weight:700;
    color:#6b7280;                 /* grey like placeholder */
    line-height:1.35;
  }
  .aps-select-label::after{
    content:"▾";                   /* caret */
    position:absolute; right:12px; top:50%;
    transform:translateY(-50%);
    opacity:.45; font-size:12px; pointer-events:none;
  }
  /* Optional: the faint "drag dots" feel on the left like the screenshot */
  .aps-filters-inputs > li::before{
    content:"⋮⋮";
    position:absolute; left:10px; top:50%;
    transform:translateY(-50%);
    opacity:.25; font-size:12px;
  }

  /* Focus */
  .aps-select-box:focus{
    border-color:#22b8cf; background:#fff; outline:0;
    box-shadow:0 0 0 .12rem rgba(34,184,207,.2);
  }







    /* الكارت الرئيسي للقسم */
  .section-card{border:1px solid #e9ecef;border-radius:16px;overflow:hidden;background:#fff;transition:box-shadow .18s,border-color .18s,transform .18s}
  .section-card:hover{box-shadow:0 14px 30px rgba(0,0,0,.06);border-color:#dde3e8;transform:translateY(-1px)}
  .section-head{display:flex;align-items:center;justify-content:space-between;gap:.75rem;padding:12px 16px;border-bottom:1px solid #eef2f6;background:linear-gradient(180deg,#fafbfc,#fff)}
  .head-left{display:flex;align-items:center;gap:.5rem}
  .icon-pill{width:34px;height:34px;display:grid;place-items:center;border-radius:999px;background:#e8f7fb;border:1px solid #d8eef4;color:#0aa0b5;font-size:16px}
  .section-title{margin:0;font-weight:700;font-size:1.05rem}
  .section-body{padding:16px}

  /* كروت المقالات */
  .card-article{border:1px solid #e9ecef;border-radius:14px;overflow:hidden;transition:transform .15s,box-shadow .15s,border-color .15s}
  .card-article:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(0,0,0,.06);border-color:#dde3e8}
  .ratio-16x9{position:relative;padding-top:56.25%}
  .ratio-16x9>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .art-badge{position:absolute;top:.5rem;inset-inline-start:.5rem;background:#ffffffcc;backdrop-filter:saturate(180%) blur(6px);border:1px solid #e9ecef;border-radius:999px;padding:.25rem .5rem;font-size:.75rem}
  .art-title{color:#111;text-decoration:none}
  .art-title:hover{color:#0ea5b7}
  .clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .art-meta{font-size:.85rem;color:#6c757d}


.card-neo{border:1px solid #e9ecef;border-radius:14px;overflow:hidden;transition:transform .15s,box-shadow .15s,border-color .15s}
  .card-neo:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(0,0,0,.06);border-color:#dde3e8}
  .ratio-16x9{position:relative;padding-top:56.25%}
  .ratio-16x9>img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .badge-soft{background:#ffffffcc;backdrop-filter:saturate(180%) blur(6px);border:1px solid #e9ecef;border-radius:999px;padding:.25rem .5rem;font-size:.75rem}

  .title-link{color:#111;text-decoration:none}
  .title-link:hover{color:#0ea5b7}
  .clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .clamp-3{display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient-vertical;overflow:hidden}

  .meta{font-size:.85rem;color:#6c757d}
  .soft-sep{height:1px;background-image:linear-gradient(to left,transparent,#eef2f6,transparent)}




   .deal-card{border:1px solid #e9ecef;border-radius:14px;overflow:hidden;display:flex;flex-direction:column;transition:transform .15s,box-shadow .15s,border-color .15s}
  .deal-card:hover{transform:translateY(-2px);box-shadow:0 12px 28px rgba(0,0,0,.06);border-color:#dde3e8}
  .deal-thumb{position:relative}
  .deal-thumb .ratio{--bs-aspect-ratio: 75%} /* 4:3 */
  .deal-thumb img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}
  .deal-badge-discount{
    position:absolute; top:.5rem; inset-inline-start:.5rem;
    background:#d81f26; color:#fff; font-weight:700; font-size:.8rem;
    padding:.25rem .5rem; border-radius:999px
  }
  .vendor-pill{
    position:absolute; top:.5rem; inset-inline-end:.5rem;
    background:#ffffffcc; backdrop-filter:saturate(180%) blur(6px);
    border:1px solid #e9ecef; border-radius:999px; padding:.15rem .5rem; font-size:.75rem; color:#444
  }
  .deal-title{color:#111;text-decoration:none}
  .deal-title:hover{color:#0ea5b7}
  .clamp-2{display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
  .deal-meta{font-size:.85rem;color:#6c757d}
  .price-wrap{display:flex;flex-direction:column;align-items:flex-end}
  .price-new{color:#d81f26;font-weight:800}
  .price-old{color:#6c757d}
  .price-old s{opacity:.7}



    /* ===== Compare Page ===== */
    /* ===== Compare: تحسينات شكل ===== */
    .sticky-shadow {
      box-shadow: 0 2px 10px rgba(0, 0, 0, .06);
    }

    .compare-toolbar {
      position: sticky;
      top: 0;
      z-index: 20;
      background: #fff;
      border-bottom: 1px solid #e9ecef;
    }

    .compare-toolbar .device-card {
      border: 1px solid #e9ecef;
      border-radius: .75rem;
      padding: .6rem .7rem;
      min-width: 240px;
    }

    .compare-toolbar .device-card img {
      width: 54px;
      height: 54px;
      object-fit: cover;
      border-radius: .5rem
    }

    .compare-toolbar .device-card .meta {
      font-size: .8rem;
      color: #6c757d
    }

    .compare-wrap {
      position: relative;
      overflow: auto
    }

    .compare-wrap.scroll-left:before,
    .compare-wrap.scroll-right:after {
      content: "";
      position: absolute;
      top: 0;
      width: 24px;
      height: 100%;
      pointer-events: none;
      z-index: 5;
    }

    .compare-wrap.scroll-left:before {
      left: 0;
      background: linear-gradient(90deg, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
    }

    .compare-wrap.scroll-right:after {
      right: 0;
      background: linear-gradient(270deg, rgba(255, 255, 255, 1), rgba(255, 255, 255, 0));
    }

    .compare-table {
      min-width: 900px;
    }

    .compare-table th,
    .compare-table td {
      vertical-align: top;
      font-size: .92rem;
    }

    .compare-table tbody tr:nth-child(even) td.value {
      background: #fcfcfd;
    }

    /* زيبرا خفيف */

    .compare-spec {
      position: sticky;
      inset-inline-start: 0;
      background: #fff;
      z-index: 3;
      min-width: 230px;
      border-inline-end: 1px solid #e9ecef;
    }

    .compare-group {
      background: #f8f9fa;
      position: sticky;
      top: 0;
      z-index: 4;
    }

    .compare-group .group-title {
      display: flex;
      align-items: center;
      gap: .5rem;
      font-weight: 700;
    }

    .diff-row td.value {
      background: rgba(13, 202, 240, .08) !important;
    }

    /* تمييز اختلافات */
    .equal-row td.value {
      opacity: .6;
    }

    .group-toggle {
      border: none;
      background: transparent;
      padding: .1rem .25rem;
      color: #6c757d;
    }

    .group-toggle:focus {
      outline: none;
    }

    @media (max-width: 991.98px) {
      .compare-spec {
        min-width: 180px;
      }

      .compare-toolbar .device-card {
        min-width: 210px;
      }
    }

    /* الميجا منيو تصير بعرض الشاشة على الموبايل */
    @media (max-width: 991.98px) {
      .mega-menu {
        width: 100% !important;
        max-height: 60vh;
        overflow: auto;
      }
    }

    /* إزالة أندرلاين في روابط الأوفكانفس */
    .offcanvas .list-group-item-action {
      text-decoration: none;
    }

    /* Footer (Dark) */
    .footer-dark {
      background: #111;
      color: #adb5bd
    }

    .footer-dark a {
      color: #ced4da;
      text-decoration: none
    }

    .footer-dark a:hover {
      color: #0dcaf0
    }

    .footer-brand-badge {
      width: 40px;
      height: 40px;
      border: 1px solid rgba(255, 255, 255, .15);
      background: rgba(255, 255, 255, .06);
      display: grid;
      place-items: center;
      border-radius: .5rem;
    }

    .footer-divider {
      border-color: rgba(255, 255, 255, .08) !important
    }

    .footer-title {
      color: #fff;
      font-weight: 700;
      font-size: .95rem;
      margin-bottom: .6rem
    }

    .footer-mini {
      background: #0c0c0c;
      color: #868e96
    }

    .news-input {
      background: #0f0f0f;
      border-color: #222;
      color: #fff
    }

    .news-input::placeholder {
      color: #6c757d
    }

    /* روح خفيفة للموقع */
    .card {
      transition: transform .18s ease, box-shadow .18s ease;
    }

    .card:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 24px rgba(0, 0, 0, .06);
    }

    a.link-info,
    .nav-link {
      transition: color .15s ease;
    }

    .btn,
    .badge {
      transition: all .15s ease;
    }

    /* زر عائم Pulse */
    @keyframes pulseQ {
      0% {
        box-shadow: 0 0 0 0 rgba(13, 202, 240, .42)
      }

      70% {
        box-shadow: 0 0 0 12px rgba(13, 202, 240, 0)
      }

      100% {
        box-shadow: 0 0 0 0 rgba(13, 202, 240, 0)
      }
    }

    .fab-qarinli {
      animation: pulseQ 2.2s infinite;
    }

    /* صور الموبايلات: كلاس موحّد */
    .phone-img {
      width: 64px;
      height: 64px;
      object-fit: cover;
      border-radius: .5rem;
    }

    @media (max-width: 575.98px) {
      .phone-img {
        width: 80px;
        height: 80px;
        object-fit: contain;
      }

      /* أكبر + contain على الموبايل */
    }

    /* صور هويرو للأجهزة (مثلاً في المقارنة/صفحة الجهاز) */
    .phone-hero {
      width: 90px;
      height: 90px;
      object-fit: cover;
      border-radius: .5rem;
    }

    @media (max-width: 575.98px) {
      .phone-hero {
        width: 110px;
        height: 110px;
        object-fit: contain;
      }
    }

    /* دروب ليست الاقتراحات */
    /* Search dropdown like GSMArena */
    .search-wrap {
      position: relative
    }

    .search-suggest {
      display: block;
      visibility: hidden;
      opacity: 0;
      transform: translateY(-6px);
      transition: .15s;
      z-index: 2000;
      border: 1px solid #dee2e6;
      background: #fff;
      max-height: 70vh;
      overflow: auto;
      border-radius: .5rem
    }

    .search-suggest.show {
      visibility: visible;
      opacity: 1;
      transform: none
    }

    .search-suggest .ss-head {
      background: #f1f3f5;
      border-bottom: 1px solid #e9ecef;
      display: flex;
      align-items: center;
      gap: .5rem;
      padding: .35rem .5rem
    }

    .search-suggest .ss-head .q-badge {
      padding: .15rem .45rem;
      border-radius: .35rem;
      background: #e9ecef;
      font-weight: 700
    }

    .search-suggest .section-title {
      padding: .35rem .75rem;
      color: #6c757d;
      font-size: .75rem;
      font-weight: 700;
      letter-spacing: .02em
    }

    .search-suggest .dropdown-item {
      padding: .45rem .75rem
    }

    .search-suggest .ss-thumb {
      width: 38px;
      height: 38px;
      object-fit: contain;
      border-radius: .35rem;
      background: #f8f9fa;
      border: 1px solid #f1f3f5
    }

    .search-suggest .ss-more {
      color: #dc3545;
      text-transform: uppercase;
      font-weight: 800;
      font-size: .8rem;
      text-decoration: none
    }

    .search-suggest .ss-footer {
      padding: .5rem .75rem;
      border-top: 1px solid #f1f3f5;
      background: #fff
    }








    /* ====== Most Compared: جماليات الـ VS ====== */
    .compare-tile {
      position: relative;
      border-radius: .85rem;
      padding: .9rem;
      background: #fff;
      overflow: hidden;
      transition: transform .15s ease, box-shadow .15s ease;
      border: 1px solid #e9ecef;
    }

    .compare-tile:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 24px rgba(0, 0, 0, .06);
    }

    /* حدّ جراديانت أنيق */
    .compare-tile.gradient {
      border: none;
    }

    .compare-tile.gradient::before {
      content: "";
      position: absolute;
      inset: 0;
      padding: 1px;
      border-radius: .95rem;
      background: linear-gradient(135deg, #0dcaf0, #845ef7 45%, #f06595 75%, #ffa94d);
      -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
    }

    /* مسرح الصور و خط فاصل خلف الـVS */
    .vs-stage {
      position: relative;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: .5rem;
    }

    .vs-stage .vs-line {
      position: absolute;
      inset-inline: 12%;
      top: 50%;
      height: 2px;
      transform: translateY(-50%);
      background: linear-gradient(90deg, transparent, rgba(13, 202, 240, .5), rgba(132, 94, 247, .7), rgba(240, 101, 149, .5), transparent);
      filter: blur(.2px);
    }

    /* البادج الدائرية VS */
    .vs-badge {
      position: relative;
      z-index: 1;
      width: 44px;
      height: 44px;
      border-radius: 999px;
      display: grid;
      place-items: center;
      font-weight: 800;
      letter-spacing: .5px;
      color: #fff;
      text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
      background:
        radial-gradient(circle at 30% 30%, rgba(255, 255, 255, .35) 0 28%, transparent 32%),
        linear-gradient(135deg, #0dcaf0, #845ef7 60%, #f06595);
      box-shadow:
        0 10px 24px rgba(13, 202, 240, .25),
        inset 0 0 12px rgba(255, 255, 255, .35);
      border: 1px solid rgba(255, 255, 255, .25);
    }

    .compare-tile:hover .vs-badge {
      transform: scale(1.05) rotate(-2deg);
    }

    /* صور الموبايلات: أكبر + contain لإظهار الجهاز كامل */
    .phone-img {
      width: 76px;
      height: 76px;
      object-fit: contain;
      background: #f8f9fa;
      border: 1px solid #eef0f2;
      border-radius: .55rem;
      padding: .25rem;
      transition: transform .12s ease, box-shadow .12s ease, border-color .12s ease;
    }

    .compare-tile:hover .phone-img {
      transform: translateY(-1px);
      border-color: #e2e6ea;
      box-shadow: 0 6px 14px rgba(0, 0, 0, .05);
    }

    /* نص أسماء الأجهزة بلمسة جراديانت خفيفة */
    .grad-text {
      background: linear-gradient(90deg, #0dcaf0, #845ef7 55%, #f06595);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      font-weight: 700;
    }







/* ===== Device Cards (قارنلي) — CLEAN WORKING CSS ===== */
.dev-card{
  border:1px solid #e9ecef; border-radius:1rem; background:#fff; overflow:hidden;
  transition:.25s ease; box-shadow:0 6px 18px rgba(0,0,0,.06);
}
.dev-card:hover{ transform:translateY(-3px); box-shadow:0 14px 34px rgba(13,202,240,.18); }

/* The outer shell that holds both the image (inside .ratio) and the badges */
.dev-thumb-wrap{
  position:relative;               /* important: anchors badges */
  border-bottom:1px dashed #f1f3f5;
  background:#fff;                 /* no gradients behind phone */
}

/* Aspect ratio box that contains ONLY the img */
.ratio-3x4{ --bs-aspect-ratio:133.333%; } /* 3:4 */

/* Phone image */
.dev-thumb{
  width:100%; height:100%; display:block;
  object-fit:contain; padding:12px;
  filter:drop-shadow(0 6px 18px rgba(0,0,0,.12));
}

/* Badges (now outside .ratio so they never get stretched) */
.dev-badge{
  position:absolute; z-index:5; padding:.25rem .55rem;
  font-size:.72rem; font-weight:700; border-radius:999px;
}

/* Explicit colors for consistent contrast */
.dev-badge.brand{
  top:.5rem; inset-inline-start:.5rem;
  background:rgba(0,0,0,.7); color:#fff;
}
.dev-badge.fiveg{
  top:.5rem; inset-inline-end:.5rem;
  background:linear-gradient(90deg,#0dcaf0,#6f42c1); color:#fff;
}
.dev-badge.year{
  bottom:.5rem; inset-inline-end:.5rem;
  background:#f8f9fa; border:1px solid #e9ecef; color:#495057;
}
.dev-badge.price{
  bottom:.5rem; inset-inline-start:.5rem;
  background:linear-gradient(90deg,#20c997,#0dcaf0); color:#fff;
  box-shadow:0 6px 16px rgba(13,202,240,.25);
}

/* Title + meta */
.dev-title{ font-weight:700; font-size:.95rem; line-height:1.2; margin:0; }
.dev-title.clamp-1{ display:-webkit-box; -webkit-line-clamp:1; -webkit-box-orient:vertical; overflow:hidden; }
.dev-meta{ color:#495057; font-size:.85rem; }

/* Quick spec chips */
.dev-specs .badge{
  background:#f8f9fa; color:#212529;
  border:1px solid #e9ecef; font-weight:600; font-size:.72rem;
}

/* Footer actions */
.dev-actions .btn{ --bs-btn-padding-y:.25rem; --bs-btn-padding-x:.5rem; }
.dev-actions .btn-compare{ border-color:#dee2e6; }
.dev-actions .btn-compare:hover{
  background:linear-gradient(90deg,#0dcaf0,#6f42c1); color:#fff; border-color:transparent;
}


/* ===== Header (Glow) ===== */
.q-header .search-icon{ position:absolute; inset-inline-start:.6rem; top:50%; transform:translateY(-50%); color:#adb5bd }
.q-header .search-input{ height:40px; border-radius:.65rem; padding-inline:2rem .8rem; border:1px solid #3b3f44; }
.q-header .q-search-dark{ background:#121317; color:#fff; }
.q-header .q-search-dark:focus{ border-color:#0dcaf0; box-shadow:0 0 0 .15rem rgba(13,202,240,.25); }

.q-top{
  position:relative;
  background:rgba(14,15,20,.92);
  backdrop-filter:saturate(140%) blur(8px);
  border-bottom:1px solid #23252a;
}
.q-top::after{
  content:""; position:absolute; inset-inline:0; bottom:-1px; height:2px;
  background:linear-gradient(90deg,#0dcaf0,#6f42c1 40%,#f06595 70%,#ffa94d);
  opacity:.55;
}

/* Logo subtle glow ring */
.q-logo{ position:relative }
.q-logo-glow{
  position:absolute; inset:8px auto auto -8px; width:68px; height:68px; border-radius:999px; z-index:0;
  background:radial-gradient(closest-side, rgba(13,202,240,.35), transparent 70%);
  filter:blur(6px); pointer-events:none;
}

/* Social icons (top row + offcanvas) */
/* Social icons (glass + glow) — REPLACE OLD BLOCK */
.q-social .q-soc, .offcanvas .q-soc{
  --soc-bg: rgba(255,255,255,.06);
  --soc-shadow: rgba(13,202,240,.25);
  width:36px; height:36px; border-radius:999px;
  display:grid; place-items:center;
  border:1px solid rgba(255,255,255,.22);
  background:var(--soc-bg); color:#fff;
  backdrop-filter:blur(6px);
  box-shadow:0 2px 10px rgba(0,0,0,.15);
  transition:transform .15s ease, box-shadow .15s ease, background .15s ease, border-color .15s ease;
}
.q-social .q-soc:hover, .offcanvas .q-soc:hover{
  transform: translateY(-2px);
  box-shadow: 0 10px 24px var(--soc-shadow);
  border-color: rgba(255,255,255,.35);
}
.q-social .q-soc i, .offcanvas .q-soc i{ font-size:1rem; line-height:1; }

/* ألوان الماركات */
.q-social .q-soc[data-net="fb"], .offcanvas .q-soc[data-net="fb"]{ --soc-bg: rgba(24,119,242,.12); --soc-shadow: rgba(24,119,242,.35); }
.q-social .q-soc[data-net="x"],  .offcanvas .q-soc[data-net="x"] { --soc-bg: rgba(255,255,255,.06); --soc-shadow: rgba(255,255,255,.25); }
.q-social .q-soc[data-net="ig"], .offcanvas .q-soc[data-net="ig"]{
  --soc-bg: radial-gradient(circle at 30% 30%, rgba(255,255,255,.18) 0 28%, transparent 30%),
            linear-gradient(135deg,#f56040,#f77737,#fcaf45,#bc2a8d);
  --soc-shadow: rgba(252,175,69,.35);
}
.q-social .q-soc[data-net="yt"], .offcanvas .q-soc[data-net="yt"]{ --soc-bg: rgba(255,0,0,.12); --soc-shadow: rgba(255,0,0,.35); }
.q-social .q-soc[data-net="tg"], .offcanvas .q-soc[data-net="tg"]{ --soc-bg: rgba(0,136,204,.14); --soc-shadow: rgba(0,136,204,.35); }

@media (max-width:575.98px){
  .q-social .q-soc, .offcanvas .q-soc{ width:32px; height:32px; }
}

.q-social .q-soc:hover, .offcanvas .q-soc:hover{ color:#fff; transform:translateY(-1px); box-shadow:0 6px 16px rgba(0,0,0,.25); }
.q-soc[data-net="fb"]:hover{ background:#1877f2; border-color:#1877f2; }
.q-soc[data-net="x"]:hover{ background:#000;    border-color:#000; }
.q-soc[data-net="ig"]:hover{ background:linear-gradient(45deg,#F58529,#DD2A7B,#8134AF,#515BD4); border-color:transparent; }
.q-soc[data-net="yt"]:hover{ background:#ff0033; border-color:#ff0033; }
.q-soc[data-net="tg"]:hover{ background:#2aabee; border-color:#2aabee; }

/* Main nav accents */
.q-nav{ border-bottom:1px solid #eef0f2; }
.q-nav .nav-link{ position:relative; padding:.85rem .9rem; font-weight:600; }
.q-nav .nav-link::after{
  content:""; position:absolute; inset-inline:10%; bottom:0; height:2px; border-radius:2px;
  background:linear-gradient(90deg,#0dcaf0,#6f42c1); transform:scaleX(0); transform-origin:center; transition:.18s ease;
}
.q-nav .nav-link:hover::after, .q-nav .nav-link:focus::after{ transform:scaleX(1); }

/* Optional sticky shadow (if you use .sticky-shadow elsewhere keep it) */
.q-header.sticky-top{ box-shadow:0 2px 10px rgba(0,0,0,.06); }






/* ارتفاع موحّد لسطر الهيدر */
.q-header .header-row{ min-height:58px; }

/* ===== Quick nav pills (تبقى ظاهرة وتاخد ستايل الحبوب) ===== */
.q-quick-wrap{
  display:flex; align-items:center; gap:.4rem; margin-inline-start:.5rem;
  overflow:auto; overscroll-behavior:contain; padding-block:.15rem;
}
.q-quick-wrap .q-quick{
  display:inline-flex; align-items:center; gap:.25rem;
  --grad: linear-gradient(90deg,#0dcaf0,#6f42c1);
  background: var(--grad) !important;
  color:#fff !important; text-decoration:none !important;
  border-radius:999px; padding:.28rem .70rem;
  font-weight:700; font-size:.85rem; border:0;
  box-shadow:0 6px 16px rgba(13,202,240,.22);
  transition: transform .12s ease, box-shadow .12s ease, opacity .12s ease;
}
.q-quick-wrap .q-quick:hover{ transform:translateY(-1px); box-shadow:0 10px 22px rgba(13,202,240,.28); }

.q-quick-wrap .q-quick--outline{
  background:transparent !important; color:#fff !important;
  border:1px solid rgba(255,255,255,.35) !important; box-shadow:none;
}
.q-quick-wrap .q-quick--outline:hover{ background:rgba(255,255,255,.08) !important; }

/* سكرول لطيف */
.q-quick-wrap::-webkit-scrollbar{ height:6px; }
.q-quick-wrap::-webkit-scrollbar-thumb{ background:#495057; border-radius:6px; }

/* على الموبايل الصغير نخفّف الزحمة */
@media (max-width:575.98px){
  .q-quick-wrap{ display:none; }
}













html, body { overflow-x: hidden; }


/* ===== HERO wrapper مع هيدر مدمج ===== */
.q-hero{ position:relative; overflow:hidden; 
  border-radius: 0 0 1.25rem 1.25rem;
   color:#fff; 
   padding-top: 0rem !important;
   padding-right: 0rem !important;
   padding-left: 0rem !important;  
   padding-bottom: 2.5rem !important;
  background: radial-gradient(1200px 520px at 80% -20%, rgba(13,202,240,.22), transparent 60%),
             radial-gradient(1000px 480px at -20% 120%, rgba(132,94,247,.18), transparent 65%),
             linear-gradient(180deg, #2a2e35, #211f2c 55%, #1a1b22);
  
   box-shadow:0 30px 60px rgba(0,0,0,.28), inset 0 1px 0 rgba(255,255,255,.04);
   overflow: visible;
}
.q-hero::before{ content:""; position:absolute; inset:-20% -10% -10% -10%;
  background: radial-gradient(600px 220px at 15% 15%, rgba(240,101,149,.25), transparent 60%),
              radial-gradient(480px 220px at 85% 65%, rgba(13,202,240,.25), transparent 60%),
              conic-gradient(from 220deg at 50% 50%, rgba(255,255,255,.05) 0 25%, transparent 0 100%);
  filter: blur(20px); z-index:0;
}
.q-hero::after{ content:""; position:absolute; inset:0; pointer-events:none; z-index:1;
  background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.06) 0 2px, transparent 3px) 0 0/22px 22px repeat,
              radial-gradient(circle at 70% 60%, rgba(255,255,255,.05) 0 2px, transparent 3px) 0 0/28px 28px repeat;
  opacity:.35; animation:qStar 18s linear infinite;
}
@keyframes qStar{ to{ transform: translateY(-12px); } }

/* شريط الهيدر الزجاجي فوق الهيرو */
.q-hero-header{
  position: sticky; top: 0; z-index: 1100;
  background: linear-gradient(180deg, rgba(14,15,20,.75), rgba(14,15,20,.15));
  border-bottom: 1px solid rgba(255,255,255,.12);
  backdrop-filter: saturate(140%) blur(10px);
  padding:.45rem 0;
}
.q-hero-header.is-compact{
  background: rgba(14,15,20,.92);
  padding:.25rem 0;
  box-shadow: 0 8px 22px rgba(0,0,0,.25);
}

/* بحث داخل الهيرو */
.q-hero-header .search-wrap{ position:relative }
.q-hero-header .search-icon{ position:absolute; inset-inline-start:.6rem; top:50%; transform:translateY(-50%); color:#adb5bd }
.q-hero-header .search-input{ height:40px; border-radius:.65rem; padding-inline:2rem .8rem; border:1px solid #3b3f44; }
.q-hero-header .search-input:focus{ border-color:#0dcaf0; box-shadow:0 0 0 .15rem rgba(13,202,240,.25); }
.q-hero-header .search-suggest{ z-index:2000 } /* حتى تظهر فوق الهيرو */

/* سوشيال + الكويك */
.q-soc{ --soc-bg: rgba(255,255,255,.06); --soc-shadow: rgba(13,202,240,.25);
  width:36px;height:36px;border-radius:999px;display:grid;place-items:center;
  border:1px solid rgba(255,255,255,.22); background:var(--soc-bg); color:#fff; backdrop-filter: blur(6px);
  box-shadow:0 2px 10px rgba(0,0,0,.15); transition:.15s;
}
.q-soc:hover{ transform:translateY(-2px); box-shadow:0 10px 24px var(--soc-shadow); border-color:rgba(255,255,255,.35) }
.q-soc i{ font-size:1rem; line-height:1 }
.q-soc[data-net="fb"]{ --soc-bg: rgba(24,119,242,.12); --soc-shadow: rgba(24,119,242,.35); }
.q-soc[data-net="x"] { --soc-bg: rgba(255,255,255,.06); --soc-shadow: rgba(255,255,255,.25); }
.q-soc[data-net="ig"]{ --soc-bg: radial-gradient(circle at 30% 30%, rgba(255,255,255,.18) 0 28%, transparent 30%),
                                  linear-gradient(135deg,#f56040,#f77737,#fcaf45,#bc2a8d); --soc-shadow: rgba(252,175,69,.35) }
.q-soc[data-net="yt"]{ --soc-bg: rgba(255,0,0,.12); --soc-shadow: rgba(255,0,0,.35) }
.q-soc[data-net="tg"]{ --soc-bg: rgba(0,136,204,.14); --soc-shadow: rgba(0,136,204,.35) }

.q-quick-wrap{ display:flex; align-items:center; gap:.4rem; margin-inline-start:.5rem; overflow:auto; overscroll-behavior:contain; padding-block:.15rem; }
.q-quick{ --grad: linear-gradient(90deg,#0dcaf0,#6f42c1);
  border-radius:999px; padding:.25rem .65rem; font-weight:700; font-size:.85rem; color:#fff; text-decoration:none; white-space:nowrap;
  background:var(--grad); box-shadow:0 6px 16px rgba(13,202,240,.22); transition:.12s;
}
.q-quick:hover{ transform:translateY(-1px); box-shadow:0 10px 22px rgba(13,202,240,.28) }
.q-quick--outline{ background:transparent; color:#fff; border:1px solid rgba(255,255,255,.35); box-shadow:none }
.q-quick--outline:hover{ background:rgba(255,255,255,.08) }
.q-quick-wrap::-webkit-scrollbar{ height:8px } .q-quick-wrap::-webkit-scrollbar-thumb{ background:#495057; border-radius:6px }
@media (max-width:575.98px){ .q-soc{width:32px;height:32px} .q-quick{font-size:.8rem; padding:.2rem .55rem} }

/* جسم الهيرو (نفس النسخة السابقة) */
.q-ribbon{ position:absolute; inset-inline:6%; top:56%; height:12px; border-radius:999px; z-index:0;
  background: linear-gradient(90deg,transparent,rgba(13,202,240,.75),rgba(132,94,247,.85),rgba(240,101,149,.7),transparent); filter:blur(1px); }
.q-hero .hero-inner{ position:relative; z-index:2 }
.q-hero .title{ font-weight:900; font-size:clamp(1.6rem, 2.4vw + 1rem, 2.4rem); line-height:1.15; margin:0 }
.q-hero .title .grad{ background:linear-gradient(90deg,#0dcaf0,#845ef7 55%,#f06595); -webkit-background-clip:text; background-clip:text; color:transparent }
.q-hero .lead{ color:#c7ccd1 }

.q-budget{ background:rgba(0,0,0,.25); border:1px solid rgba(255,255,255,.12); border-radius:1rem; padding:.75rem; backdrop-filter:blur(6px) }
.q-budget .label{ color:#cdd3d9; font-weight:700 }
.q-budget .pill{ background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.18); color:#fff; font-weight:800; padding:.35rem .7rem; border-radius:.75rem; white-space:nowrap }
.q-budget input[type=range]{ width:100%; appearance:none; height:10px; background:transparent }
.q-budget input[type=range]::-webkit-slider-runnable-track{ height:10px; border-radius:999px; background:linear-gradient(90deg,#0dcaf0,#6f42c1); opacity:.8; box-shadow:inset 0 0 0 1px rgba(255,255,255,.18) }
.q-budget input[type=range]::-webkit-slider-thumb{ appearance:none; margin-top:-6px; width:22px; height:22px; border-radius:999px; background:#fff; border:2px solid #0dcaf0; box-shadow:0 0 0 6px rgba(13,202,240,.25) }
.q-budget input[type=range]::-moz-range-track{ height:10px; border-radius:999px; background:linear-gradient(90deg,#0dcaf0,#6f42c1) }
.q-budget input[type=range]::-moz-range-thumb{ width:22px; height:22px; border-radius:999px; background:#fff; border:2px solid #0dcaf0; box-shadow:0 0 0 6px rgba(13,202,240,.25) }

.q-chips{ display:flex; flex-wrap:wrap; gap:.4rem }
.q-chip{ border:1px solid rgba(255,255,255,.2); color:#e9ecef; padding:.25rem .6rem; border-radius:999px; font-weight:700; text-decoration:none; background:rgba(255,255,255,.06) }
.q-chip:hover{ color:#fff; background:rgba(255,255,255,.12) }

.q-deals{ background:rgba(0,0,0,.28); border:1px solid rgba(255,255,255,.12); border-radius:1rem; padding:.6rem; backdrop-filter:blur(6px) }
.q-deals .deal{ display:flex; gap:.55rem; align-items:center; padding:.3rem; border-radius:.6rem }
.q-deals .deal + .deal{ margin-top:.2rem }
.q-deals img{ width:44px;height:44px;object-fit:contain;background:#fff;border-radius:.5rem; border:1px solid #eef0f2 }
.q-deals .name{ font-weight:700; line-height:1.1; color:#f8f9fa }
.q-deals .price{ color:#fff; font-weight:900 }
.q-deals .old{ color:#adb5bd; text-decoration: line-through; font-weight:700 }
@media (min-width:992px){ .q-hero{ padding:2.8rem } }







/* container with clipped blurred art */
.gsa-wrap{
  --r: 16px;
  position: relative; border-radius: var(--r); overflow: hidden;
  color: #fff; background: #0f1319; box-shadow: 0 16px 40px rgba(0,0,0,.28);
}

/* top header bar */
.gsa-head{ position: relative; padding: 12px 16px; border-bottom: 1px solid rgba(255,255,255,.08); }
.gsa-head__blur{
  position:absolute; inset:-40% -10% 0 -10%;
  background-image: var(--gsa-bg); background-size: 1000%; /* GSMArena feel */
  background-position: 60% 40%;
  filter: blur(32px) saturate(120%) brightness(.9); opacity:.45;
  z-index:0;
}
.gsa-title{ position:relative; z-index:1; font-size: clamp(1.2rem,1rem + 1.2vw,1.6rem); font-weight:700; text-shadow:0 2px 8px rgba(0,0,0,.25); }
.gsa-social{ position:absolute; right:10px; top:6px; display:flex; gap:6px; z-index:1; list-style:none; margin:0; padding:0;}
.gsa-social__btn{ display:grid; place-items:center; width:34px; height:34px; border-radius:10px; background:rgba(255,255,255,.10); color:#fff; }
.gsa-social__btn:hover{ background:rgba(255,255,255,.18); color:#fff; }

/* center stage layout: photo | brief | 4x2 tiles */
/* stage: 2 cols (photo | content). collapses to 1 col on mobile */
.gsa-stage.gsa-stage--simple{
  --gap: 12px;
  --photoW: clamp(120px, 22vw, 210px);
  display:grid;
  grid-template-columns: var(--photoW) 1fr;
  gap: var(--gap);
  align-items: start;
}

.gsa-stage.gsa-stage--simple > *{ min-width:0; }

/* photo uses aspect-ratio to avoid layout jumps */
.gsa-photo{
  background: rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);
  border-radius:14px;
  padding:8px;
}
.gsa-photo img{
  width:100%;
  aspect-ratio: 3 / 4;
  object-fit:contain;
  filter: drop-shadow(0 8px 18px rgba(0,0,0,.35));
}

.gsa-photo{ position: relative; isolation: isolate; } /* important: scope the blend */
.gsa-photo img.cut-white{
  /* try one of these depending on your hero background */
  mix-blend-mode: darken;   /* best for dark/gradient backgrounds */
  /* mix-blend-mode: multiply;  // alternative look if you prefer */
}

/* Small quality nudge so phones don’t look “washed” after blending */
.gsa-photo img.cut-white{
  filter: contrast(1.05) saturate(1.05);
}

/* right side container: brief + tiles */
.gsa-content{
  display:grid;
  grid-template-rows: auto 1fr;
  gap: var(--gap);
}

/* brief wraps safely */
.gsa-brief{
  list-style:none; margin:0; padding:10px 14px;
  background: rgba(255,255,255,.06);
  border:1px solid rgba(255,255,255,.12);
  border-radius:14px;
  display:flex; flex-wrap:wrap; gap:12px 20px; align-items:center;
  min-height:54px;
}
.gsa-brief li{display:flex; gap:8px; color:#e8eaed; font-size:.95rem;}
.gsa-brief li span{overflow:hidden; text-overflow:ellipsis; white-space:nowrap;}

/* the tiles auto-pack with repeat(auto-fit) */
.gsa-tiles{
  display:grid;
  grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
  gap: var(--gap);
}

.gsa-tile{
  background: linear-gradient(180deg, rgba(255,255,255,.08), rgba(255,255,255,.03));
  border:1px solid rgba(255,255,255,.12);
  border-radius:14px;
  padding:12px 10px;
  display:flex; flex-direction:column; align-items:center; justify-content:center;
  text-align:center; min-height:96px; overflow:hidden; min-width:0;
}
.gsa-ico{ font-size:18px; margin-bottom:6px; opacity:.9; }
.gsa-tile .big{ font-weight:800; font-size:clamp(18px,2.2vw,26px); line-height:1; }
.gsa-tile .sub{ font-size:.8rem; opacity:.85; margin-top:3px; word-break:break-word; }
.gsa-tile--stat .accent{ font-size:clamp(18px,2vw,24px); font-weight:800; }
.gsa-tile--facts .gsa-kv{ display:flex; gap:8px; align-items:center; margin:2px 0; color:#e8eaed; }

/* mobile collapse */
@media (max-width: 640px){
  .gsa-stage.gsa-stage--simple{
    grid-template-columns: 1fr;
  }
  .gsa-photo img{ aspect-ratio: 16 / 9; } /* shorter hero image on small screens */
}


/* explicit tile positions to mimic GSMArena */
.gsa-pos-pop  { grid-column:3; grid-row:1; }
.gsa-pos-fans { grid-column:4; grid-row:1; }
.gsa-pos-disp { grid-column:5; grid-row:1; }
.gsa-pos-cam  { grid-column:6; grid-row:1; }
.gsa-pos-ram  { grid-column:5; grid-row:2; }
.gsa-pos-batt { grid-column:6; grid-row:2; }

/* bottom meta row */
.gsa-meta{
  border-top:1px solid rgba(255,255,255,.08);
  display:flex; flex-wrap:wrap; gap:10px; padding:10px 12px 12px;
}
.gsa-meta__link{
  color:#eaf3ff; background:rgba(255,255,255,.12); border-radius:10px; padding:6px 10px; text-decoration:none; font-size:.92rem;
}
.gsa-meta__link i{ margin-inline-end:6px; }
.gsa-meta__link:hover{ background:rgba(255,255,255,.18); color:#fff; }

/* RTL tweaks */
[dir="rtl"] .gsa-social{ right:auto; left:10px; }
[dir="rtl"] .gsa-meta__link i{ margin-inline-end:0; margin-inline-start:6px; }

















/* ===== Unique “glass + animated border” card ===== */
.x-search{
  --radius: 16px;
  --accent1:#0ea5e9; --accent2:#8b5cf6; --accent3:#06b6d4;
  border: none; color:#fff; background: #0c1222;
  position:relative; overflow:hidden; border-radius: var(--radius);
}
.x-search::before{
  content:""; position:absolute; inset:-1px; padding:1px; border-radius:var(--radius);
  background: conic-gradient(from var(--rot,0deg), var(--accent1), var(--accent2), var(--accent3), var(--accent1));
  animation: xspin 9s linear infinite;
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor; mask-composite: exclude;
  z-index:0;
}
.x-search::after{
  content:""; position:absolute; inset:0; z-index:0;
  background:
    radial-gradient(80% 120% at 110% -10%, rgba(255,255,255,.08), transparent 60%),
    radial-gradient(60% 100% at -10% 110%, rgba(14,165,233,.18), transparent 50%);
  filter: blur(0);
}
@keyframes xspin{to{--rot:360deg}}

.x-search .card-body{ position:relative; z-index:1 }

/* input */
.search-wrap{ position:relative }
.search-input{
  height:56px; border-radius:14px;
  padding:12px 112px 12px 44px;
  border:1px solid rgba(255,255,255,.18);
  background: rgb(249, 249, 249); color:#fff;
  font-size:18px;
  box-shadow: inset 0 1px 0 rgba(255,255,255,.06);
}
.search-input:focus{
  border-color: rgba(14,165,233,.8);
  box-shadow: 0 0 0 3px rgba(14,165,233,.25);
}
.search-icon{
  position:absolute; left:12px; top:50%; transform:translateY(-50%);
  font-size:18px; opacity:.9; pointer-events:none; color:#cfeaff;
}
.adv-btn{ position:absolute; right:6px; top:50%; transform:translateY(-50%); border-radius:10px }

/* suggestions */
.suggest{
  display:none; position:absolute; left:0; right:0; top: calc(100% + 6px);
  background:#0e152a; border:1px solid rgba(255,255,255,.12);
  border-radius:12px; padding:10px; max-height:260px; overflow:auto;
  box-shadow: 0 18px 40px rgba(0,0,0,.35);
}
.suggest.show{ display:block }
.s-title{ font-size:.75rem; letter-spacing:.08em; text-transform:uppercase; color:#a6b7d9; margin:6px 6px 4px }
.s-item{
  width:100%; text-align:left; background:transparent; color:#e7efff;
  border:0; padding:10px 12px; border-radius:10px; display:flex; align-items:center;
}
.s-item:hover{ background:rgba(255,255,255,.06) }

/* chips */
.quick-row{ display:flex; flex-wrap:wrap; gap:8px; margin-top:12px }
.chip{
  display:inline-flex; align-items:center; gap:6px; padding:6px 10px; border-radius:999px;
  font-size:.85rem; text-decoration:none; color:#eaf6ff; background:rgba(255,255,255,.08);
  border:1px solid rgba(255,255,255,.14);
}
.chip:hover{ background:rgba(255,255,255,.12) }

@media (max-width:576px){
  .search-input{ height:52px; font-size:16px; padding-right:90px }
  .adv-btn{ display:none !important }
}
  </style>
</head>

<body class="bg-light @yield('bodyClass')">

  @include('frontend.partials.header')

  <main class="container my-4">
    @yield('content')
  </main>

  @include('frontend.partials.footer')
  {{-- <div class="modal fade" id="advancedSearch" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
      <form class="modal-content" method="get" action="{{ url('/devices') }}">
        <div class="modal-header">
          <h5 class="modal-title">بحث متقدّم</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
        </div>
        <div class="modal-body">
          <div class="row g-3">
            <div class="col-12">
              <label class="form-label small">الكلمة المفتاحية</label>
              <input name="q" class="form-control form-control-sm" placeholder="اسم الجهاز/البراند">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">السعر من ($)</label>
              <input name="price_from" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">إلى ($)</label>
              <input name="price_to" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">RAM ≥ (GB)</label>
              <input name="ram_min" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">Storage ≥ (GB)</label>
              <input name="storage_min" type="number" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">سنة الإصدار من</label>
              <input name="year_from" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">إلى</label>
              <input name="year_to" type="number" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">حجم الشاشة ≥ (")</label>
              <input name="screen_min" type="number" step=".1" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">تردد الشاشة ≥</label>
              <select name="refresh_min" class="form-select form-select-sm">
                <option value="">أي</option>
                <option>60</option>
                <option>90</option>
                <option>120</option>
                <option>144</option>
              </select>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">بطارية ≥ (mAh)</label>
              <input name="battery_min" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">شحن سلكي ≥ (W)</label>
              <input name="charge_wired_min" type="number" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">الكاميرا الخلفية ≥ (MP)</label>
              <input name="cam_main_min" type="number" class="form-control form-control-sm">
            </div>
            <div class="col-6 col-md-3">
              <label class="form-label small">الكاميرا الأمامية ≥ (MP)</label>
              <input name="cam_selfie_min" type="number" class="form-control form-control-sm">
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">النظام</label>
              <div class="d-flex flex-wrap gap-2">
                <label class="btn btn-sm btn-outline-secondary"><input type="checkbox" name="os[]" value="Android"
                    class="d-none"> Android</label>
                <label class="btn btn-sm btn-outline-secondary"><input type="checkbox" name="os[]" value="iOS"
                    class="d-none"> iOS</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">المعالج</label>
              <select name="chipset_family" class="form-select form-select-sm">
                <option value="">أي</option>
                <option>Apple</option>
                <option>Snapdragon</option>
                <option>Dimensity</option>
                <option>Exynos</option>
                <option>Kirin</option>
              </select>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">5G</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="five_g" value="1">
                  نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="five_g" value="0">
                  لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="five_g" value=""
                    checked> الكل</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">NFC</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="nfc" value="1">
                  نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="nfc" value="0">
                  لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="nfc" value=""
                    checked> الكل</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">شحن لاسلكي</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="wireless_chg"
                    value="1"> نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="wireless_chg"
                    value="0"> لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="wireless_chg"
                    value="" checked> الكل</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">مقاومة الماء</label>
              <select name="ip_rating" class="form-select form-select-sm">
                <option value="">أي</option>
                <option>IP53</option>
                <option>IP54</option>
                <option>IP67</option>
                <option>IP68</option>
              </select>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">منفذ 3.5مم</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="jack" value="1">
                  نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="jack" value="0">
                  لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="jack" value=""
                    checked> الكل</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">شريحتان</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="dual_sim" value="1">
                  نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="dual_sim" value="0">
                  لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="dual_sim" value=""
                    checked> الكل</label>
              </div>
            </div>

            <div class="col-6 col-md-3">
              <label class="form-label small">بطاقة ذاكرة</label>
              <div class="d-flex gap-2">
                <label class="form-check small"><input class="form-check-input" type="radio" name="sd_card" value="1">
                  نعم</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="sd_card" value="0">
                  لا</label>
                <label class="form-check small"><input class="form-check-input" type="radio" name="sd_card" value=""
                    checked> الكل</label>
              </div>
            </div>
          </div>
          <div class="alert alert-info small mt-3 mb-0">الديمو يرسل هذه الخيارات إلى صفحة <strong>/devices</strong> عبر
            GET. هنربط كل الفلاتر لاحقًا بالباك إند.</div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-info text-white">بحث</button>
        </div>
      </form>
    </div>
  </div> --}}

  {{-- Advanced Search modal --}}
<div class="modal fade" id="advancedSearch" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-sm-down">
    <form class="modal-content aps-modal" method="get" action="{{ url('/devices') }}" dir="rtl">
      <div class="modal-header">
        <h5 class="modal-title">البحث حسب المواصفات</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>

      <div class="modal-body">

        {{-- ⭐ Paste your UL exactly as you sent it between these comments --}}
        <ul class="aps-filters-inputs list-unstyled" data-url="{{ url('/') }}" data-sort="">
          {{-- PASTE THE WHOLE <li>…</li> BLOCKS HERE (unchanged) --}}
													<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-si3er" name="si3er">
											<option value="">--- السعر ---</option>
																							<option value="80-%d8%af%d9%88%d9%84%d8%a7%d8%b1">80 دولار</option>
																								<option value="100-%d8%af%d9%88%d9%84%d8%a7%d8%b1">100 دولار</option>
																								<option value="125-%d8%af%d9%88%d9%84%d8%a7%d8%b1">125 دولار</option>
																								<option value="150-%d8%af%d9%88%d9%84%d8%a7%d8%b1">150 دولار</option>
																								<option value="180-%d8%af%d9%88%d9%84%d8%a7%d8%b1">170 دولار</option>
																								<option value="200-%d8%af%d9%88%d9%84%d8%a7%d8%b1">200 دولار</option>
																								<option value="250-%d8%af%d9%88%d9%84%d8%a7%d8%b1">250 دولار</option>
																								<option value="270-%d8%af%d9%88%d9%84%d8%a7%d8%b1">270 دولار</option>
																								<option value="300-%d8%af%d9%88%d9%84%d8%a7%d8%b1">300 دولار</option>
																								<option value="350-%d8%af%d9%88%d9%84%d8%a7%d8%b1">350 دولار</option>
																								<option value="400-%d8%af%d9%88%d9%84%d8%a7%d8%b1">400 دولار</option>
																								<option value="500-%d8%af%d9%88%d9%84%d8%a7%d8%b1">500 دولار</option>
																								<option value="600-%d8%af%d9%88%d9%84%d8%a7%d8%b1">600 دولار</option>
																								<option value="700-%d8%af%d9%88%d9%84%d8%a7%d8%b1">700 دولار</option>
																								<option value="800-%d8%af%d9%88%d9%84%d8%a7%d8%b1">800 دولار</option>
																								<option value="900-%d8%af%d9%88%d9%84%d8%a7%d8%b1">900 دولار</option>
																								<option value="1000-%d8%af%d9%88%d9%84%d8%a7%d8%b1">1000 دولار</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-almoaalij" name="almoaalij">
											<option value="">--- المعالجات ---</option>
																							<option value="exynos">معالجات Exynos</option>
																								<option value="%d9%85%d8%b9%d8%a7%d9%84%d8%ac%d8%a7%d8%aa-google-tensor">معالجات Google</option>
																								<option value="kirin">معالجات Kirin</option>
																								<option value="mediatek">معالجات Mediatek</option>
																								<option value="snapdragon">معالجات Snapdragon</option>
																								<option value="%d9%85%d8%b9%d8%a7%d9%84%d8%ac%d8%a7%d8%aa-unisoc">معالجات Unisoc</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-batrry" name="batrry">
											<option value="">--- سعة البطارية ---</option>
																							<option value="3000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+3000 ملي أمبير</option>
																								<option value="3500-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+3500 ملي أمبير</option>
																								<option value="4000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+4000 ملي أمبير</option>
																								<option value="4500-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+4500 ملي أمبير</option>
																								<option value="5000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+5000 ملي أمبير</option>
																								<option value="5500-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+5500 ملي أمبير</option>
																								<option value="5800-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+5800 ملي أمبير</option>
																								<option value="6000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+6000 ملي أمبير</option>
																								<option value="6500-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+6500 ملي أمبير</option>
																								<option value="7000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+7000 ملي أمبير</option>
																								<option value="8000-%d9%85%d9%84%d9%8a-%d8%a3%d9%85%d8%a8%d9%8a%d8%b1">+8000 ملي أمبير</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-fast-change" name="fast-change">
											<option value="">--- الشاحن السريع ---</option>
																							<option value="15-%d9%88%d8%a7%d8%b7">+15 واط</option>
																								<option value="18-%d9%88%d8%a7%d8%b7">+18 واط</option>
																								<option value="20-%d9%88%d8%a7%d8%b7">+20 واط</option>
																								<option value="30-%d9%88%d8%a7%d8%b7">+30 واط</option>
																								<option value="40-%d9%88%d8%a7%d8%b7">+40 واط</option>
																								<option value="50-%d9%88%d8%a7%d8%b7">+50 واط</option>
																								<option value="60-%d9%88%d8%a7%d8%b7">+60 واط</option>
																								<option value="80-%d9%88%d8%a7%d8%b7">+80 واط</option>
																								<option value="90-%d9%88%d8%a7%d8%b7">+90 واط</option>
																								<option value="100-%d9%88%d8%a7%d8%b7">+100 واط</option>
																								<option value="120-%d9%88%d8%a7%d8%b7">+120 واط</option>
																								<option value="150-%d9%88%d8%a7%d8%b7">+150 واط</option>
																								<option value="180-%d9%88%d8%a7%d8%b7">+180 واط</option>
																								<option value="200-%d9%88%d8%a7%d8%b7">+200 واط</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-ram" name="ram">
											<option value="">--- ذاكرة الوصول العشوائي (الرام) ---</option>
																							<option value="3-%d8%ac%d9%8a%d8%ac%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">3 جيجابايت</option>
																								<option value="4g">4 جيجابايت</option>
																								<option value="6g">6 جيجابايت</option>
																								<option value="8g">8 جيجابايت</option>
																								<option value="12-%d8%ac%d9%8a%d8%ac%d8%a7">12 جيجابايت</option>
																								<option value="16-%d8%ac%d9%8a%d8%ac%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">16 جيجابايت</option>
																								<option value="18-%d8%ac%d9%8a%d8%ac%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">18 جيجابايت</option>
																								<option value="24-%d8%ac%d9%8a%d8%ac%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">24 جيجابايت</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-dakira" name="dakira">
											<option value="">--- الذاكرة الداخلية ---</option>
																							<option value="1-%d8%aa%d9%8a%d8%b1%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">1 تيرابايت</option>
																								<option value="2-%d8%aa%d9%8a%d8%b1%d8%a7%d8%a8%d8%a7%d9%8a%d8%aa">2 تيرابايت</option>
																								<option value="32gb">32 جيجابايت</option>
																								<option value="64-gb">64 جيجابايت</option>
																								<option value="128-gb">128 جيجابايت</option>
																								<option value="256-%d8%ac%d9%8a%d8%ac%d8%a7">256 جيجابايت</option>
																								<option value="512-%d8%ac%d9%8a%d8%ac%d8%a7">512 جيجابايت</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-screen-type" name="screen-type">
											<option value="">--- نوع الشاشة ---</option>
																							<option value="amoled">AMOLED</option>
																								<option value="ips-lcd">IPS LCD</option>
																								<option value="ltpo-amoled">LTPO AMOLED</option>
																								<option value="tft">TFT</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-display" name="display">
											<option value="">--- حجم الشاشة ---</option>
																							<option value="5-5-%d8%a8%d9%88%d8%b5%d8%a9">+5.5 بوصة</option>
																								<option value="6-%d8%a8%d9%88%d8%b5%d8%a9">+6 بوصة</option>
																								<option value="6-2-%d8%a8%d9%88%d8%b5%d8%a9">+6.3 بوصة</option>
																								<option value="6-5-%d8%a8%d9%88%d8%b5%d8%a9">+6.5 بوصة</option>
																								<option value="6-6-%d8%a8%d9%88%d8%b5%d8%a9">+6.6 بوصة</option>
																								<option value="6-7-%d8%a8%d9%88%d8%b5%d8%a9">+6.7 بوصة</option>
																								<option value="6-8-%d8%a8%d9%88%d8%b5%d8%a9">+6.8 بوصة</option>
																								<option value="6-9-%d8%a8%d9%88%d8%b5%d8%a9">+6.9 بوصة</option>
																								<option value="7-%d8%a8%d9%88%d8%b5%d8%a9">+7 بوصة</option>
																								<option value="8-%d8%a8%d9%88%d8%b5%d8%a9">+8 بوصة</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-refresh-rate" name="refresh-rate">
											<option value="">--- تردد الشاشة ---</option>
																							<option value="90-%d9%87%d8%b1%d8%aa%d8%b2">90 هرتز</option>
																								<option value="120-%d9%87%d8%b1%d8%aa%d8%b2">120 هرتز</option>
																								<option value="144-%d9%87%d8%b1%d8%aa%d8%b2">144 هرتز</option>
																								<option value="165">165 هرتز</option>
																								<option value="185-%d9%87%d8%b1%d8%aa%d8%b2">185 هرتز</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-resolution" name="resolution">
											<option value="">--- دقة الشاشة ---</option>
																							<option value="1-5k">1.5K</option>
																								<option value="2k">2K</option>
																								<option value="fhd">FHD</option>
																								<option value="hd">HD</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-cameraa" name="cameraa">
											<option value="">--- دقة الكاميرا ---</option>
																							<option value="13-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+13 ميجابكسل</option>
																								<option value="16-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+16 ميجابكسل</option>
																								<option value="32-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+32 ميجابكسل</option>
																								<option value="40-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+40 ميجابكسل</option>
																								<option value="50-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+50 ميجابكسل</option>
																								<option value="60-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+60 ميجابكسل</option>
																								<option value="100-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+100 ميجابكسل</option>
																								<option value="150-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+150 ميجابكسل</option>
																								<option value="200-%d9%85%d9%8a%d8%ac%d8%a7%d8%a8%d9%83%d8%b3%d9%84">+200 ميجابكسل</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-camera-features" name="camera-features">
											<option value="">--- مميزات الكاميرا ---</option>
																							<option value="%d8%aa%d8%ab%d8%a8%d9%8a%d8%aa-%d8%a8%d8%b5%d8%b1%d9%8a-ois">تثبيت بصري OIS</option>
																								<option value="%d8%aa%d9%82%d8%b1%d9%8a%d8%a8-%d8%a8%d8%b5%d8%b1%d9%8a-periscope">تقريب بصري Periscope</option>
																								<option value="%d8%aa%d9%82%d8%b1%d9%8a%d8%a8-%d8%a8%d8%b5%d8%b1%d9%8a-telephoto">تقريب بصري Telephoto</option>
																								<option value="%d8%b2%d8%a7%d9%88%d9%8a%d8%a9-%d9%88%d8%a7%d8%b3%d8%b9%d8%a9-ultrawide">زاوية واسعة Ultrawide</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-video" name="video">
											<option value="">--- دقة تصوير الفيديو ---</option>
																							<option value="4k">4K</option>
																								<option value="8k">8K</option>
																								<option value="1080p-fhd">1080P FHD</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-chabakat-itissalat" name="chabakat-itissalat">
											<option value="">--- نوع الشبكات ---</option>
																							<option value="4g">هواتف 4G</option>
																								<option value="5g">هواتف 5G</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-sim" name="sim">
											<option value="">--- مواصفات اخرى ---</option>
																							<option value="%d8%b4%d8%b1%d9%8a%d8%ad%d8%a9-esim">شريحة eSIM</option>
																								<option value="%d9%85%d9%82%d8%a7%d9%88%d9%85%d8%a9-%d8%a7%d9%84%d9%85%d8%a7%d8%a1-%d9%88%d8%a7%d9%84%d8%ba%d8%a8%d8%a7%d8%b1">مقاومة الماء والغبار</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-snapdragon" name="snapdragon">
											<option value="">--- معالجات Snapdragon ---</option>
																							<option value="snapdragon-4-gen-1">Snapdragon 4 Gen 1</option>
																								<option value="snapdragon-4-gen-2">Snapdragon 4 Gen 2</option>
																								<option value="snapdragon-6-gen-1">Snapdragon 6 Gen 1</option>
																								<option value="snapdragon-6-gen-3">Snapdragon 6 Gen 3</option>
																								<option value="snapdragon-6-gen-4">Snapdragon 6 Gen 4</option>
																								<option value="snapdragon-6s-gen-3">Snapdragon 6s Gen 3</option>
																								<option value="snapdragon-7-gen-1">Snapdragon 7 Gen 1</option>
																								<option value="snapdragon-7-gen-3">Snapdragon 7 Gen 3</option>
																								<option value="snapdragon-7-gen-4">Snapdragon 7 Gen 4</option>
																								<option value="snapdragon-7-plus-gen-3">Snapdragon 7 Plus Gen 3</option>
																								<option value="snapdragon-7-gen-2">Snapdragon 7+ Gen 2</option>
																								<option value="snapdragon-7s-gen-2">Snapdragon 7s Gen 2</option>
																								<option value="snapdragon-7s-gen-3">Snapdragon 7s Gen 3</option>
																								<option value="snapdragon-7s-gen-4">Snapdragon 7s Gen 4</option>
																								<option value="snapdragon-8-elite">Snapdragon 8 Elite</option>
																								<option value="snapdragon-8-elite-gen-5">Snapdragon 8 Elite Gen 5</option>
																								<option value="snapdragon-898">Snapdragon 8 Gen 1</option>
																								<option value="snapdragon-8-gen-2">Snapdragon 8 Gen 2</option>
																								<option value="snapdragon-8-gen-3">Snapdragon 8 Gen 3</option>
																								<option value="snapdragon-8-gen-5">Snapdragon 8 Gen 5</option>
																								<option value="snapdragon-8-plus-gen-1">Snapdragon 8+ Gen 1</option>
																								<option value="snapdragon-8s-gen-3">Snapdragon 8s Gen 3</option>
																								<option value="snapdragon-8s-gen-4">Snapdragon 8s Gen 4</option>
																								<option value="snapdragon-680">Snapdragon 680</option>
																								<option value="snapdragon-695-5g">Snapdragon 695 5G</option>
																								<option value="snapdragon-765g">Snapdragon 765G</option>
																								<option value="snapdragon-768">Snapdragon 768</option>
																								<option value="snapdragon-778g">Snapdragon 778G</option>
																								<option value="snapdragon-778g-plus">Snapdragon 778G Plus</option>
																								<option value="snapdragon-780">Snapdragon 780</option>
																								<option value="snapdragon-782g">Snapdragon 782G</option>
																								<option value="snapdragon-870">Snapdragon 870</option>
																								<option value="snapdragon-888">Snapdragon 888</option>
																								<option value="snapdragon-888-plus">Snapdragon 888 Plus</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-mediatek" name="mediatek">
											<option value="">--- معالجات Mediatek ---</option>
																							<option value="dimensity-700">Dimensity 700</option>
																								<option value="dimensity-810">Dimensity 810</option>
																								<option value="dimensity-900">Dimensity 900</option>
																								<option value="dimensity-920">Dimensity 920</option>
																								<option value="dimensity-930">Dimensity 930</option>
																								<option value="dimensity-1080">Dimensity 1080</option>
																								<option value="dimensity-1100">Dimensity 1100</option>
																								<option value="dimensity-1200">Dimensity 1200</option>
																								<option value="dimensity-1300">Dimensity 1300</option>
																								<option value="dimensity-6020">Dimensity 6020</option>
																								<option value="dimensity-6080">Dimensity 6080</option>
																								<option value="dimensity-6100">Dimensity 6100</option>
																								<option value="dimensity-6300">Dimensity 6300</option>
																								<option value="dimensity-6400">Dimensity 6400</option>
																								<option value="dimensity-7020">Dimensity 7020</option>
																								<option value="dimensity-7025">Dimensity 7025</option>
																								<option value="dimensity-7030">Dimensity 7030</option>
																								<option value="dimensity-7050">Dimensity 7050</option>
																								<option value="dimensity-7060">Dimensity 7060</option>
																								<option value="dimensity-7200">Dimensity 7200</option>
																								<option value="dimensity-7300">Dimensity 7300</option>
																								<option value="dimensity-7400">Dimensity 7400</option>
																								<option value="dimensity-8000">Dimensity 8000</option>
																								<option value="dimensity-8020">Dimensity 8020</option>
																								<option value="dimensity-8050">Dimensity 8050</option>
																								<option value="dimensity-8100">Dimensity 8100</option>
																								<option value="dimensity-8200">Dimensity 8200</option>
																								<option value="dimensity-8300">Dimensity 8300</option>
																								<option value="dimensity-8350">Dimensity 8350</option>
																								<option value="dimensity-8400">Dimensity 8400</option>
																								<option value="dimensity-8450">Dimensity 8450</option>
																								<option value="dimensity-9000">Dimensity 9000</option>
																								<option value="dimensity-9200">Dimensity 9200</option>
																								<option value="dimensity-9300">Dimensity 9300</option>
																								<option value="dimensity-9400">Dimensity 9400</option>
																								<option value="dimensity-9400e">Dimensity 9400e</option>
																								<option value="dimensity-9500">Dimensity 9500</option>
																								<option value="helio-g85">Helio G85</option>
																								<option value="helio-g88">Helio G88</option>
																								<option value="mediatek-helio-g92">Helio G92</option>
																								<option value="helio-g95">Helio G95</option>
																								<option value="helio-g96">Helio G96</option>
																								<option value="helio-g99">Helio G99</option>
																								<option value="helio-g100">Helio G100</option>
																								<option value="helio-g200">Helio G200</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-apple" name="apple">
											<option value="">--- معالجات Apple ---</option>
																							<option value="a13-bionic">A13 Bionic</option>
																								<option value="a14-bionic">A14 Bionic</option>
																								<option value="a15-bionic">A15 Bionic</option>
																								<option value="a16-bionic">A16 Bionic</option>
																								<option value="a17-bionic">A17 Pro</option>
																								<option value="apple-a18">Apple A18</option>
																								<option value="apple-a18-pro">Apple A18 Pro</option>
																								<option value="apple-a19">Apple A19</option>
																								<option value="apple-a19-pro">Apple A19 Pro</option>
																								<option value="apple-m1">Apple M1</option>
																								<option value="apple-m2">Apple M2</option>
																								<option value="apple-m3">Apple M3</option>
																								<option value="apple-m4">Apple M4</option>
																								<option value="apple-m5">Apple M5</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-exynos" name="exynos">
											<option value="">--- معالجات Exynos ---</option>
																							<option value="exynos-1080">Exynos 1080</option>
																								<option value="exynos-1280">Exynos 1280</option>
																								<option value="exynos-1330">Exynos 1330</option>
																								<option value="exynos-1380">Exynos 1380</option>
																								<option value="exynos-1480">Exynos 1480</option>
																								<option value="exynos-1580">Exynos 1580</option>
																								<option value="exynos-2100">Exynos 2100</option>
																								<option value="exynos-2200">Exynos 2200</option>
																								<option value="exynos-2400">Exynos 2400</option>
																								<option value="exynos-2500">Exynos 2500</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-google-tensor" name="google-tensor">
											<option value="">--- معالجات Google ---</option>
																							<option value="google-tensor">Google Tensor</option>
																								<option value="google-tensor-g2">Google Tensor G2</option>
																								<option value="google-tensor-g3">Google Tensor G3</option>
																								<option value="google-tensor-g4">Google Tensor G4</option>
																								<option value="google-tensor-g5">Google Tensor G5</option>
																						</select>
									</div>
								</li>
																<li>
									<div class="aps-select-label">
										<select class="aps-select-box aps-filter-select" id="aps-filter-kirin" name="kirin">
											<option value="">--- معالجات Kirin ---</option>
																							<option value="kirin-830">Kirin 830</option>
																								<option value="kirin-8000">Kirin 8000</option>
																								<option value="kirin-8020">Kirin 8020</option>
																								<option value="kirin-9000">Kirin 9000</option>
																								<option value="kirin-9000s">Kirin 9000S</option>
																								<option value="kirin-9000e">Kirin 9000e</option>
																								<option value="kirin-9010">Kirin 9010</option>
																								<option value="kirin-9020">Kirin 9020</option>
																						</select>
									</div>
								</li>
								
          {{-- or literally paste your long <li>…</li> list --}}
        </ul>
        {{-- ⭐ end paste --}}

        <div class="small text-muted mt-3">سيتم إرسال هذه الخيارات إلى صفحة <strong>/devices</strong> عبر GET. سنربط الفلاتر بالباك-إند لاحقًا.</div>
      </div>

      <div class="modal-footer d-flex justify-content-between">
        <a href="#" class="btn btn-link text-muted" data-reset-aps>تفريغ الخيارات</a>
        <div class="ms-auto">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">إغلاق</button>
          <button class="btn btn-info text-white">بحث</button>
        </div>
      </div>
    </form>
  </div>
</div>


  @include('frontend.partials.adblock-alert')

  {{-- زر عائم "قارنلي" --}}
  <a href="{{ url('/compare') }}" class="btn btn-info text-white fab-qarinli">
    <i class="bi bi-robot me-1" style="font-size: 1.7rem;"></i>
    {{-- قارنلي --}}
  </a>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('.compare-wrap').forEach(w=>{
    const onScroll=()=>{
      w.classList.toggle('scroll-left', w.scrollLeft>0);
      w.classList.toggle('scroll-right', w.scrollLeft + w.clientWidth < w.scrollWidth);
    };
    onScroll(); w.addEventListener('scroll', onScroll, {passive:true});
  });
});

document.addEventListener('click', function(e){
    if (e.target.matches('[data-reset-aps]')) {
      e.preventDefault();
      document.querySelectorAll('#advancedSearch .aps-select-box').forEach(function(s){
        s.value = '';
      });
    }
  });
  </script>

<script>
(function () {
  const form = document.getElementById('apsForm');
  const go   = document.getElementById('apsGoLink');
  if (!form || !go) return;

  // Collect all inputs/selects with a name and non-empty value
  function buildUrl() {
    const params = new URLSearchParams();
    form.querySelectorAll('select[name], input[name]').forEach(el => {
      if (el.disabled) return;
      const val = (el.value || '').trim();
      if (val !== '') {
        // For checkboxes/radios: only include if checked
        if ((el.type === 'checkbox' || el.type === 'radio') && !el.checked) return;
        params.append(el.name, val);
      }
    });
    const qs = params.toString();
    go.href = form.action + (qs ? ('?' + qs) : '');
  }

  // Update link on any change/typing
  form.addEventListener('change', buildUrl);
  form.addEventListener('input',  buildUrl);

  // If user presses Enter or you keep a submit button, redirect with our built URL
  form.addEventListener('submit', function (e) {
    e.preventDefault();
    buildUrl();
    window.location.assign(go.href);
  });

  // Reset link when clearing
  document.addEventListener('click', function(e){
    if (e.target.matches('[data-reset-aps]')) {
      e.preventDefault();
      form.querySelectorAll('select[name], input[name]').forEach(el => {
        if (el.type === 'checkbox' || el.type === 'radio') el.checked = false;
        else el.value = '';
      });
      buildUrl();
    }
  });

  // Initial
  buildUrl();
})();
</script>

  


  @include('frontend.partials.gdpr-consent')
  @stack('scripts')
  {{-- <script src="{{ asset('public/frontend/layout/js/gdpr-boot.js') }}" defer></script> --}}

</body>

</html>