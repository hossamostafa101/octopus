@extends('frontend.layout.site')
@section('title', __('messages.home').' — '.__('messages.site_name'))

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

@endphp

<div class="row g-3">
    {{-- العمود الثالث للإعلانات (يظهر من lg+) order-lg-1--}}
    <aside class="col-lg-2 d-none d-lg-block ">
        <div class="ad-col-sticky">

            {{-- سكاي-سير 300×600 (أو 160×600) --}}
            {{-- <div class="ad-box p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.sidebar'), // أنشئ Slot مخصّص للسكاي-سير إن رغبت
                'style' => 'display:block;min-height:600px;min-width:300px;margin:auto',
                'format' => 'rectangle' // أو 'auto' حسب إعدادك
                ])
            </div> --}}

            {{-- مستطيل إضافي 300×250 أسفل السكاي-سير --}}
            {{-- <div class="ad-box p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.sidebar'),
                'style' => 'display:block;min-height:250px;min-width:300px;margin:auto',
                'format' => 'rectangle'
                ])
            </div> --}}

            {{-- بنر صغير اختياري 300×100 --}}
            <div class="ad-box p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.home_top'),
                'style' => 'display:block;min-height:100px;min-width:300px;margin:auto',
                'format' => 'auto'
                ])
            </div>

        </div>
    </aside>
    {{-- العمود الكبير --}}
    {{-- العمود الكبير --}}
    <section class="col-lg-7 z-1">

        @if(!empty($deals))
  <div class="section-card mb-3">
    <div class="section-head">
      <div class="head-left">
        <div class="icon-pill"><i class="bi bi-bag-check-fill"></i></div>
        <h5 class="section-title">{{ __('messages.section.deals_today') }}</h5>
      </div>
      <div><a href="{{ url('/deals') }}" class="link-info text-decoration-none small">{{ __('messages.more') }}</a></div>
    </div>

    @php
      $fmt = function($n){ return number_format((float)$n, 2); };
    @endphp

    <div class="section-body">
      <div class="row g-3 row-cols-1 row-cols-md-2 row-cols-lg-3">
        @foreach($deals as $d)
          @php
            $currency = $d['currency'] ?? '$';
            $hasDiscount = !empty($d['old']) && !empty($d['discount']);
          @endphp

          <div class="col">
            <a href="{{ $d['link'] }}" class="text-decoration-none" target="_blank" rel="nofollow sponsored noopener">
              <div class="deal-card h-100">
                {{-- الصورة + الشارات --}}
                <div class="deal-thumb">
                  <div class="ratio">
                    <img src="{{ $d['image'] }}" alt="{{ $d['title'] }}" loading="lazy">
                  </div>
                  @if($hasDiscount)
                    <span class="deal-badge-discount">-{{ $d['discount'] }}%</span>
                  @endif
                  <span class="vendor-pill">
                    @if(($d['vendor'] ?? '')==='amazon')
                      <img src="https://upload.wikimedia.org/wikipedia/commons/a/a9/Amazon_logo.svg" alt="Amazon" style="height:14px" referrerpolicy="no-referrer">
                    @else
                      {{ ucfirst($d['vendor'] ?? 'Store') }}
                    @endif
                  </span>
                </div>

                {{-- المحتوى --}}
                <div class="p-3 d-flex flex-column gap-1">
                  <h6 class="mb-1 clamp-2">
                    <span class="deal-title">{{ $d['title'] }}</span>
                  </h6>
                  @if(!empty($d['subtitle']))
                    <div class="deal-meta clamp-2">{{ $d['subtitle'] }}</div>
                  @endif
                  @if(!empty($d['variant']))
                    <div class="deal-meta">{{ $d['variant'] }}</div>
                  @endif

                  {{-- السعر --}}
                  <div class="mt-2 d-flex justify-content-between align-items-end">
                    <div class="small text-muted"></div>
                    <div class="price-wrap">
                      <div class="price-new">{{ $currency }} {{ $fmt($d['price']) }}</div>
                      @if(!empty($d['old']))
                        <div class="price-old small">
                          <s>{{ $currency }} {{ $fmt($d['old']) }}</s>
                          @if(!empty($d['discount'])) <span class="ms-1 text-danger">-{{ $d['discount'] }}%</span> @endif
                        </div>
                      @endif
                    </div>
                  </div>
                </div>

              </div>
            </a>
          </div>
        @endforeach
      </div>
    </div>
  </div>
@endif




        {{-- الأكثر مقارنة --}}
       @php $ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png'); @endphp

@if(!empty($mostCompared))
<div class="card mb-3 q-section">
  {{-- هيدر الكارت القياسي --}}
  <div class="card-header bg-white border-0 py-2 px-3 d-flex justify-content-between align-items-center position-relative">
    <div class="d-flex align-items-center gap-2">
      <span class="q-icon-pill">
        <i class="bi bi-sliders2-vertical"></i>
      </span>
      <h5 class="mb-0 fs-6">الأكثر مقارنة</h5>
    </div>
    <a href="{{ route('compares.index') }}" class="small link-info text-decoration-none">المزيد من المقارنات</a>
  </div>

  {{-- جسم الكارت --}}
  <div class="card-body pt-0 position-relative">
    <div class="row g-3">
      @foreach($mostCompared as $pair)
        @php
          $href = $pair['url'] ?? url('/compare');
          $aImg = $pair['a_img'] ?? $ph;
          $bImg = $pair['b_img'] ?? $ph;
        @endphp
        <div class="col-12 col-md-6">
          <a href="{{ $href }}" class="text-decoration-none text-dark">
            <div class="compare-tile gradient h-100">
              <div class="vs-stage mb-2">
                <span class="vs-line"></span>
                <img src="{{ $aImg }}" alt="{{ $pair['a'] ?? '' }}" class="rounded phone-img" loading="lazy">
                <div class="vs-badge">VS</div>
                <img src="{{ $bImg }}" alt="{{ $pair['b'] ?? '' }}" class="rounded phone-img" loading="lazy">
              </div>
              <div class="d-flex align-items-center justify-content-between flex-nowrap fw-semibold small" style="min-width:0">
                <span class="grad-text text-truncate me-2" style="min-width:0">{{ $pair['a'] ?? '—' }}</span>
                <span class="grad-text text-truncate ms-2" style="min-width:0">{{ $pair['b'] ?? '—' }}</span>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</div>
@endif



{{-- 2) مراجعات --}}
@if($reviews->count())
<div class="card mb-3 q-section">
  <div class="card-header bg-white border-0 py-2 px-3 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <span class="q-icon-pill"><i class="bi bi-star-fill"></i></span>
      <h5 class="mb-0 fs-6">{{ __('messages.section.reviews') }}</h5>
    </div>
    <a href="{{ url('/reviews') }}" class="link-info text-decoration-none small">
      {{ __('messages.more') }}
    </a>
  </div>

  <div class="card-body pt-0">
    <div class="row g-3 row-cols-1 row-cols-md-2">
      @foreach($reviews as $r)
        @php
          $href = $r->slug ? url('/reviews/'.$r->slug) : '#';
        @endphp

        <div class="col">
          <a href="{{ $href }}" class="text-decoration-none">
            <div class="card-neo h-100">
              <div class="ratio-16x9 position-relative">
                <img src="{{ $r->cover }}" alt="{{ $r->title }}" loading="lazy">
                <span class="badge-soft position-absolute top-0 start-0 m-2">
                  <i class="bi bi-star-fill text-warning me-1"></i> {{ __('messages.review') }}
                </span>
              </div>

              <div class="p-3">
                <h6 class="mb-1 clamp-2">
                  <span class="title-link">{{ $r->title }}</span>
                </h6>

                @if(!empty($r->subtitle))
                  <div class="text-muted small clamp-2">
                    {{ $r->subtitle }}
                  </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-2">
                  @if(!is_null($r->rating))
                    <span class="badge text-bg-light">
                      <i class="bi bi-star-fill text-warning me-1"></i>
                      {{ number_format((float)$r->rating,1) }}/10
                    </span>
                  @else
                    <span class="meta">—</span>
                  @endif

                  <span class="small text-decoration-underline">
                    {{ __('messages.label.read_review') }}
                    <i class="bi bi-arrow-left-short"></i>
                  </span>
                </div>
              </div>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</div>
@else
<div class="card mb-3 q-section">
  <div class="card-header bg-white border-0 py-2 px-3 d-flex align-items-center gap-2">
    <span class="q-icon-pill"><i class="bi bi-star-fill"></i></span>
    <h5 class="mb-0 fs-6">{{ __('messages.section.reviews') }}</h5>
  </div>
  <div class="card-body pt-0 text-muted small">
    {{ __('messages.empty.no_reviews') }}
  </div>
</div>
@endif








        {{-- 3) إعلان --}}
        <div class="card mb-3">
            <div class="card-body p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.home_top'),
                'style' => 'display:block;min-height:90px',
                'format' => 'auto',
                'full' => true,
                ])
            </div>
        </div>


        {{-- 4) أخبار --}}
        @php
  // دالة زمن القراءة
  $readTime = function($text){
      $mins = max(1, ceil(str_word_count(strip_tags((string)$text)) / 220));
      return __('messages.read_time', ['n' => $mins]);
  };

  $ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
@endphp

<div class="card mb-3 q-section">
  {{-- هيدر الكارت --}}
  <div class="card-header bg-white border-0 py-2 px-3 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <span class="q-icon-pill" style="background:#feeceb;border-color:#ffdcdc;color:#d63939">
        <i class="bi bi-lightning-charge-fill"></i>
      </span>
      <h5 class="mb-0 fs-6">{{ __('messages.section.news') }}</h5>
    </div>
    <a href="{{ url('/news') }}" class="link-info text-decoration-none small">{{ __('messages.more') }}</a>
  </div>

  {{-- الجسم --}}
  <div class="card-body pt-0">
    <div class="row g-3 row-cols-1 row-cols-md-2">
      @forelse($news as $n)
        @php
          $cover = $n->cover_url ?: $ph;
          // published_at قد تكون Carbon أو نص؛ نتعامل مع الحالتين
          $dateText = '';
          if (!empty($n->published_at)) {
            $dateText = $n->published_at instanceof \Carbon\Carbon
              ? $n->published_at->format('Y-m-d')
              : (new \Carbon\Carbon($n->published_at))->format('Y-m-d');
          }
        @endphp

        <div class="col">
          <a href="{{ url('/news/'.$n->slug) }}" class="text-decoration-none">
            <div class="card-neo h-100">
              <div class="ratio-16x9 position-relative">
                <img src="{{ $cover }}" alt="{{ $n->title }}" loading="lazy">
                <span class="badge-soft position-absolute top-0 start-0 m-2">
                  <i class="bi bi-lightning-charge-fill text-danger me-1"></i> {{ __('messages.news_item') }}
                </span>
              </div>

              <div class="p-3">
                <h6 class="mb-1 clamp-2"><span class="title-link">{{ $n->title }}</span></h6>

                <p class="text-muted mb-2 clamp-2">
                  {{ \Illuminate\Support\Str::limit($n->excerpt ?: strip_tags($n->body ?? ''), 160) }}
                </p>

                <div class="meta d-flex gap-3 small">
                  @if($dateText)
                    <span><i class="bi bi-calendar-event me-1"></i>{{ $dateText }}</span>
                  @endif
                  <span><i class="bi bi-clock me-1"></i>{{ $readTime($n->body ?? $n->excerpt) }}</span>
                </div>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12 text-muted small">{{ __('messages.empty.no_news','لا توجد أخبار منشورة حاليًا.') }}</div>
      @endforelse
    </div>
  </div>
</div>



        {{-- 5) إعلان ثاني --}}
        <div class="card mb-3">
            <div class="card-body p-2">
                @include('frontend.partials.adsense', [
                'slot' => config('services.adsense.slots.home_top'),
                'style' => 'display:block;min-height:90px',
                'format' => 'auto',
                'full' => true,
                ])
            </div>
        </div>


        {{-- 7) مقالات --}}
       @php
  $ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
  $readTime = function($text){
      $mins = max(1, ceil(str_word_count(strip_tags((string)$text)) / 220));
      return __('messages.read_time', ['n' => $mins]); // مثال: "قراءة 3 دقائق"
  };
@endphp

<div class="card mb-3 q-section">
  {{-- الهيدر --}}
  <div class="card-header bg-white border-0 py-2 px-3 d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-2">
      <span class="q-icon-pill"><i class="bi bi-journal-text"></i></span>
      <h5 class="mb-0 fs-6">{{ __('messages.section.articles') }}</h5>
    </div>
    <a href="{{ route('articles.index') }}" class="link-info text-decoration-none small">{{ __('messages.more') }}</a>
  </div>

  {{-- الجسم --}}
  <div class="card-body pt-0">
    <div class="row g-3 row-cols-1 row-cols-md-2">
      @forelse($articles as $a)
        @php
          $cover = $a->cover_url ?? $ph;
          $dateText = '';
          if (!empty($a->published_at)) {
            $dateText = $a->published_at instanceof \Carbon\Carbon
              ? $a->published_at->format('Y-m-d')
              : (new \Carbon\Carbon($a->published_at))->format('Y-m-d');
          }
        @endphp

        <div class="col">
          <a href="{{ route('articles.show',$a->slug) }}" class="text-decoration-none">
            <div class="card-neo h-100">
              <div class="ratio-16x9 position-relative">
                <img src="{{ $cover }}" alt="{{ $a->title }}" loading="lazy">
                <span class="badge-soft position-absolute top-0 start-0 m-2">
                  <i class="bi bi-journal-text me-1"></i> {{ __('messages.article') }}
                </span>
              </div>

              <div class="p-3">
                <h6 class="mb-1 clamp-2"><span class="title-link">{{ $a->title }}</span></h6>
                <p class="text-muted mb-2 clamp-2">
                  {{ \Illuminate\Support\Str::limit($a->excerpt ?: strip_tags($a->body ?? ''), 160) }}
                </p>

                <div class="meta d-flex gap-3 small">
                  @if($dateText)
                    <span><i class="bi bi-calendar-event me-1"></i>{{ $dateText }}</span>
                  @endif
                  <span><i class="bi bi-clock me-1"></i>{{ $readTime($a->body ?? $a->excerpt) }}</span>
                </div>
              </div>
            </div>
          </a>
        </div>
      @empty
        <div class="col-12 text-muted small">{{ __('messages.empty.no_articles','لا توجد مقالات منشورة حاليًا.') }}</div>
      @endforelse
    </div>
  </div>
</div>


    </section>

    {{-- العمود الصغير (كما اتفقنا سابقًا) --}}
    <aside class="col-lg-3">
        {{-- البحث --}}
        {{-- resources/views/frontend/partials/home-search.blade.php --}}
<div class="card x-search mb-3">
  <div class="card-body">
    <div class="d-flex align-items-center justify-content-between mb-2">
      <h6 class="card-title mb-0">{{ __('messages.search.title') }}</h6>
      <small class="text-white-50 d-none d-sm-inline">/ or Ctrl/⌘+K</small>
    </div>

    <form action="{{ url('/search') }}" method="get" autocomplete="off" class="position-relative">
      <div class="search-wrap">
        <i class="bi bi-search search-icon"></i>

        <input id="homeSearch"
               name="q"
               type="search"
               class="form-control search-input"
               placeholder="{{ __('messages.search.device_placeholder') }}"
               role="combobox"
               aria-expanded="false"
               aria-controls="searchSuggest"
               data-adv-modal="#advancedSearch" />

        <button type="button" class="btn btn-light adv-btn d-none d-md-inline-flex"
                data-open-adv>
          <i class="bi bi-sliders me-1"></i>{{ __('messages.more') }}
        </button>
      </div>

      {{-- Suggestions (trending + recents) --}}
      <div id="searchSuggest" class="suggest" role="listbox" aria-label="Suggestions">
        <div class="s-group" data-section="trending">
          <div class="s-title">{{ __('messages.trending') ?? 'Trending' }}</div>
          {{-- seed a few; JS will filter as user types --}}
          @foreach([
            'iPhone 16 Pro','Galaxy S24 Ultra','Pixel 9','Xiaomi 14T',
            'OnePlus 13','Redmi Note 13 Pro','Realme GT 7','vivo X200'
          ] as $t)
            <button type="button" class="s-item" data-q="{{ $t }}">
              <i class="bi bi-lightning-charge me-2"></i>{{ $t }}
            </button>
          @endforeach
        </div>

        <div class="s-group d-none" data-section="recents">
          <div class="s-title">{{ __('messages.recent') ?? 'Recent' }}</div>
          <div class="s-recent"></div>
        </div>
      </div>
    </form>

    {{-- quick chips (optional – adjust targets as you like) --}}
    {{-- <div class="quick-row">
      <a class="chip" href="{{ url('/devices?os[]=Android') }}">Android</a>
      <a class="chip" href="{{ url('/devices?os[]=iOS') }}">iOS</a>
      <a class="chip" href="{{ url('/devices?five_g=1') }}">5G</a>
      <a class="chip" href="{{ url('/devices?ram_min=12') }}">12GB+ RAM</a>
      <a class="chip" href="{{ url('/devices?display_refresh_hz=120') }}">120Hz</a>
    </div> --}}
  </div>
</div>

        <div class="card mb-3 phone-finder-compact" style="border-color: #e9ecef">
      <div class="card-header">
        <div class="title"><i class="bi bi-filter-circle"></i><span>{{ __('messages.finder.title') ?? __('messages.finder.title','PHONE FINDER') }}</span></div>
      </div>

      <div class="card-body">
        <div class="brands-grid justify-items-center" style="justify-items: center">
          @foreach($brands as $b)
            <a href="{{ url('/devices?q=&brand%5B%5D='.$b['slug']) }}" class="brand-tile" title="{{ $b['name'] }}">
              <img src="{{ $b['logo'] }}" alt="{{ $b['name'] }}" loading="lazy" referrerpolicy="no-referrer">
            </a>
          @endforeach
        </div>
      </div>

      <div class="card-footer d-flex justify-content-between align-items-center">
        <a href="{{ url('/brands') }}"><i class="bi bi-grid-3x3-gap"></i> {{ __('messages.finder.all_brands') }}</a>
        <a href="{{ url('/news?type=rumors') }}"><i class="bi bi-broadcast"></i> {{ __('messages.finder.rumor_mill') }}</a>
      </div>
    </div>
        {{-- أحدث الأجهزة --}}
        {{-- أحدث الأجهزة (شبكة كروت) --}}
         <div class="card border-gray-400 mb-3" style="border-color: #e9ecef">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="card-title mb-0">
            <i class="bi bi-stars text-warning me-1"></i> {{ __('messages.section.newest_devices') }}
          </h5>
          <a href="{{ url('/devices?sort=newest') }}" class="small link-info text-decoration-none">{{ __('messages.label.view_all') }}</a>
        </div>

        <div class="row g-3 row-cols-2 row-cols-sm-2 row-cols-lg-2">
          @foreach($newest as $d)
            <div class="col">
              <a href="{{ $d['url'] }}" class="text-decoration-none text-dark">
                <div class="card h-100 position-relative q-card">
                  <span class="badge bg-info position-absolute top-0 start-0 m-2">{{ $d['badge'] }}</span>
                  <div class="p-3 d-grid" style="place-items:center;height:150px">
                    <img src="{{ $d['img'] }}" alt="{{ $d['name'] }}" class="img-fluid" style="max-height:130px;object-fit:contain">
                  </div>
                  <div class="card-body pt-0">
                    <div class="fw-semibold small ">{{ $d['name'] }}</div>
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
         <div class="card mb-3" style="border-color: #e9ecef">
      <div class="card-body">
        <h6 class="card-title mb-3">{{ __('messages.section.most_searched') }}</h6>

        <div class="row row-cols-2 row-cols-sm-2 row-cols-md-2 row-cols-xl-2 g-3">
          @forelse($mostSearched as $d)
            <div class="col">
              <a href="{{ $d['url'] }}" class="dev-card d-block text-decoration-none">
                <div class="dev-thumb-wrap ratio ratio-3x4">
                  <img src="{{ $d['img'] ?? asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}" alt="{{ $d['name'] }}" class="dev-thumb">
                </div>
                <div class="p-2">
                  <h3 class="dev-title ">{{ $d['name'] }}</h3>
                  @if(!empty($d['brand']))
                    <div class="dev-meta small text-muted">{{ $d['brand'] }}</div>
                  @endif
                </div>
              </a>
            </div>
          @empty
            <div class="col-12 text-muted small">{{ __('messages.empty.no_data') }}</div>
          @endforelse
        </div>
      </div>
    </div>
{{-- clamp-1 --}}

    </aside>


</div>
@endsection
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-adv-modal]').forEach(function (launcher) {
    const targetSel = launcher.getAttribute('data-adv-modal');
    const modalEl   = document.querySelector(targetSel);
    if (!modalEl) return;

    const bsModal = new bootstrap.Modal(modalEl);

    const open = function () {
      // pass current text to modal's q field (if any)
      const qIn = modalEl.querySelector('input[name="q"]');
      if (qIn) { qIn.value = launcher.value || ''; }
      bsModal.show();
      // focus inside the modal
      setTimeout(() => qIn && qIn.focus(), 150);
    };

    // open on click, focus, or first keypress
    launcher.addEventListener('click', open);
    launcher.addEventListener('focus', open);
    launcher.addEventListener('keydown', function (e) {
      // prevent typing into the launcher—send them into the modal instead
      if (!e.metaKey && !e.ctrlKey && !e.altKey) {
        e.preventDefault();
        open();
      }
    });
  });
});




(function(){
  const $inp   = document.getElementById('homeSearch');
  const $sug   = document.getElementById('searchSuggest');
  const $recentBox = $sug?.querySelector('.s-recent') || null;
  const REC_KEY = 'q_recent';

  const openSug  = () => { if(!$sug) return; $sug.classList.add('show'); $inp.setAttribute('aria-expanded','true'); renderRecents(); };
  const closeSug = () => { if(!$sug) return; $sug.classList.remove('show'); $inp.setAttribute('aria-expanded','false'); };

  // basic filter over trending buttons
  const filter = (q) => {
    if(!$sug) return;
    const items = [...$sug.querySelectorAll('.s-group[data-section="trending"] .s-item')];
    const norm = (s)=> (s||'').toLowerCase();
    const qq = norm(q);
    items.forEach(b => {
      const show = !qq || norm(b.dataset.q).includes(qq);
      b.style.display = show ? '' : 'none';
    });
  };

  // recents (localStorage)
  function getRec(){ try{ return JSON.parse(localStorage.getItem(REC_KEY)||'[]'); }catch{ return []; } }
  function addRec(v){
    const t = v.trim(); if(!t) return;
    let arr = getRec().filter(x => x.toLowerCase() !== t.toLowerCase());
    arr.unshift(t); if(arr.length>8) arr = arr.slice(0,8);
    localStorage.setItem(REC_KEY, JSON.stringify(arr));
  }
  function renderRecents(){
    if(!$recentBox) return;
    const arr = getRec();
    const sec = $sug.querySelector('[data-section="recents"]');
    if(!arr.length){ sec?.classList.add('d-none'); return; }
    sec?.classList.remove('d-none');
    $recentBox.innerHTML = arr.map(v => `
      <button type="button" class="s-item" data-q="${v.replace(/"/g,'&quot;')}">
        <i class="bi bi-clock-history me-2"></i>${v}
      </button>`).join('');
  }

  // click on suggestion → fill + submit
  $sug?.addEventListener('click', (e)=>{
    const btn = e.target.closest('.s-item'); if(!btn) return;
    $inp.value = btn.dataset.q || '';
    addRec($inp.value);
    $inp.form.submit();
  });

  // focus/typing/open/close
  $inp?.addEventListener('focus', () => openSug());
  $inp?.addEventListener('input', (e)=> filter(e.target.value));
  document.addEventListener('click', (e)=>{
    if(!e.target.closest('.x-search')) closeSug();
  });

  // keyboard shortcuts
  document.addEventListener('keydown', (e)=>{
    if (e.key === '/' && !e.metaKey && !e.ctrlKey && document.activeElement !== $inp) {
      e.preventDefault(); $inp.focus(); $inp.select();
    }
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      const sel = $inp?.dataset?.advModal; 
      if (sel) document.querySelector(sel)?.classList?.add('show'); // bootstrap modal? call $('#advancedSearch').modal('show') if needed
      else $inp.focus();
    }
  });

  // advanced button
  document.querySelector('[data-open-adv]')?.addEventListener('click', ()=>{
    const sel = $inp?.dataset?.advModal; if (!sel) return;
    const el = document.querySelector(sel);
    if (el?.classList?.contains('modal')) {
      // Bootstrap v5
      const modal = new bootstrap.Modal(el); modal.show();
    } else { el?.classList?.add('show'); }
  });
})();
</script>
@endpush