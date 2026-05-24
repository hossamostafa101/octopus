@extends('frontend.layout.site')
@section('title','الأجهزة — قارنلي')
{{-- was: @section('style') ... @endsection --}}
@push('head')
<style>
  #osAcc .accordion-button{font-size:.9rem}
  #osAcc .form-check-input{margin-top:.2rem}

  /* ===== Brand filter ===== */
  .brands-pane{
    max-height:220px; overflow:auto; overscroll-behavior:contain;
    border:1px solid #e9ecef; border-radius:.5rem; background:#fff; padding:.5rem;
  }
  .sticky-brand-search{position:sticky; top:0; z-index:1; background:#fff; padding-bottom:.35rem}

  @media (min-width:992px){
    #brandsList{display:grid; grid-template-columns:repeat(2,1fr); column-gap:.75rem; row-gap:.25rem}
  }
  @media (max-width:575.98px){ .brands-pane{max-height:160px} }

  .brand-item{margin:0}
  .brand-item .form-check-input{margin-top:.25rem}

  .brands-pane::-webkit-scrollbar{width:8px}
  .brands-pane::-webkit-scrollbar-thumb{background:#dee2e6; border-radius:6px}
</style>
@endpush

@section('content')

@php
// simple helper to keep the current query and only override what we pass
function qurl($params){
return request()->fullUrlWithQuery($params);
}
@endphp

<div class="row g-3">
  {{-- ===== Sidebar Filters ===== --}}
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
          {{-- البراند --}}
          {{-- البراند --}}
          <div>
            <label class="form-label small d-block">البراند</label>

            {{-- شائع --}}
            @php
            $popularBrands =
            ['Apple','Samsung','Xiaomi','OPPO','vivo','Huawei','Realme','OnePlus','Nokia','Sony','Infinix','Nothing'];
            @endphp
            <div class="d-flex flex-wrap gap-2 mb-2">
              @foreach($popularBrands as $pb)
              <button type="button"
                class="btn btn-sm brand-chip {{ in_array($pb,$brandsSel) ? 'btn-info text-white active' : 'btn-outline-secondary' }}"
                data-brand="{{ $pb }}" aria-pressed="{{ in_array($pb,$brandsSel) ? 'true' : 'false' }}">
                {{ $pb }}
              </button>
              @endforeach
            </div>

            {{-- بحث + قائمة طويلة (المصدر الحقيقي للـ form) --}}
            <div class="brands-pane">
              <div class="sticky-brand-search">
                <input id="brandFilter" type="text" class="form-control form-control-sm" placeholder="ابحث عن براند…">
              </div>

              <div id="brandsList" class="vstack gap-1">
                @foreach($brands as $b)
                <label class="form-check small brand-item">
                  <input class="form-check-input brand-check" type="checkbox" name="brand[]" value="{{ $b }}" {{
                    in_array($b,$brandsSel) ? 'checked' : '' }}>
                  <span class="form-check-label">{{ $b }}</span>
                </label>
                @endforeach
              </div>
            </div>

            <small class="text-muted d-block mt-1">المعروض: <span id="brandCount">{{ count($brands) }}</span></small>
          </div>



          {{-- النظام --}}
          {{-- النظام (مجمّع بعائلات) --}}
          <div>
            <label class="form-label small d-block">النظام</label>

            <div class="accordion" id="osAcc">
              @foreach($osGroups as $family => $options)
              @php $fid = 'os_'.preg_replace('/\W+/','_',strtolower($family)); @endphp
              <div class="accordion-item">
                <h2 class="accordion-header" id="h{{ $fid }}">
                  <button class="accordion-button collapsed py-2" type="button" data-bs-toggle="collapse"
                    data-bs-target="#c{{ $fid }}">
                    {{ $family }}
                  </button>
                </h2>
                <div id="c{{ $fid }}" class="accordion-collapse collapse" data-bs-parent="#osAcc">
                  <div class="accordion-body p-2" style="max-height: 220px; overflow:auto">
                    <div class="vstack gap-1 small">
                      @foreach($options as $opt)
                      <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="os[]" value="{{ $opt['pattern'] }}" {{
                          in_array($opt['pattern'], (array)$osSel, true) ? 'checked' : '' }}>
                        <span class="form-check-label">{{ $opt['label'] }}</span>
                      </label>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
              @endforeach
            </div>
          </div>


          {{-- 5G --}}
          <div>
            <label class="form-label small">دعم 5G</label>
            <div class="d-flex gap-2">
              <label class="form-check small">
                <input class="form-check-input" type="radio" name="five_g" value="1" {{ $fiveG==='1' ? 'checked' : ''
                  }}>
                نعم
              </label>
              <label class="form-check small">
                <input class="form-check-input" type="radio" name="five_g" value="0" {{ $fiveG==='0' ? 'checked' : ''
                  }}>
                لا
              </label>
              <label class="form-check small">
                <input class="form-check-input" type="radio" name="five_g" value="" {{ $fiveG===null ? 'checked' : ''
                  }}>
                الكل
              </label>
            </div>
          </div>

          {{-- السعر (جاهزة للداتا لاحقًا) --}}
          <div>
            <label class="form-label small">السعر (دولار)</label>
            <div class="row g-2">
              <div class="col">
                <input type="number" name="price_from" class="form-control form-control-sm" placeholder="من"
                  value="{{ $priceFrom }}">
              </div>
              <div class="col">
                <input type="number" name="price_to" class="form-control form-control-sm" placeholder="إلى"
                  value="{{ $priceTo }}">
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

    <div class="card text-center text-muted p-4">إعلان 300×250</div>
  </aside>

  {{-- ===== Right column ===== --}}
  <section class="col-lg-9">
    <div class="card mb-3">
      <div class="card-body d-flex flex-wrap gap-2 align-items-center justify-content-between">
        <div class="small text-muted">عدد النتائج: <strong>{{ $total }}</strong></div>

        <div class="d-flex flex-wrap gap-2">
          <div class="input-group input-group-sm" style="width:220px">
            <label class="input-group-text">ترتيب</label>
            <select class="form-select" onchange="location.href='{{ qurl(['sort'=>null,'p'=>1]) }}&sort='+this.value">
              <option value="newest" {{ $sort==='newest' ?'selected':'' }}>الأحدث</option>
              <option value="price_asc" {{ $sort==='price_asc' ?'selected':'' }}>السعر ↑</option>
              <option value="price_desc" {{ $sort==='price_desc' ?'selected':'' }}>السعر ↓</option>
              <option value="name" {{ $sort==='name' ?'selected':'' }}>الاسم</option>
            </select>
          </div>

          <div class="input-group input-group-sm" style="width:180px">
            <label class="input-group-text">لكل صفحة</label>
            <select class="form-select"
              onchange="location.href='{{ qurl(['per_page'=>null,'p'=>1]) }}&per_page='+this.value">
              @foreach([6,12,16,24,36,48] as $pp)
              <option value="{{ $pp }}" {{ $perPage==$pp?'selected':'' }}>{{ $pp }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    {{-- Active chips --}}
    @php
    $chips = [];
    if($q) $chips[] = ['label'=>"بحث: $q", 'remove'=>qurl(['q'=>null,'p'=>1])];
    foreach($brandsSel as $b) $chips[] = ['label'=>"براند: $b",
    'remove'=>qurl(['brand'=>array_values(array_diff($brandsSel,[$b])),'p'=>1])];
    foreach($osSel as $o) $chips[] = ['label'=>"نظام: $o",
    'remove'=>qurl(['os'=>array_values(array_diff($osSel,[$o])),'p'=>1])];
    if($fiveG!==null) $chips[] = ['label'=>"5G: ".($fiveG?'نعم':'لا'), 'remove'=>qurl(['five_g'=>null,'p'=>1])];
    if($priceFrom) $chips[] = ['label'=>"≥ $priceFrom$", 'remove'=>qurl(['price_from'=>null,'p'=>1])];
    if($priceTo) $chips[] = ['label'=>"≤ $priceTo$", 'remove'=>qurl(['price_to'=>null,'p'=>1])];
    if($ramMin) $chips[] = ['label'=>"RAM ≥ $ramMin", 'remove'=>qurl(['ram_min'=>null,'p'=>1])];
    if($storageMin) $chips[] = ['label'=>"Storage ≥ $storageMin", 'remove'=>qurl(['storage_min'=>null,'p'=>1])];
    if($yearFrom) $chips[] = ['label'=>"من $yearFrom", 'remove'=>qurl(['year_from'=>null,'p'=>1])];
    if($yearTo) $chips[] = ['label'=>"إلى $yearTo", 'remove'=>qurl(['year_to'=>null,'p'=>1])];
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

    {{-- ===== Cards grid (uses your improved card markup/CSS) ===== --}}
    <div class="row g-3">
      @forelse($devices as $d)
      @php
      $img = $d->image_url ?: asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
      // quick 5G check for badge (until boolean column exists)
      $has5G = stripos($d->name,'5G')!==false
      || stripos($d->chipset ?? '','5G')!==false
      || stripos($d->os ?? '','5G')!==false;
      // Announced year for the small badge if you want it:
      preg_match('/\d{4}/', (string)$d->announced, $m);
      $year = $m[0] ?? '';
      @endphp
      <div class="col-6 col-md-4 col-xl-3">
        <article class="dev-card h-100">
          <a href="{{ url('/devices/'.$d->id) }}" class="text-decoration-none text-dark">
            <div class="dev-thumb-wrap">
              <div class="ratio ratio-3x4">
                <img src="{{ $img }}" alt="{{ $d->name }}" class="dev-thumb" loading="lazy"
                  onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}'">
              </div>

              <span class="dev-badge brand">{{ $d->brand?->name }}</span>
              @if($has5G) <span class="dev-badge fiveg">5G</span> @endif
              @if($year) <span class="dev-badge year">{{ $year }}</span> @endif
              {{-- price badge skipped (no price column yet) --}}
            </div>
          </a>

          <div class="p-2">
            <a href="{{ url('/devices/'.$d->id) }}" class="text-decoration-none text-dark">
              <h3 class="dev-title clamp-1 mb-1">{{ $d->name }}</h3>
            </a>
            <div class="dev-meta">{{ $d->os }} • {{ $d->chipset }}</div>

            <div class="dev-specs mt-2 small d-flex flex-wrap gap-1">
              @if($d->ram_mb) <span class="badge">RAM {{ max(1, (int)round($d->ram_mb/1024)) }}GB</span>@endif
              @if($d->storage_gb) <span class="badge">Storage {{ (int)$d->storage_gb }}GB</span>@endif
              @if($d->battery_mah) <span class="badge">{{ (int)$d->battery_mah }}mAh</span>@endif
              @if($d->display_size_in)
              <span class="badge">{{ number_format((float)$d->display_size_in, 2) }}"</span>
              @endif
            </div>
          </div>

          <div class="px-2 pb-2 dev-actions d-flex justify-content-between align-items-center">
            <a href="{{ url('/compare?d[]='.$d->id) }}" class="btn btn-outline-secondary btn-sm btn-compare">
              <i class="bi bi-sliders"></i> قارن
            </a>
            <a href="{{ url('/devices/'.$d->id) }}" class="btn btn-info btn-sm text-white">عرض</a>
          </div>
        </article>
      </div>
      @empty
      <div class="col-12">
        <div class="alert alert-warning">لا توجد نتائج مطابقة لخياراتك.</div>
      </div>
      @endforelse
    </div>

    {{-- Pagination --}}
    @if($devices->lastPage() > 1)
    <nav class="mt-3">
      {{ $devices->onEachSide(1)->links('pagination::bootstrap-5') }}
    </nav>
    @endif
  </section>
</div>
@endsection
{{-- was: @section('scripts') ... @endsection --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
  const input   = document.getElementById('brandFilter');
  const chips   = Array.from(document.querySelectorAll('.brand-chip'));
  const checks  = Array.from(document.querySelectorAll('.brand-check'));
  const counter = document.getElementById('brandCount');

  if (!checks.length) return;

  const normalize = s => (s||'').toString().trim().toLowerCase();
  const byName = new Map(checks.map(cb => [normalize(cb.value), cb]));

  function applyFilter(){
    const q = normalize(input?.value || '');
    let shown = 0;
    checks.forEach(cb => {
      const row = cb.closest('.brand-item');
      const txt = normalize(row.querySelector('.form-check-label').textContent);
      const match = !q || txt.includes(q);
      row.style.display = match ? '' : 'none';
      if (match) shown++;
    });
    if (counter) counter.textContent = shown;
  }

  function setChipState(chip, active){
    chip.classList.toggle('active', active);
    chip.classList.toggle('btn-info', active);
    chip.classList.toggle('text-white', active);
    chip.classList.toggle('btn-outline-secondary', !active);
    chip.setAttribute('aria-pressed', active ? 'true' : 'false');
  }

  chips.forEach(chip => {
    chip.addEventListener('click', () => {
      const name = normalize(chip.dataset.brand);
      const target = byName.get(name);
      if (!target) return;
      target.checked = !target.checked;
      setChipState(chip, target.checked);
    });
  });

  // sync initial state + counter
  chips.forEach(chip => {
    const target = byName.get(normalize(chip.dataset.brand));
    setChipState(chip, !!(target && target.checked));
  });
  input?.addEventListener('input', applyFilter);
  applyFilter();
});
</script>
@endpush
