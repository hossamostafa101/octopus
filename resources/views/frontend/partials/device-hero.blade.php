@php
$ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
$H = array_merge([
  'released'=>null,'bodyLine'=>null,'osLine'=>null,'storage'=>null,
  'popPercent'=>null,'hits'=>null,'fans'=>0,
  'dispSize'=>null,'dispRes'=>null,'camMp'=>null,'video'=>null,
  'ramTile'=>null,'chipset'=>null,'battMah'=>null,'charge'=>null,
], $hero ?? []);
@endphp

<section class="gsa-wrap" style="--gsa-bg:url('{{ $device->image_url ?: $ph }}'); --gsa-accent: {{ $accent }}">

  {{-- top header bar with blurred background + title + social --}}
  <div class="gsa-head">
    <div class="gsa-head__blur"></div>
    <h1 class="gsa-title">{{ $device->title }}</h1>

    <ul class="gsa-social">
      <li><a class="gsa-social__btn" href="https://www.facebook.com/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a></li>
      <li><a class="gsa-social__btn" href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($device->title) }}" target="_blank" rel="noopener"><i class="bi bi-twitter-x"></i></a></li>
      <li><button class="gsa-social__btn" type="button" onclick="navigator.clipboard.writeText('{{ url()->current() }}')"><i class="bi bi-share"></i></button></li>
    </ul>
  </div>

  {{-- center stage: photo + brief + 4x2 mini-tiles --}}
 {{-- MIDDLE ROW (photo + brief + 4x2 tiles) --}}
@php
  $ph = asset('public/frontend/assets/img/qarenly/placeholder-phone.png');
  $H = array_merge([
    'released'=>null,'bodyLine'=>null,'osLine'=>null,'storage'=>null,
    'popPercent'=>null,'hits'=>null,'fans'=>0,
    'dispSize'=>null,'dispRes'=>null,
    'camMp'=>null,'video'=>null,
    'ramTile'=>null,'chipset'=>null,
    'battMah'=>null,'charge'=>null,
  ], $hero ?? []);
  $factY = $device->announced ?: ($device->released_at?->format('Y') ?: null);
  $factW = $device->weight_g ? ($device->weight_g.'g') : null;
  $factOS = $device->os ?: null;
@endphp
<div class="gsa-stage gsa-stage--simple">
  <figure class="gsa-photo">
  <img class="cut-white" src="{{ $device->image_url ?: $ph }}" alt="{{ $device->title }}"
       onerror="this.src='{{ $ph }}'">
</figure>


  <div class="gsa-content">
    <ul class="gsa-brief">
      @if($H['released']) <li><i class="bi bi-calendar2"></i><span>{{ $H['released'] }}</span></li>@endif
      @if($H['bodyLine']) <li><i class="bi bi-phone"></i><span>{{ $H['bodyLine'] }}</span></li>@endif
      @if($H['osLine'])   <li><i class="bi bi-cpu"></i><span>{{ $H['osLine'] }}</span></li>@endif
      @if($H['storage'])  <li><i class="bi bi-sd-card"></i><span>{{ $H['storage'] }}</span></li>@endif
    </ul>

    <div class="gsa-tiles">
      <div class="gsa-tile gsa-tile--stat">
        <strong class="accent"><i class="bi bi-graph-up-arrow me-1"></i>{{ $H['popPercent'] ?? '—' }}</strong>
        <div class="sub">{{ $H['hits'] ? number_format($H['hits']).' '.__('messages.hits') : '—' }}</div>
      </div>

      {{-- <a href="#comments" class="gsa-tile gsa-tile--stat">
        <strong class="accent"><i class="bi bi-heart me-1"></i>{{ (int)$H['fans'] }}</strong>
        <div class="sub">{{ __('messages.become_fan') }}</div>
      </a> --}}

      <div class="gsa-tile gsa-tile--facts">
        <div class="gsa-kv"><i class="bi bi-calendar2"></i><span>{{ $factY ?: '—' }}</span></div>
        <div class="gsa-kv"><i class="bi bi-speedometer2"></i><span>{{ $factW ?: '—' }}</span></div>
        <div class="gsa-kv"><i class="bi bi-cpu"></i><span>{{ $factOS ?: '—' }}</span></div>
      </div>

      <div class="gsa-tile {{ $H['dispSize'] ? '' : 'is-empty' }}">
        <i class="bi bi-phone-vibrate gsa-ico"></i>
        <div class="big">{{ $H['dispSize'] ?: '—' }}</div>
        <div class="sub">{{ $H['dispRes'] ?: '' }}</div>
      </div>

      <div class="gsa-tile {{ $H['camMp'] ? '' : 'is-empty' }}">
        <i class="bi bi-camera gsa-ico"></i>
        <div class="big">{{ $H['camMp'] ? $H['camMp'].'MP' : '—' }}</div>
        <div class="sub">{{ $H['video'] ?: '' }}</div>
      </div>

      <div class="gsa-tile {{ $H['ramTile'] ? '' : 'is-empty' }}">
        <i class="bi bi-memory gsa-ico"></i>
        <div class="big">{{ $H['ramTile'] ?: '—' }}</div>
        <div class="sub">{{ $H['chipset'] ?: '' }}</div>
      </div>

      <div class="gsa-tile {{ $H['battMah'] ? '' : 'is-empty' }}">
        <i class="bi bi-battery-full gsa-ico"></i>
        <div class="big">{{ $H['battMah'] ? $H['battMah'].'mAh' : '—' }}</div>
        <div class="sub">{!! $H['charge'] ? e($H['charge']) : '' !!}</div>
      </div>
    </div>
  </div>
</div>


  {{-- bottom meta nav (review / opinions / compare / pictures / prices) --}}
  <div class="gsa-meta">
    <a href="#review"   class="gsa-meta__link"><i class="bi bi-journal-text"></i>{{ __('messages.review') }}</a>
    <a href="#comments" class="gsa-meta__link"><i class="bi bi-chat-dots"></i>{{ __('messages.opinions') }}</a>
    <a href="{{ url('/compare?d[]='.$device->id) }}" class="gsa-meta__link"><i class="bi bi-phone"></i>{{ __('messages.compare') }}</a>
    <a href="#pictures" class="gsa-meta__link"><i class="bi bi-images"></i>{{ __('messages.pictures') }}</a>
    <a href="#prices"   class="gsa-meta__link"><i class="bi bi-currency-dollar"></i>{{ __('messages.prices') }}</a>
  </div>
</section>
