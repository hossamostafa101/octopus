@extends('frontend.layout.site')
@section('title','تفاصيل الجهاز — قارنلي')

@push('head')
<style>
/* ===== Device Details — UI Polish ===== */
.device-hero{
  background:
    radial-gradient(1100px 420px at 100% -40%, rgba(13,202,240,.16), transparent 65%),
    radial-gradient(900px 380px at -40% 120%, rgba(132,94,247,.14), transparent 70%),
    linear-gradient(180deg, #fff, #f8f9fb);
  border:1px solid #e9ecef; border-radius:1rem; padding:1rem;
}
.device-hero .title{ font-weight:800; letter-spacing:.2px; }
.grad-text{
  background:linear-gradient(90deg,#0dcaf0, #845ef7 55%, #f06595);
  -webkit-background-clip:text; background-clip:text; color:transparent;
}
.price-chip{
  background:linear-gradient(135deg,#0dcaf0,#27a7c9);
  color:#fff; padding:.3rem .6rem; border-radius:.6rem; font-weight:700;
  box-shadow:0 8px 20px rgba(13,202,240,.28);
}
.badge-soft{ background:#f8f9fa; border:1px solid #eef0f2; }

/* Gallery */
.img-stage{ background:#0b0c0d08; border:1px solid #e9ecef; border-radius:.75rem; padding:.5rem; }
.img-stage .img-main{
  width:100%; height:360px; object-fit:contain; background:#fff; border-radius:.5rem;
}
.thumbs{ display:flex; gap:.5rem; overflow:auto; padding:.2rem; }
.thumb{
  width:70px; height:70px; object-fit:contain; background:#fff;
  border:1px solid #e9ecef; border-radius:.5rem; cursor:pointer;
  transition:border-color .12s, transform .12s, box-shadow .12s;
}
.thumb:hover{ transform:translateY(-1px); }
.thumb.active{ border-color:#0dcaf0; box-shadow:0 0 0 .15rem rgba(13,202,240,.25); }

/* Options */
.color-pill{ border:1px solid #dee2e6; background:#fff; border-radius:2rem; padding:.15rem .6rem; font-size:.8rem; }
.storage-choice .btn-check + label{ border:1px solid #dee2e6; }
.storage-choice .btn-check:checked + label{ border-color:#0dcaf0; background:#e7f7fb; }

/* Quick Specs */
.quick-spec{ border:1px solid #eef0f2; border-radius:.6rem; padding:.55rem .65rem; }
.quick-spec .k{ color:#6c757d; font-size:.8rem; }
.quick-spec .v{ font-weight:700; font-size:.92rem; }

/* Specs table zebra */
.table-sm tbody tr:nth-child(even) td{ background:#fcfdff; }

/* Similar */
.similar-card img{ background:#fff; object-fit:contain; }

/* Minor */
.action-bar .btn{ white-space:nowrap; }
@media (max-width: 575.98px){
  .img-stage .img-main{ height:300px; }
}
</style>
@endpush

@section('content')
@php
  // ===== بيانات استاتيك للديمو =====
  $device = [
    'slug'   => 'iphone-15-pro',
    'name'   => 'iPhone 15 Pro',
    'brand'  => 'Apple',
    'rating' => 4.6,            // اختياري
    'price'  => '$999',         // تقديري/استاتيك
    'colors' => ['Titanium','Black','Blue','White'],
    'storage'=> ['128GB','256GB','512GB','1TB'],
    'images' => [
      asset('public/frontend/assets/img/qarenly/phones/e.jpg'),
      asset('public/frontend/assets/img/qarenly/phones/b.jpg'),
      asset('public/frontend/assets/img/qarenly/phones/k.jpg'),
    ],
    'badges' => ['5G','IP68','120Hz'],
    'key_specs' => [
      'الشاشة'   => '6.1" LTPO OLED • 120Hz',
      'المعالج'  => 'Apple A17 Pro',
      'الرام'    => '8GB',
      'التخزين'  => '128–1TB',
      'الكاميرا' => '48MP ثلاثية • 4K@60',
      'البطارية' => '3274mAh • MagSafe 15W',
    ],
    // جدول المواصفات (مجمّع)
    'specs' => [
      'الشاشة' => [
        'النوع'   => 'LTPO Super Retina XDR OLED',
        'المقاس'  => '6.1"',
        'الدقة'   => '1179×2556',
        'التردد'  => '120Hz (ProMotion)',
        'الحماية' => 'Ceramic Shield',
      ],
      'المنصة' => [
        'المعالج'        => 'Apple A17 Pro (3nm)',
        'المعالج الرسومي' => 'Apple GPU (6-core)',
        'النظام'          => 'iOS 17 (قابل للتحديث)',
      ],
      'الذاكرة' => [
        'الرام'        => '8GB',
        'التخزين'     => '128/256/512GB/1TB NVMe',
        'بطاقة الذاكرة' => 'لا يدعم',
      ],
      'الكاميرا' => [
        'الخلفية'   => '48MP رئيسية + 12MP تليفوتو + 12MP ألتراوايد',
        'الأمامية'  => '12MP',
        'الفيديو'    => '4K@60 (Dolby Vision)',
        'ميزات'     => 'ProRAW, Cinematic',
      ],
      'الصوت' => [
        'مكبرات'      => 'ستيريو',
        'مدخل 3.5مم'  => 'لا',
      ],
      'الاتصالات' => [
        '5G'         => 'نعم',
        'Wi-Fi'      => 'Wi-Fi 6E',
        'Bluetooth'  => '5.3',
        'NFC'        => 'نعم',
        'GPS'        => 'ثنائي التردد',
      ],
      'البطارية' => [
        'السعة'          => '3274mAh',
        'شحن سلكي'       => '20W',
        'لاسلكي'         => 'MagSafe 15W',
        'شحن عكسي'       => 'لا',
      ],
      'الهيكل' => [
        'الأبعاد'     => '146.6 × 70.6 × 8.3 مم',
        'الوزن'       => '187 جم',
        'المواد'      => 'Titanium frame',
        'مقاومة الماء' => 'IP68',
      ],
      'آخر' => [
        'المنافذ' => 'USB-C',
        'الأمان'  => 'Face ID',
      ],
    ],
    // محتوى مرتبط (استاتيك)
    'related_news' => [
      ['title'=>'تحديث iOS جديد يحسّن الأداء','img'=>asset('public/frontend/assets/img/qarenly/news/b.jpg')],
      ['title'=>'مقارنة كاميرا ضد Galaxy S23','img'=>asset('public/frontend/assets/img/qarenly/news/c.jpg')],
    ],
    'related_reviews' => [
      ['title'=>'مراجعة الأداء والحرارة','img'=>asset('public/frontend/assets/img/qarenly/phones/k.jpg')],
    ],
    'similar' => [
      ['slug'=>'iphone-15','name'=>'iPhone 15','img'=>asset('public/frontend/assets/img/qarenly/phones/b.jpg'), 'price'=>'$799'],
      ['slug'=>'galaxy-s23','name'=>'Galaxy S23','img'=>asset('public/frontend/assets/img/qarenly/phones/h.jpg'), 'price'=>'$799'],
      ['slug'=>'nothing-2a','name'=>'Nothing Phone (2a)','img'=>asset('public/frontend/assets/img/qarenly/phones/j.jpg'), 'price'=>'$450'],
    ],
  ];
@endphp

{{-- مسار تنقّل (Breadcrumb) --}}
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb mb-0">
    <li class="breadcrumb-item"><a href="{{ url('/') }}">الرئيسية</a></li>
    <li class="breadcrumb-item"><a href="{{ url('/devices') }}">الأجهزة</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $device['name'] }}</li>
  </ol>
</nav>

<div class="row g-3">
  {{-- العمود الأيسر: صور + ملخص + شراء/مقارنة --}}
  <section class="col-lg-5">
    <div class="card mb-3">
      <div class="card-body">
        <div class="device-hero">
          <div class="d-flex align-items-start justify-content-between mb-2">
            <div>
              <h1 class="h5 title mb-1"><span class="grad-text">{{ $device['name'] }}</span></h1>
              <div class="text-muted small">{{ $device['brand'] }}</div>
              @if($device['rating'])
                <div class="mt-1">
                  @for($i=1;$i<=5;$i++)
                    <i class="bi {{ $i <= floor($device['rating']) ? 'bi-star-fill text-warning' : ($i-0.5 <= $device['rating'] ? 'bi-star-half text-warning' : 'bi-star text-warning') }}"></i>
                  @endfor
                  <span class="small text-muted">({{ $device['rating'] }})</span>
                </div>
              @endif
            </div>
            <div class="price-chip">{{ $device['price'] }}</div>
          </div>

          {{-- Gallery --}}
          <div class="img-stage position-relative">
            <button id="zoomBtn" type="button" class="btn btn-light btn-sm position-absolute"
                    style="inset-inline-start:8px; inset-block-start:8px" aria-label="تكبير">
              <i class="bi bi-arrows-fullscreen"></i>
            </button>
            <img id="mainImg" src="{{ $device['images'][0] }}" alt="{{ $device['name'] }}" class="img-main">
          </div>
          <div class="thumbs mt-2">
            @foreach($device['images'] as $i=>$img)
              <img src="{{ $img }}" data-thumb data-src="{{ $img }}"
                   class="thumb {{ $i===0 ? 'active' : '' }}" alt="thumb {{ $i }}">
            @endforeach
          </div>

          {{-- Badges --}}
          <div class="mt-3 d-flex flex-wrap gap-2">
            @foreach($device['badges'] as $b)
              <span class="badge badge-soft rounded">{{ $b }}</span>
            @endforeach
          </div>

          {{-- Colors / Storage --}}
          <div class="mt-3">
            <div class="small text-muted mb-1">الألوان</div>
            <div class="d-flex flex-wrap gap-2">
              @foreach($device['colors'] as $c)
                <span class="color-pill">{{ $c }}</span>
              @endforeach
            </div>
          </div>
          <div class="mt-2">
            <div class="small text-muted mb-1">السعة</div>
            <div class="storage-choice d-flex flex-wrap gap-2">
              @foreach($device['storage'] as $i=>$s)
                <input type="radio" class="btn-check" name="storage" id="st{{ $i }}" {{ $i===0?'checked':'' }}>
                <label class="btn btn-sm bg-white" for="st{{ $i }}">{{ $s }}</label>
              @endforeach
            </div>
          </div>

          {{-- Actions --}}
          <div class="action-bar d-flex align-items-center justify-content-between mt-3">
            <a href="{{ url('/compare?d[]='.$device['slug']) }}" class="btn btn-outline-secondary">
              <i class="bi bi-sliders"></i> أضف للمقارنة
            </a>
            <div class="d-flex gap-2">
              <button type="button" class="btn btn-outline-secondary"><i class="bi bi-heart"></i></button>
              <button type="button" class="btn btn-outline-secondary"><i class="bi bi-share"></i></button>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- أخبار/مراجعات مرتبطة مختصرة --}}
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-2">آخر الأخبار عن {{ $device['name'] }}</h6>
        <div class="row g-2">
          @foreach($device['related_news'] as $n)
            <div class="col-12">
              <a href="#" class="d-flex gap-2 text-decoration-none text-dark">
                <img src="{{ $n['img'] }}" class="rounded" style="width:90px;height:56px;object-fit:cover" alt="">
                <div class="small">{{ $n['title'] }}</div>
              </a>
            </div>
          @endforeach
        </div>

        <hr>
        <h6 class="card-title mb-2">مراجعات</h6>
        @foreach($device['related_reviews'] as $r)
          <a href="#" class="d-flex gap-2 text-decoration-none text-dark">
            <img src="{{ $r['img'] }}" class="rounded" style="width:90px;height:56px;object-fit:cover" alt="">
            <div class="small">{{ $r['title'] }}</div>
          </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- العمود الأيمن: المواصفات + أقسام --}}
  <section class="col-lg-7">
    <div class="card mb-3">
      <div class="card-body">
        {{-- تبويبات: ملخص / مواصفات / مقالات --}}
        <ul class="nav nav-tabs" id="devTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-summary" type="button" role="tab">الملخص</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button" role="tab">المواصفات</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-articles" type="button" role="tab">مقالات/أدلة</button>
          </li>
        </ul>

        <div class="tab-content pt-3">
          {{-- تبويب الملخص --}}
          <div class="tab-pane fade show active" id="tab-summary" role="tabpanel">
            <div class="row g-3">
              @foreach($device['key_specs'] as $k=>$v)
                <div class="col-6 col-md-4">
                  <div class="quick-spec h-100">
                    <div class="k">{{ $k }}</div>
                    <div class="v">{{ $v }}</div>
                  </div>
                </div>
              @endforeach
            </div>
            <div class="alert alert-info mt-3 small mb-0">
              هذه بيانات استعراضية. سيتم جلب المواصفات من قاعدة البيانات وربطها لاحقًا.
            </div>
          </div>

          {{-- تبويب المواصفات --}}
          <div class="tab-pane fade" id="tab-specs" role="tabpanel">
            <div class="accordion" id="specsAcc">
              @foreach($device['specs'] as $group=>$rows)
                @php $gid = 'g'.md5($group); @endphp
                <div class="accordion-item">
                  <h2 class="accordion-header" id="h{{ $gid }}">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c{{ $gid }}">
                      {{ $group }}
                    </button>
                  </h2>
                  <div id="c{{ $gid }}" class="accordion-collapse collapse" data-bs-parent="#specsAcc">
                    <div class="accordion-body p-0">
                      <table class="table mb-0 table-sm">
                        <tbody>
                        @foreach($rows as $k=>$v)
                          <tr>
                            <th style="width:30%">{{ $k }}</th>
                            <td>{{ $v }}</td>
                          </tr>
                        @endforeach
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          {{-- تبويب مقالات/أدلة --}}
          <div class="tab-pane fade" id="tab-articles" role="tabpanel">
            <div class="vstack gap-2">
              <a href="#" class="text-decoration-none">
                أفضل إعدادات تصوير لـ {{ $device['name'] }}
              </a>
              <a href="#" class="text-decoration-none">
                دليل الانتقال من أندرويد إلى iOS — تجربة واقعية
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- أجهزة مشابهة --}}
    <div class="card">
      <div class="card-body">
        <h6 class="card-title mb-2">أجهزة مشابهة</h6>
        <div class="row g-3">
          @foreach($device['similar'] as $s)
            <div class="col-6 col-md-4">
              <div class="card h-100 similar-card">
                <a href="{{ url('/devices/'.$s['slug']) }}" class="text-decoration-none text-dark">
                  <img src="{{ $s['img'] }}" class="card-img-top" style="height:160px;object-fit:contain;background:#fff" alt="">
                </a>
                <div class="card-body p-2">
                  <div class="fw-semibold small">{{ $s['name'] }}</div>
                  <div class="text-muted small">{{ $s['price'] }}</div>
                </div>
                <div class="card-footer bg-white d-flex justify-content-between">
                  <a href="{{ route('compare.show', ['d' => [$device->id]]) }}"
   class="btn btn-outline-info btn-sm">
  قارن
</a>
                  <a href="{{ url('/devices/'.$s['slug']) }}" class="btn btn-info btn-sm text-white">عرض</a>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>
</div>

{{-- زر عائم للمقارنة --}}
<a href="{{ url('/compare?d[]='.$device['slug']) }}" class="btn btn-info text-white"
   style="position:fixed;inset-inline-end:16px;inset-block-end:16px;z-index:1050;border-radius:999px;box-shadow:0 8px 24px rgba(13,202,240,.35);">
  <i class="bi bi-sliders me-1"></i> قارنلي
</a>

{{-- Zoom Modal --}}
<div class="modal fade" id="zoomModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark">
      <div class="modal-body p-1">
        <img id="zoomImg" src="{{ $device['images'][0] }}" class="w-100" style="max-height:80vh;object-fit:contain">
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
  const main = document.getElementById('mainImg');
  document.querySelectorAll('[data-thumb]').forEach(el=>{
    el.addEventListener('click', ()=>{
      main.src = el.getAttribute('data-src') || el.src;
      document.querySelectorAll('.thumb.active').forEach(t=>t.classList.remove('active'));
      el.classList.add('active');
    });
  });

  const zoomBtn = document.getElementById('zoomBtn');
  if(zoomBtn){
    zoomBtn.addEventListener('click', ()=>{
      const modalImg = document.getElementById('zoomImg');
      modalImg.src = main.src;
      const m = new bootstrap.Modal(document.getElementById('zoomModal'));
      m.show();
    });
  }
});
</script>
@endpush
