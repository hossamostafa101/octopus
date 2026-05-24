@extends('frontend.layout.site')
@section('title','المقارنة — قارنلي')

@push('head')
<style>
  /* غطّي الجدول بالاقتراحات */
  .compare-start, .compare-add{ position:relative; z-index:3; }
  .compare-wrap{ position:relative; z-index:1; }

  /* قائمة الاقتراحات (نفس ستايل الهيدر لكن بز-index أعلى) */
  #cmpSuggest, #cmpAddSuggest{
    display:block; visibility:hidden; opacity:0; transform:translateY(-6px);
    position:absolute; inset-inline:0; top:100%;
    z-index:4000; max-height:60vh; overflow:auto;
    border:1px solid #dee2e6; background:#fff; border-radius:.5rem;
    box-shadow:0 6px 24px rgba(0,0,0,.12);
  }
  #cmpSuggest.show, #cmpAddSuggest.show{ visibility:visible; opacity:1; transform:none; }

  /* حجم العناصر والصورة */
  #cmpSuggest .dropdown-item, #cmpAddSuggest .dropdown-item{ padding:.45rem .75rem; }
  #cmpSuggest .ss-thumb, #cmpAddSuggest .ss-thumb{
    width:38px; height:38px; object-fit:contain;
    border-radius:.35rem; background:#f8f9fa; border:1px solid #f1f3f5;
  }

  .compare-table { --zebra:#f7fafc; --diff:#fff4d6; }
.compare-table thead th,
.compare-table tbody th.compare-spec {
  position: sticky; left: 0; z-index: 3; background: #fff;
}
.compare-table tbody tr:nth-child(odd) td { background: var(--zebra); }
.compare-table .diff-row td { background: var(--diff); }
.compare-group th,
.compare-group td { background: #f1f5f9 !important; position: sticky; top: 0; z-index: 4; }
.compare-spec { min-width: 180px; }
.value { min-width: 220px; }

/* keep your pills colors from device page */
.flag{display:inline-flex;align-items:center;gap:6px;padding:2px 10px;border-radius:999px;font-weight:700;font-size:.85rem;line-height:1.8;border:1px solid transparent}
.flag-yes{background:#eaf7ef;color:#15803d;border-color:#c7ead2}
.flag-no{background:#fdecec;color:#b91c1c;border-color:#f7c6c6}



/* container */
.compare-toolbar{
  background: linear-gradient(180deg, #f8fafc, #eef2f7);
  border: 1px solid #e5e7eb;
  border-radius: 12px;
  padding: .5rem;
}
.cmp-bar{ display:flex; align-items:center; justify-content:space-between; gap:.75rem; flex-wrap:wrap; }
.cmp-title{ display:flex; align-items:center; gap:.5rem; }

/* horizontal chips rail */
.cmp-chips{
  display:flex; gap:.5rem;
  overflow-x:auto; -webkit-overflow-scrolling:touch;
  padding-bottom:.25rem; max-width:100%;
  scroll-snap-type:x mandatory;
}
.cmp-chips::-webkit-scrollbar{ height:6px }
.cmp-chips::-webkit-scrollbar-thumb{ background:#cbd5e1; border-radius:6px }

/* chip */
.cmp-chip{
  position:relative;
  display:grid; grid-template-columns: 1fr auto; align-items:center; gap:.5rem;
  min-width: 210px; max-width: 260px;
  background:#fff; border:1px solid #e5e7eb; border-radius:12px;
  padding:.45rem .6rem; scroll-snap-align:start;
  box-shadow: 0 2px 10px rgba(0,0,0,.04);
}
.cmp-chip .name{ font-weight:600; font-size:.9rem; line-height:1.1 }
.cmp-chip .meta{ font-size:.75rem; color:#6b7280 }

.cmp-chip__rm{
  position:absolute; top:6px; /* RTL: put close on the left */
  inset-inline-start:6px;
  width:26px; height:26px;
  display:grid; place-items:center;
  border:1px solid #e5e7eb; background:#fff; color:#0f172a;
  border-radius:8px; line-height:1;
}
.cmp-chip__rm:hover{ background:#f8fafc }

/* photo tile (dark backing so JPGs can “multiply” blend) */
.cmp-photo{
  width:42px; height:54px; border-radius:8px;
  position:relative; isolation:isolate; overflow:hidden;
  background: linear-gradient(180deg,#0f172a,#1f2937);
  box-shadow:0 6px 12px rgba(0,0,0,.15);
}
.cmp-img{
  position:relative; z-index:1;
  width:100%; height:100%; object-fit:contain;
  filter: drop-shadow(0 6px 10px rgba(0,0,0,.25));
}
/* remove white on JPEGs only */
/* .cmp-img.is-jpg{ mix-blend-mode:multiply; } */

/* “Add device” visual chip */
.cmp-chip--add{
  min-width: 190px; background:#f8fafc;
  border:1px dashed #cbd5e1; color:#0f172a;
}
.cmp-chip--add .cmp-chip__icon{
  width:42px; height:54px; border-radius:8px;
  display:grid; place-items:center; background:#e2e8f0; color:#0f172a;
}

</style>
@endpush


@section('content')
@php
  // من الكونترولر: مصفوفة مختارة بالشكل:
  // $selected = [['id'=>..,'name'=>..,'img'=>..], ...]
  $selected = $selected ?? [];
@endphp

{{-- شريط علوي --}}
<div class="compare-toolbar mb-3">
  <div class="cmp-bar">
    <div class="cmp-title">
      <h5 class="mb-0">المقارنة</h5>
      <span class="badge rounded-pill text-bg-light">{{ count($selected ?? []) }} جهاز</span>
    </div>

    <div class="cmp-chips" dir="rtl">
      {{-- Add device (opens the add card below – just a visual chip here) --}}
      <div class="cmp-chip cmp-chip--add">
        <div class="cmp-chip__icon"><i class="bi bi-plus-lg"></i></div>
        <div class="cmp-chip__text">
          <div class="name">أضف جهازًا</div>
          <div class="meta">ابحث بالأسفل</div>
        </div>
      </div>

      {{-- Selected devices --}}
      @foreach(($selected ?? []) as $d)
        @php
          $src = $d['img'] ?? asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
          $isJpeg = \Illuminate\Support\Str::endsWith(\Illuminate\Support\Str::lower($src), ['.jpg','.jpeg']);
        @endphp
        <div class="cmp-chip">
          <button class="cmp-chip__rm" type="button" title="حذف" data-rm-id="{{ $d['id'] }}">
            <i class="bi bi-x"></i>
          </button>

          <div class="cmp-chip__text">
            <div class="name clamp-1">{{ $d['name'] }}</div>
            <div class="meta">ID #{{ $d['id'] }}</div>
          </div>

          <div class="cmp-photo">
            <img src="{{ $src }}"
                 alt="{{ $d['name'] }}"
                 class="cmp-img {{ $isJpeg ? 'is-jpg' : '' }}"
                 referrerpolicy="no-referrer"
                 onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}'">
          </div>
        </div>
      @endforeach
    </div>
  </div>
</div>


{{-- حالة البداية (بدون أجهزة) --}}
@if(empty($selected))
  <div class="card mb-3 compare-start">
    <div class="card-body">
      <h5 class="mb-3">ابدأ المقارنة</h5>
      <div class="ms-auto" style="max-width:420px">
        <div class="search-wrap position-relative">
          <input id="cmpSearch" class="form-control form-control-sm" autocomplete="off"
                 placeholder="أضف جهازًا للمقارنة…">
          <div id="cmpSuggest" class="dropdown-menu w-100 mt-1"></div>
        </div>
      </div>
      <div class="text-muted small mt-3">يمكنك إضافة حتى 4 أجهزة…</div>
    </div>
  </div>
@else
  <div class="card mb-3 compare-add">
    <div class="card-body">
      <label class="form-label small">أضف جهازًا آخر</label>
      <div class="position-relative" style="max-width:420px">
        <input id="cmpAdd" class="form-control" placeholder="ابحث وإضف">
        <div id="cmpAddSuggest" class="dropdown-menu w-100 mt-1"></div>
      </div>
    </div>
  </div>

  {{-- جدول بسيط/هيكل (اربط المواصفات لاحقًا من DB) --}}
 {{-- جدول المقارنة --}}
@if(empty($selected))
  {{-- شاشة البداية (حقول البحث) تبقى كما هي --}}
@else
  <div class="compare-wrap">
    {{-- controls --}}
<div class="d-flex justify-content-end align-items-center gap-3 mb-2">
  <label class="small d-flex align-items-center gap-2 mb-0">
    <input id="onlyDiff" type="checkbox" class="form-check-input">
    إظهار الإختلافات فقط
  </label>
</div>

<table class="table table-bordered align-middle compare-table">
  <thead>
  <tr class="compare-group">
    <th class="compare-spec">البند</th>
    @foreach($selected as $d)
      <th class="text-center" style="min-width:240px">
        <img
          src="{{ $d['img'] }}"
          alt="{{ $d['name'] }}"
          class="rounded mb-2"
          style="width:90px;height:90px;object-fit:contain"
          referrerpolicy="no-referrer"
          onerror="this.onerror=null;this.src='{{ asset('public/frontend/assets/img/qarenly/placeholder-phone.png') }}';"
        >
        <div class="fw-semibold small">{{ $d['name'] }}</div>
        @if(!empty($d['brand']) || !empty($d['price']))
          <div class="text-muted small">{{ $d['brand'] }} {{ !empty($d['price']) ? '• '.$d['price'] : '' }}</div>
        @endif
      </th>
    @endforeach
  </tr>
</thead>

  <tbody>
    @foreach($rowsByGrp as $group => $rows)
      {{-- group header --}}
      <tr class="compare-group">
        <th class="compare-spec">
          <button class="group-toggle" type="button" data-bs-toggle="collapse" data-bs-target=".g-{{ md5($group) }}">
            <i class="bi bi-caret-down-fill"></i>
          </button>
          <span class="group-title">{{ $group }}</span>
        </th>
        @foreach($selected as $d) <td class="value fw-semibold small text-muted">—</td> @endforeach
      </tr>

      @foreach($rows as $r)
        @php $isDiff = $diffMap[$group][$r['key']] ?? false; @endphp
        <tr class="collapse show g-{{ md5($group) }} {{ $isDiff ? 'diff-row' : 'equal-row' }}">
          <th class="compare-spec">{{ $r['label'] }}</th>
          @foreach($r['cells'] as $c)
            <td class="value">{!! $c['raw'] ? $c['v'] : e($c['v']) !!}</td>
          @endforeach
        </tr>
      @endforeach
    @endforeach
  </tbody>
</table>

  </div>
@endif

@endif
@endsection

@push('scripts')
<script>
(function(){
  const ENDPOINT = "{{ route('search.suggest') }}";

  function wire(inputId, menuId){
    const input = document.getElementById(inputId);
    const menu  = document.getElementById(menuId);
    if(!input || !menu) return;

    let t, hideTimer=null;
    const deb = (fn, ms=220)=>{ clearTimeout(t); t=setTimeout(fn, ms); };

    function buildItem(d){
      const img = d.img ? `<img class="ss-thumb" src="${d.img}" alt="">` : `<i class="bi bi-phone"></i>`;
      return `<button type="button" class="dropdown-item d-flex align-items-center gap-2" data-id="${d.id}">
                ${img}
                <span class="flex-grow-1">${d.name}${d.brand ? `<small class="text-muted d-block">${d.brand}</small>`:''}</span>
              </button>`;
    }

    function render(q, data){
      const items = (data.devices || []).map(buildItem).join('');
      menu.innerHTML = `
        <div class="ss-head">
          <span class="q-badge">${q||'...'}</span>
          <div class="ms-auto d-flex gap-1">
            <a class="btn btn-sm btn-outline-secondary" href="{{ url('/devices') }}?q=${encodeURIComponent(q)}">الكل</a>
          </div>
        </div>
        ${ items || `<div class="p-3 text-center text-muted small">لا توجد نتائج</div>`}
      `;
      menu.classList.add('show');
    }

    async function fetchAndShow(){
      const q = input.value.trim();
      if(!q){ menu.classList.remove('show'); return; }
      menu.innerHTML = `<div class="p-3 text-center text-muted small">جارٍ البحث…</div>`;
      menu.classList.add('show');
      try{
        const res = await fetch(ENDPOINT + "?q=" + encodeURIComponent(q), { headers:{'X-Requested-With':'XMLHttpRequest'} });
        if(!res.ok) throw new Error('http');
        render(q, await res.json());
      }catch(e){
        menu.innerHTML = `<div class="p-3 text-danger small">تعذّر جلب النتائج</div>`;
      }
    }

    input.addEventListener('input', ()=>deb(fetchAndShow, 220));
    input.addEventListener('focus', ()=>deb(fetchAndShow, 0));
    input.addEventListener('blur', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });
    menu.addEventListener('mouseenter', ()=>clearTimeout(hideTimer));
    menu.addEventListener('mouseleave', ()=>{ hideTimer=setTimeout(()=>menu.classList.remove('show'),150); });

    menu.addEventListener('mousedown', e=>{
      const btn = e.target.closest('.dropdown-item');
      if(!btn) return;
      e.preventDefault();
      const id = btn.dataset.id;
      const url = new URL(location.href);
      const cur = url.searchParams.getAll('d[]').concat(url.searchParams.getAll('d'));
      if(cur.length >= 4) { alert('يمكن مقارنة 4 أجهزة كحد أقصى'); return; }
      if(!cur.includes(id)) url.searchParams.append('d[]', id);
      url.searchParams.delete('page');
      location.href = url.toString();
    });

    input.addEventListener('keydown',(e)=>{
      if(e.key === 'Enter'){
        e.preventDefault();
        location.href = "{{ url('/devices') }}?q=" + encodeURIComponent(input.value.trim());
      }
    });
  }

  // شغّل على حقول المقارنة المتاحة
  wire('cmpSearch','cmpSuggest');   // حالة البداية
  wire('cmpAdd','cmpAddSuggest');   // بعد إضافة أول جهاز

  document.addEventListener('DOMContentLoaded', () => {
  const chk = document.getElementById('onlyDiff');
  if(!chk) return;
  const refresh = () => {
    document.querySelectorAll('.compare-table tbody tr.equal-row')
      .forEach(tr => tr.style.display = chk.checked ? 'none' : '');
  };
  chk.addEventListener('change', refresh);
});

document.addEventListener('click', (e)=>{
  const btn = e.target.closest('[data-rm-id]');
  if(!btn) return;
  const id = btn.getAttribute('data-rm-id');
  const url = new URL(location.href);
  // remove both d and d[] variants just in case
  const params = url.searchParams;
  const values = params.getAll('d[]').concat(params.getAll('d'));
  params.delete('d[]'); params.delete('d');
  values.filter(v => v !== id).forEach(v => params.append('d[]', v));
  params.delete('page');
  location.href = url.toString();
});

document.addEventListener('click', (e)=>{
  const addChip = e.target.closest('.cmp-chip--add');
  if(!addChip) return;

  // prefer the inline “add another” field if it exists, else the starter field
  const target = document.getElementById('cmpAdd') || document.getElementById('cmpSearch');
  if (target) {
    target.scrollIntoView({behavior:'smooth', block:'center'});
    setTimeout(()=>{
      target.focus();
      target.select?.();
      // fire input so your suggestion dropdown opens immediately
      target.dispatchEvent(new Event('input', {bubbles:true}));
    }, 220);
  }
});

})();
</script>
@endpush
