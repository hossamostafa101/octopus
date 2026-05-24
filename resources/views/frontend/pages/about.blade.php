@extends('frontend.layout.site')
@section('title','من نحن — قارنلي')

@section('content')
@php
  $features = [
    ['icon'=>'bi-sliders','title'=>'مقارنة ذكية','desc'=>'قارن بين الأجهزة جنبًا لجنب مع إبراز الفروقات تلقائيًا.'],
    ['icon'=>'bi-funnel','title'=>'فلترة قوية','desc'=>'رشّح النتائج حسب السعر، الرام، البطارية، الكاميرات، والشبكات.'],
    ['icon'=>'bi-newspaper','title'=>'أخبار ومراجعات','desc'=>'ملخّصات سريعة وآراء عملية تساعدك قبل الشراء.'],
    ['icon'=>'bi-heart','title'=>'قائمة المفضّلة','desc'=>'احفظ اختياراتك وارجع لها لاحقًا بسهولة.'],
  ];

  $stats = [
    ['num'=>'+8,000','label'=>'جهاز في قاعدة البيانات'],
    ['num'=>'+1,200','label'=>'مقارنة يومية'],
    ['num'=>'+150','label'=>'مقال ومراجعة'],
    ['num'=>'+50','label'=>'براند'],
  ];

  $faqs = [
    ['q'=>'ما الهدف من قارنلي؟','a'=>'مساعدتك على اتخاذ قرار شراء واعٍ عبر مقارنة المواصفات والأسعار بشكل مبسط وسريع.'],
    ['q'=>'هل الأسعار دقيقة؟','a'=>'نحاول تحديثها دوريًا، لكنها قد تختلف بحسب المتاجر والمنطقة والوقت. يُفضّل التحقق قبل الشراء.'],
    ['q'=>'هل يمكنني حفظ أجهزتي؟','a'=>'نعم، استخدم أيقونة المفضلة <i class="bi bi-heart"></i>، ثم راجعها من صفحة المفضلة.'],
    ['q'=>'كيف أضيف جهازًا للمقارنة؟','a'=>'من بطاقة الجهاز اضغط زر المقارنة <i class="bi bi-sliders"></i>، ثم استخدم الزر العائم "قارنلي" لفتح صفحة المقارنة.'],
  ];
@endphp

{{-- Breadcrumb بسيط --}}
<nav class="small mb-3" aria-label="breadcrumb">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ url('/') }}" class="text-decoration-none">الرئيسية</a></li>
    <li class="breadcrumb-item active" aria-current="page">من نحن</li>
  </ol>
</nav>

<div class="row g-3">
  {{-- المحتوى الرئيسي --}}
  <section class="col-lg-8">
    {{-- Hero / مقدمة --}}
    <div class="card mb-3">
      <div class="row g-0 align-items-stretch">
        <div class="col-md-6">
          <img src="{{ asset('public/frontend/assets/img/qarenly/brand/about-hero.jpg') }}"
               alt="قارنلي" class="w-100 h-100 rounded-start" style="object-fit:cover;min-height:220px" loading="lazy">
        </div>
        <div class="col-md-6">
          <div class="card-body h-100 d-flex flex-column">
            <h1 class="h4 mb-2">قارنلي — قرار الشراء يبدأ من هنا</h1>
            <p class="text-muted mb-3">
              نوفر لك منصة عربية مبسّطة لمقارنة مواصفات وأسعار الهواتف والأجهزة الذكية،
              مع مقالات مختصرة ومراجعات عملية تساعدك تختار المناسب لاحتياجك وميزانيتك.
            </p>
            <ul class="small text-muted mb-4">
              <li>واجهة عربية، سريعة وخفيفة.</li>
              <li>مقارنات دقيقة مع إبراز الاختلافات.</li>
              <li>فلترة متقدمة للوصول لأفضل الخيارات.</li>
            </ul>
            <div class="mt-auto">
              <a href="{{ url('/devices') }}" class="btn btn-info text-white btn-sm">تصفّح الأجهزة</a>
              <a href="{{ url('/compare') }}" class="btn btn-outline-info btn-sm">ابدأ المقارنة</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- لماذا قارنلي --}}
    <div class="card mb-3">
      <div class="card-body">
        <h2 class="h5 mb-3">لماذا قارنلي؟</h2>
        <div class="row g-3">
          @foreach($features as $f)
            <div class="col-12 col-md-6">
              <div class="border rounded p-3 h-100 d-flex gap-3">
                <div class="text-info fs-4"><i class="bi {{ $f['icon'] }}"></i></div>
                <div>
                  <div class="fw-semibold">{{ $f['title'] }}</div>
                  <div class="text-muted small">{{ $f['desc'] }}</div>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- أسئلة شائعة --}}
    <div class="card mb-3">
      <div class="card-body">
        <h2 class="h5 mb-3">أسئلة شائعة</h2>
        <div class="accordion accordion-flush" id="faqAcc">
          @foreach($faqs as $i=>$f)
            <div class="accordion-item">
              <h2 class="accordion-header" id="fq{{$i}}">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fc{{$i}}">
                  {{ $f['q'] }}
                </button>
              </h2>
              <div id="fc{{$i}}" class="accordion-collapse collapse" data-bs-parent="#faqAcc">
                <div class="accordion-body small text-muted">{!! $f['a'] !!}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- تواصل معنا --}}
    <div class="card">
      <div class="card-body">
        <h2 class="h5 mb-3">تواصل معنا</h2>
        <p class="text-muted small">
          لديك اقتراح أو وجدت خطأ؟ يسعدنا سماع رأيك. راسلنا من خلال صفحة
          <a href="{{ url('/contact') }}" class="link-secondary text-decoration-none">اتصل بنا</a>.
        </p>
        <a href="{{ url('/contact') }}" class="btn btn-outline-info btn-sm">اتصل بنا</a>
      </div>
    </div>
  </section>

  {{-- العمود الصغير --}}
  <aside class="col-lg-4">
    {{-- أرقام سريعة --}}
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title mb-3">أرقام سريعة</h6>
        <div class="row g-2 text-center">
          @foreach($stats as $s)
            <div class="col-6">
              <div class="border rounded p-3 h-100">
                <div class="fw-bold">{{ $s['num'] }}</div>
                <div class="small text-muted">{{ $s['label'] }}</div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    {{-- سياسة الخصوصية / الشروط --}}
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title mb-2">لمزيد من المعلومات</h6>
        <ul class="small mb-0">
          <li><a href="{{ url('/privacy') }}" class="link-secondary text-decoration-none">سياسة الخصوصية</a></li>
          <li><a href="{{ url('/about') }}#faq" class="link-secondary text-decoration-none">الأسئلة الشائعة</a></li>
        </ul>
      </div>
    </div>

    {{-- إعلان --}}
    <div class="card text-center text-muted p-5">مساحة إعلانية 300×250</div>
  </aside>
</div>
@endsection
