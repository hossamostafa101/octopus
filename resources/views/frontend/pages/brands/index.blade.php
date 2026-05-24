@extends('frontend.layout.site')
@section('title', __('messages.finder.all_brands'))

@push('head')
<style>
  .brand-search { position: sticky; top: .5rem; z-index: 2; background: #fff; padding-bottom: .5rem; }
  .letter-nav a { text-decoration: none; padding: .25rem .5rem; border-radius: .375rem; }
  .letter-nav a.active, .letter-nav a:hover { background: #f1f3f5; }
  .brand-card {
    display:flex; align-items:center; gap:.75rem;
    border:1px solid #e9ecef; border-radius:.75rem; padding:.6rem .75rem; background:#fff;
    transition: box-shadow .15s ease, transform .15s ease;
  }
  .brand-card:hover { transform: translateY(-2px); box-shadow: 0 6px 18px rgba(0,0,0,.07); }
  .brand-logo {
    width:40px; height:40px; border-radius:10px; object-fit:contain; background:#f8f9fa; display:block;
  }
  .brand-avatar {
    width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center;
    background:#e9ecef; font-weight:700; color:#6c757d;
  }
  .grid {
    --cols: 4;
    display:grid; gap:.75rem; grid-template-columns: repeat(var(--cols), minmax(0,1fr));
  }
  @media (max-width: 1199.98px){ .grid{ --cols: 3; } }
  @media (max-width: 767.98px){ .grid{ --cols: 2; } }
  @media (max-width: 399.98px){ .grid{ --cols: 1; } }
  .brand-name { margin:0; font-weight:600; }
  .brand-count { color:#6c757d; font-size:.875rem; }
  .letter-header { font-weight:800; color:#6c757d; margin: 1rem 0 .5rem; }
</style>
@endpush

@section('content')
<div class="container my-3">
  <div class="d-flex align-items-center justify-content-between mb-2">
    <h1 class="h5 m-0"><i class="bi bi-grid-3x3-gap me-1"></i> {{ __('messages.finder.all_brands') }}</h1>
    <div class="small text-muted">{{ $brands->count() }} {{ __('messages.brands' ?? 'Brands') }}</div>
  </div>

  {{-- Sticky toolbar --}}
  <div class="brand-search">
    <div class="input-group input-group-sm mb-2">
      <span class="input-group-text"><i class="bi bi-search"></i></span>
      <input id="brandFilter" type="text" class="form-control" placeholder="{{ __('messages.search') }}…" value="{{ $q }}">
      <button class="btn btn-outline-secondary" onclick="document.getElementById('brandFilter').value=''; filterBrands();">{{ __('messages.clear' ?? 'Clear') }}</button>
    </div>

    {{-- A–Z quick nav (anchors) --}}
    @php $letters = collect(range('A','Z'))->push('#'); @endphp
    <div class="letter-nav d-flex flex-wrap gap-1">
      @foreach($letters as $L)
        <a href="#L-{{ $L }}" class="small">{{ $L }}</a>
      @endforeach
    </div>
  </div>

  {{-- Grouped list --}}
  @foreach($grouped as $letter => $items)
    <h2 id="L-{{ $letter }}" class="letter-header">{{ $letter }}</h2>
    <div class="grid" data-letter="{{ $letter }}">
      @foreach($items as $b)
        @php
          $logo = property_exists($b, 'logo') && $b->logo ? (Str::startsWith($b->logo, ['http://','https://']) ? $b->logo : asset($b->logo)) : null;
          $brandParam = urlencode($b->name);
          $toDevices  = url('/devices?brand[]='.$brandParam);
        @endphp
        <a href="{{ $toDevices }}" class="brand-card text-decoration-none">
          @if($logo)
            <img src="{{ $logo }}" class="brand-logo" alt="{{ $b->name }}" loading="lazy"
                 onerror="this.onerror=null;this.remove();">
          @else
            <div class="brand-avatar">{{ mb_strtoupper(mb_substr($b->name,0,1)) }}</div>
          @endif
          <div class="flex-grow-1">
            <p class="brand-name">{{ $b->name }}</p>
            <div class="brand-count">{{ $b->devices_count }} {{ __('messages.devices' ?? 'devices') }}</div>
          </div>
          <i class="bi bi-chevron-left text-muted"></i>
        </a>
      @endforeach
    </div>
  @endforeach
</div>
@endsection

@push('scripts')
<script>
  const normalize = s => (s||'').toString().trim().toLowerCase();
  function filterBrands(){
    const q = normalize(document.getElementById('brandFilter').value);
    let anyShownInGroup = false;
    document.querySelectorAll('.grid').forEach(group => {
      let shown = 0;
      group.querySelectorAll('.brand-card').forEach(card => {
        const name = normalize(card.querySelector('.brand-name').textContent);
        const show = !q || name.includes(q);
        card.style.display = show ? '' : 'none';
        if (show) shown++;
      });
      const header = document.getElementById('L-' + group.dataset.letter);
      const visible = shown > 0;
      group.style.display = visible ? '' : 'none';
      if (header) header.style.display = visible ? '' : 'none';
      anyShownInGroup = anyShownInGroup || visible;
    });
  }
  document.getElementById('brandFilter')?.addEventListener('input', filterBrands);
  filterBrands();
</script>
@endpush
