@extends('frontend.layout.site')
@section('title','المقالات — قارنلي')

@section('content')
@php
  // بيانات مؤقتة
  $allArticles = [
    ['id'=>1,'type'=>'news','title'=>'هاتف Realme جديد بشحن 120W','img'=>asset('public/frontend/assets/img/qarenly/news/c.jpg'),'excerpt'=>'تفاصيل عن البطارية والتصميم.','date'=>'2025-10-05','read'=>'3 دقائق'],
    ['id'=>2,'type'=>'review','title'=>'مراجعة Galaxy A55: بطل الفئة المتوسطة؟','img'=>asset('public/frontend/assets/img/qarenly/phones/l.jpg'),'excerpt'=>'اختبارات الشاشة والكاميرا.','date'=>'2025-09-28','read'=>'8 دقائق'],
    ['id'=>3,'type'=>'guide','title'=>'دليل شراء: أفضل هواتف تحت 10 آلاف','img'=>asset('public/frontend/assets/img/qarenly/news/e.jpg'),'excerpt'=>'ترشيحات حسب الاستخدام.','date'=>'2025-09-20','read'=>'6 دقائق'],
    ['id'=>4,'type'=>'news','title'=>'تسريب صور Galaxy S25','img'=>asset('public/frontend/assets/img/qarenly/news/a.jpg'),'excerpt'=>'كاميرا بدقة أعلى وتصميم مختلف.','date'=>'2025-10-08','read'=>'2 دقائق'],
    ['id'=>5,'type'=>'review','title'=>'مراجعة iPhone 16 — هل التطوير يستحق؟','img'=>asset('public/frontend/assets/img/qarenly/phones/k.jpg'),'excerpt'=>'A18 وتجربة البطارية.','date'=>'2025-10-01','read'=>'9 دقائق'],
    ['id'=>6,'type'=>'guide','title'=>'كيف تختار كاميرا موبايل مناسبة لك','img'=>asset('public/frontend/assets/img/qarenly/news/f.jpg'),'excerpt'=>'الميجا بيكسل ليست كل شيء.','date'=>'2025-09-15','read'=>'7 دقائق'],
  ];

  $type = request('type'); // news|review|guide
  $titleMap = ['news'=>'أخبار','review'=>'مراجعات','guide'=>'أدلة'];
  $filtered = $type ? array_values(array_filter($allArticles, fn($a)=>$a['type']===$type)) : $allArticles;

  // بطل مميز (أحدث خبر/مقال)
  $hero = $filtered[0] ?? $allArticles[0];

  // للمربعات
  $grid = array_values(array_filter($filtered, fn($a)=>$a['id'] !== $hero['id']));
@endphp

<div class="row g-3">
  {{-- العمود الكبير --}}
  <section class="col-lg-8">

    {{-- تبويب الأنواع --}}
    <div class="card mb-3">
      <div class="card-body d-flex flex-wrap gap-2 align-items-center">
        <strong class="me-2">النوع:</strong>
        @php $q = request()->except('page'); @endphp
        <a href="{{ url('/articles') }}" class="btn btn-sm {{ !$type ? 'btn-info text-white':'btn-outline-secondary' }}">الكل</a>
        <a href="{{ url('/articles?'.http_build_query(array_merge($q,['type'=>'news']))) }}" class="btn btn-sm {{ $type==='news'?'btn-info text-white':'btn-outline-secondary' }}">أخبار</a>
        <a href="{{ url('/articles?'.http_build_query(array_merge($q,['type'=>'review']))) }}" class="btn btn-sm {{ $type==='review'?'btn-info text-white':'btn-outline-secondary' }}">مراجعات</a>
        <a href="{{ url('/articles?'.http_build_query(array_merge($q,['type'=>'guide']))) }}" class="btn btn-sm {{ $type==='guide'?'btn-info text-white':'btn-outline-secondary' }}">أدلة</a>
        <span class="ms-auto small text-muted">عدد النتائج: {{ count($filtered) }}</span>
      </div>
    </div>

    {{-- بطل مميز --}}
    <div class="card mb-3">
      <div class="row g-0 align-items-stretch">
        <div class="col-md-6">
          <img src="{{ $hero['img'] }}" alt="{{ $hero['title'] }}" class="w-100 h-100 rounded-start" style="object-fit:cover;min-height:220px" loading="lazy">
        </div>
        <div class="col-md-6">
          <div class="card-body h-100 d-flex flex-column">
            <div class="d-flex align-items-center gap-2 mb-2">
              <span class="badge rounded-pill text-bg-light border">
                {{ $titleMap[$hero['type']] ?? 'مقال' }}
              </span>
              <span class="text-muted small">{{ $hero['date'] }} • {{ $hero['read'] }}</span>
            </div>
            <h5 class="card-title">{{ $hero['title'] }}</h5>
            <p class="card-text text-muted">{{ $hero['excerpt'] }}</p>
            <div class="mt-auto">
              <a href="#" class="btn btn-info text-white btn-sm">اقرأ المزيد</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- شبكة المقالات --}}
    <div class="row g-3">
      @forelse($grid as $a)
        <div class="col-12 col-md-6">
          <div class="card h-100">
            <img src="{{ $a['img'] }}" alt="{{ $a['title'] }}" class="card-img-top" style="height:160px;object-fit:cover" loading="lazy">
            <div class="card-body d-flex flex-column">
              <div class="d-flex align-items-center gap-2 mb-1">
                <span class="badge text-bg-light border">{{ $titleMap[$a['type']] ?? 'مقال' }}</span>
                <span class="text-muted small">{{ $a['date'] }} • {{ $a['read'] }}</span>
              </div>
              <h6 class="card-title mb-1">{{ $a['title'] }}</h6>
              <p class="text-muted small mb-3">{{ $a['excerpt'] }}</p>
              <a href="#" class="btn btn-outline-info btn-sm mt-auto">اقرأ المزيد</a>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12">
          <div class="alert alert-light border">لا توجد مقالات تحت هذا الفلتر حاليًا.</div>
        </div>
      @endforelse
    </div>

    {{-- ترقيم صفحات (وهمي الآن) --}}
    <nav class="mt-3">
      <ul class="pagination pagination-sm justify-content-center mb-0">
        <li class="page-item disabled"><span class="page-link">السابق</span></li>
        <li class="page-item active"><span class="page-link">1</span></li>
        <li class="page-item"><a class="page-link" href="#">2</a></li>
        <li class="page-item"><a class="page-link" href="#">3</a></li>
        <li class="page-item"><a class="page-link" href="#">التالي</a></li>
      </ul>
    </nav>

  </section>

  {{-- العمود الصغير (سايدبار خاص بالمقالات) --}}
  <aside class="col-lg-4">
    {{-- تصنيفات --}}
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title mb-3">التصنيفات</h6>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ url('/articles?type=news') }}" class="btn btn-outline-secondary btn-sm">أخبار</a>
          <a href="{{ url('/articles?type=review') }}" class="btn btn-outline-secondary btn-sm">مراجعات</a>
          <a href="{{ url('/articles?type=guide') }}" class="btn btn-outline-secondary btn-sm">أدلة</a>
        </div>
      </div>
    </div>

    {{-- الأكثر قراءة (استاتيك) --}}
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title mb-3">الأكثر قراءة</h6>
        <div class="vstack gap-3">
          @foreach(array_slice($allArticles,0,3) as $p)
            <a href="#" class="d-flex gap-3 text-decoration-none text-dark">
              <img src="{{ $p['img'] }}" alt="{{ $p['title'] }}" class="rounded" style="width:80px;height:60px;object-fit:cover" loading="lazy">
              <div class="small">
                <div class="fw-semibold">{{ $p['title'] }}</div>
                <div class="text-muted">{{ $p['date'] }}</div>
              </div>
            </a>
          @endforeach
        </div>
      </div>
    </div>

    {{-- إعلان --}}
    <div class="card text-center text-muted p-5">مساحة إعلانية 300×250</div>
  </aside>
</div>
@endsection
