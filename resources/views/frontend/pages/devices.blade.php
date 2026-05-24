@extends('frontend.layout.site')
@section('title','الأجهزة — قارنلي')

@section('content')
@php
  // ===== بيانات أجهزة مؤقتة (Static) =====
  $allDevices = [
    ['slug'=>'iphone-16','name'=>'iPhone 16','brand'=>'Apple','os'=>'iOS','chipset'=>'A18','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>3561,'screen'=>6.1,'year'=>2024,'price'=>1200,'img'=>asset('public/frontend/assets/img/qarenly/phones/b.jpg')],
    ['slug'=>'galaxy-x1','name'=>'Galaxy X1','brand'=>'Samsung','os'=>'Android','chipset'=>'SD 7 Gen','five_g'=>1,'ram'=>8,'storage'=>128,'battery'=>5000,'screen'=>6.6,'year'=>2024,'price'=>650,'img'=>asset('public/frontend/assets/img/qarenly/phones/a.jpg')],
    ['slug'=>'galaxy-s23','name'=>'Galaxy S23','brand'=>'Samsung','os'=>'Android','chipset'=>'SD 8 Gen 2','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>3900,'screen'=>6.1,'year'=>2023,'price'=>800,'img'=>asset('public/frontend/assets/img/qarenly/phones/h.jpg')],
    ['slug'=>'redmi-note-14','name'=>'Redmi Note 14','brand'=>'Xiaomi','os'=>'Android','chipset'=>'Dimensity','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>5100,'screen'=>6.67,'year'=>2024,'price'=>320,'img'=>asset('public/frontend/assets/img/qarenly/phones/c.jpg')],
    ['slug'=>'realme-13','name'=>'Realme 13','brand'=>'Realme','os'=>'Android','chipset'=>'Snapdragon','five_g'=>1,'ram'=>12,'storage'=>256,'battery'=>5200,'screen'=>6.7,'year'=>2024,'price'=>370,'img'=>asset('public/frontend/assets/img/qarenly/phones/d.jpg')],
    ['slug'=>'poco-f5','name'=>'Poco F5','brand'=>'Xiaomi','os'=>'Android','chipset'=>'SD 7+ Gen 2','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>5000,'screen'=>6.67,'year'=>2023,'price'=>400,'img'=>asset('public/frontend/assets/img/qarenly/phones/g.jpg')],
    ['slug'=>'nothing-2a','name'=>'Nothing Phone (2a)','brand'=>'Nothing','os'=>'Android','chipset'=>'Dimensity 7200','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>5000,'screen'=>6.7,'year'=>2024,'price'=>450,'img'=>asset('public/frontend/assets/img/qarenly/phones/j.jpg')],
    ['slug'=>'realme-11','name'=>'Realme 11','brand'=>'Realme','os'=>'Android','chipset'=>'Dimensity 6020','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>5000,'screen'=>6.4,'year'=>2023,'price'=>299,'img'=>asset('public/frontend/assets/img/qarenly/phones/i.jpg')],
    ['slug'=>'redmi-note-12','name'=>'Redmi Note 12','brand'=>'Xiaomi','os'=>'Android','chipset'=>'SD 4 Gen 1','five_g'=>1,'ram'=>6,'storage'=>128,'battery'=>5000,'screen'=>6.67,'year'=>2022,'price'=>249,'img'=>asset('public/frontend/assets/img/qarenly/phones/f.jpg')],
    ['slug'=>'iphone-15-pro','name'=>'iPhone 15 Pro','brand'=>'Apple','os'=>'iOS','chipset'=>'A17 Pro','five_g'=>1,'ram'=>8,'storage'=>256,'battery'=>3274,'screen'=>6.1,'year'=>2023,'price'=>999,'img'=>asset('public/frontend/assets/img/qarenly/phones/e.jpg')],
  ];

  // ===== قراءة بارامترات الفلترة/الترتيب من GET =====
  $q          = request('q');                      // نص البحث
  $brandsSel  = (array) request('brand');          // ['Apple','Samsung'...]
  $osSel      = (array) request('os');             // ['Android','iOS']
  $fiveG      = request('five_g');                 // '1' أو null
  $priceFrom  = request('price_from');             // رقم
  $priceTo    = request('price_to');
  $ramMin     = request('ram_min');
  $storageMin = request('storage_min');
  $yearFrom   = request('year_from');
  $yearTo     = request('year_to');
  $sort       = request('sort','newest');          // newest | price_asc | price_desc | name

  // ===== فلترة النتائج (للديمو داخل الـBlade) =====
  $collection = collect($allDevices)
    ->when($q, fn($c)=>$c->filter(fn($d)=>str_contains(mb_strtolower($d['name']), mb_strtolower($q)) || str_contains(mb_strtolower($d['brand']), mb_strtolower($q))))
    ->when($brandsSel, fn($c)=>$c->whereIn('brand', $brandsSel))
    ->when($osSel, fn($c)=>$c->whereIn('os', $osSel))
    ->when($fiveG !== null, fn($c)=>$c->where('five_g', (int)$fiveG))
    ->when($priceFrom, fn($c)=>$c->where('price','>=',(int)$priceFrom))
    ->when($priceTo, fn($c)=>$c->where('price','<=',(int)$priceTo))
    ->when($ramMin, fn($c)=>$c->where('ram','>=',(int)$ramMin))
    ->when($storageMin, fn($c)=>$c->where('storage','>=',(int)$storageMin))
    ->when($yearFrom, fn($c)=>$c->where('year','>=',(int)$yearFrom))
    ->when($yearTo, fn($c)=>$c->where('year','<=',(int)$yearTo));

  // ===== ترتيب =====
  $collection = match($sort){
    'price_asc'  => $collection->sortBy('price'),
    'price_desc' => $collection->sortByDesc('price'),
    'name'       => $collection->sortBy('name', SORT_NATURAL|SORT_FLAG_CASE),
    default      => $collection->sortByDesc('year'), // newest
  };

  // ===== "تقسيم صفحات" بسيط للديمو =====
  $perPage = (int) request('per_page', 12);
  $page    = max(1, (int) request('p', 1));
  $total   = $collection->count();
  $pages   = max(1, (int) ceil($total / $perPage));
  $devices = $collection->slice(($page-1)*$perPage, $perPage)->values();

  // قوائم للاختيارات (من البيانات)
  $brands = collect($allDevices)->pluck('brand')->unique()->values()->all();
  $oses   = collect($allDevices)->pluck('os')->unique()->values()->all();

  // فانكشن مساعد لتوليد كويري جديد
  function qurl($params){
    return url()->current().'?'.http_build_query(array_merge(request()->query(), $params));
  }
@endphp

<div class="row g-3">
  {{-- العمود الصغير: الفلاتر --}}
  <aside class="col-lg-3">
    <div class="card mb-3">
      <div class="card-body">
        <h6 class="card-title mb-3">فلترة الأجهزة</h6>

        <form method="get" action="{{ url('/devices') }}" class="vstack gap-3">
          {{-- بحث --}}
          <div>
            <label class="form-label small">بحث</label>
            <input name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="اسم الجهاز أو البراند">
          </div>

          {{-- براند --}}
          <div>
            <label class="form-label small">البراند</label>
            <div class="vstack gap-1">
              @foreach($brands as $b)
                <label class="form-check small">
                  <input class="form-check-input" type="checkbox" name="brand[]" value="{{ $b }}" {{ in_array($b,$brandsSel) ? 'checked' : '' }}>
                  <span class="form-check-label">{{ $b }}</span>
                </label>
              @endforeach
            </div>
          </div>

          {{-- النظام --}}
          <div>
            <label class="form-label small">النظام</label>
            <div class="d-flex flex-wrap gap-2">
              @foreach($oses as $o)
                <label class="btn btn-sm {{ in_array($o,$osSel) ? 'btn-info text-white' : 'btn-outline-secondary' }}">
                  <input type="checkbox" name="os[]" value="{{ $o }}" class="d-none" {{ in_array($o,$osSel) ? 'checked' : '' }}>
                  {{ $o }}
                </label>
              @endforeach
            </div>
          </div>

          {{-- 5G --}}
          <div>
            <label class="form-label small">دعم 5G</label>
            <div class="d-flex gap-2">
              <div class="form-check">
                <input class="form-check-input" type="radio" name="five_g" value="1" {{ $fiveG==='1' ? 'checked' : '' }}>
                <label class="form-check-label small">نعم</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="five_g" value="0" {{ $fiveG==='0' ? 'checked' : '' }}>
                <label class="form-check-label small">لا</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="five_g" value="" {{ $fiveG===null ? 'checked' : '' }}>
                <label class="form-check-label small">الكل</label>
              </div>
            </div>
          </div>

          {{-- السعر --}}
          <div>
            <label class="form-label small">السعر (دولار)</label>
            <div class="row g-2">
              <div class="col">
                <input type="number" name="price_from" class="form-control form-control-sm" placeholder="من" value="{{ $priceFrom }}">
              </div>
              <div class="col">
                <input type="number" name="price_to" class="form-control form-control-sm" placeholder="إلى" value="{{ $priceTo }}">
              </div>
            </div>
          </div>

          {{-- RAM / Storage --}}
          <div class="row g-2">
            <div class="col">
              <label class="form-label small">RAM (GB) ≥</label>
              <input type="number" name="ram_min" class="form-control form-control-sm" value="{{ $ramMin }}">
            </div>
            <div class="col">
              <label class="form-label small">Storage (GB) ≥</label>
              <input type="number" name="storage_min" class="form-control form-control-sm" value="{{ $storageMin }}">
            </div>
          </div>

          {{-- سنة الإصدار --}}
          <div class="row g-2">
            <div class="col">
              <label class="form-label small">السنة من</label>
              <input type="number" name="year_from" class="form-control form-control-sm" value="{{ $yearFrom }}">
            </div>
            <div class="col">
              <label class="form-label small">السنة إلى</label>
              <input type="number" name="year_to" class="form-control form-control-sm" value="{{ $yearTo }}">
            </div>
          </div>

          <div class="d-flex gap-2">
            <button class="btn btn-info btn-sm text-white">تطبيق</button>
            <a href="{{ url('/devices') }}" class="btn btn-outline-secondary btn-sm">تفريغ</a>
          </div>
        </form>
      </div>
    </div>

    {{-- إعلان جانبي --}}
    <div class="card text-center text-muted p-4">إعلان 300×250</div>
  </aside>

  {{-- العمود الكبير: الشريط العلوي + النتائج --}}
  <section class="col-lg-9">
    {{-- شريط علوي لعدد النتائج + ترتيب + حجم الصفحة --}}
    <div class="card mb-3">
      <div class="card-body d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <div class="small text-muted">عدد النتائج: <strong>{{ $total }}</strong></div>

        <div class="d-flex flex-wrap gap-2">
          <div class="input-group input-group-sm" style="width:220px">
            <label class="input-group-text">ترتيب</label>
            <select class="form-select" onchange="location.href='{{ qurl([]) }}&sort='+this.value">
              <option value="newest" {{ $sort==='newest'?'selected':'' }}>الأحدث</option>
              <option value="price_asc" {{ $sort==='price_asc'?'selected':'' }}>السعر ↑</option>
              <option value="price_desc" {{ $sort==='price_desc'?'selected':'' }}>السعر ↓</option>
              <option value="name" {{ $sort==='name'?'selected':'' }}>الاسم</option>
            </select>
          </div>

          <div class="input-group input-group-sm" style="width:180px">
            <label class="input-group-text">لكل صفحة</label>
            <select class="form-select" onchange="location.href='{{ qurl([]) }}&per_page='+this.value">
              @foreach([6,12,16,24] as $pp)
                <option value="{{ $pp }}" {{ $perPage==$pp?'selected':'' }}>{{ $pp }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    {{-- شرائط الفلاتر المفعلة (Chips) --}}
    @php
      $chips = [];
      if($q) $chips[] = ['label'=>"بحث: $q", 'remove'=>qurl(['q'=>null,'p'=>1])];
      foreach($brandsSel as $b) $chips[] = ['label'=>"براند: $b", 'remove'=>qurl(['brand'=>array_values(array_diff($brandsSel,[$b])),'p'=>1])];
      foreach($osSel as $o) $chips[] = ['label'=>"نظام: $o", 'remove'=>qurl(['os'=>array_values(array_diff($osSel,[$o])),'p'=>1])];
      if($fiveG!==null) $chips[] = ['label'=>"5G: ".($fiveG?'نعم':'لا'), 'remove'=>qurl(['five_g'=>null,'p'=>1])];
      if($priceFrom) $chips[] = ['label'=>"≥ $priceFrom$", 'remove'=>qurl(['price_from'=>null,'p'=>1])];
      if($priceTo)   $chips[] = ['label'=>"≤ $priceTo$", 'remove'=>qurl(['price_to'=>null,'p'=>1])];
      if($ramMin)    $chips[] = ['label'=>"RAM ≥ $ramMin", 'remove'=>qurl(['ram_min'=>null,'p'=>1])];
      if($storageMin)$chips[] = ['label'=>"Storage ≥ $storageMin", 'remove'=>qurl(['storage_min'=>null,'p'=>1])];
      if($yearFrom)  $chips[] = ['label'=>"من $yearFrom", 'remove'=>qurl(['year_from'=>null,'p'=>1])];
      if($yearTo)    $chips[] = ['label'=>"إلى $yearTo", 'remove'=>qurl(['year_to'=>null,'p'=>1])];
    @endphp
    @if(count($chips))
      <div class="mb-2 d-flex flex-wrap gap-2">
        @foreach($chips as $c)
          <a href="{{ $c['remove'] }}" class="badge rounded-pill text-bg-light border">
            {{ $c['label'] }} <i class="bi bi-x-lg ms-1"></i>
          </a>
        @endforeach
        <a href="{{ url('/devices') }}" class="badge rounded-pill text-bg-light border">إزالة الكل</a>
      </div>
    @endif

   {{-- شبكة النتائج --}}
<div class="row g-3">
  @forelse($devices as $d)
    <div class="col-6 col-md-4 col-xl-3">
      <article class="dev-card h-100">

        <a href="{{ url('/devices/'.$d['slug']) }}" class="text-decoration-none text-dark">
          <div class="dev-thumb-wrap">
            {{-- Image with its own ratio box --}}
            <div class="ratio ratio-3x4">
              <img
                src="{{ $d['img'] }}"
                alt="{{ $d['name'] }}"
                class="dev-thumb"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}'">
            </div>

            {{-- Badges (NOT inside .ratio) --}}
            <span class="dev-badge brand">{{ $d['brand'] }}</span>
            @if($d['five_g']) <span class="dev-badge fiveg">5G</span> @endif
            <span class="dev-badge year">{{ $d['year'] }}</span>
            <span class="dev-badge price">${{ $d['price'] }}</span>
          </div>
        </a>

        <div class="p-2">
          <a href="{{ url('/devices/'.$d['slug']) }}" class="stretched-link text-decoration-none text-dark">
            <h3 class="dev-title clamp-1 mb-1">{{ $d['name'] }}</h3>
          </a>
          <div class="dev-meta">{{ $d['os'] }} • {{ $d['chipset'] }}</div>

          <div class="dev-specs mt-2 small d-flex flex-wrap gap-1">
            <span class="badge">RAM {{ $d['ram'] }}GB</span>
            <span class="badge">Storage {{ $d['storage'] }}GB</span>
            <span class="badge">{{ $d['battery'] }}mAh</span>
            <span class="badge">{{ number_format($d['screen'],2) }}"</span>
          </div>
        </div>

        <div class="px-2 pb-2 dev-actions d-flex justify-content-between align-items-center">
          <a href="{{ url('/compare?d[]='.$d['slug']) }}" class="btn btn-outline-secondary btn-sm btn-compare">
            <i class="bi bi-sliders"></i> قارن
          </a>
          <a href="{{ url('/devices/'.$d['slug']) }}" class="btn btn-info btn-sm text-white">
            عرض
          </a>
        </div>

      </article>
    </div>
  @empty
    <div class="col-12">
      <div class="alert alert-warning">لا توجد نتائج مطابقة لخياراتك.</div>
    </div>
  @endforelse
</div>


    {{-- صفحة/ترقيم بسيط --}}
    @if($pages > 1)
      <nav class="mt-3">
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item {{ $page==1?'disabled':'' }}">
            <a class="page-link" href="{{ qurl(['p'=>max(1,$page-1)]) }}">السابق</a>
          </li>
          @for($i=1;$i<=$pages;$i++)
            <li class="page-item {{ $i==$page?'active':'' }}">
              <a class="page-link" href="{{ qurl(['p'=>$i]) }}">{{ $i }}</a>
            </li>
          @endfor
          <li class="page-item {{ $page==$pages?'disabled':'' }}">
            <a class="page-link" href="{{ qurl(['p'=>min($pages,$page+1)]) }}">التالي</a>
          </li>
        </ul>
      </nav>
    @endif
  </section>
</div>
@endsection
