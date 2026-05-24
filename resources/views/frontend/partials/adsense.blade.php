@php
  $ads = \App\Models\SiteSetting::get('adsense', []);
  $client = $ads['client'] ?? config('services.adsense.client');
  $slotKey = $slotKey ?? null; // 'home_top' | 'sidebar' | 'in_feed'
  $slotId  = $slot ?? (($slotKey && isset($ads['slots'][$slotKey])) ? $ads['slots'][$slotKey] : null);
  $style   = $style  ?? 'display:block';
  $format  = $format ?? 'auto';
  $full    = $full   ?? false;
@endphp

@if($client && $slotId)
  <ins class="adsbygoogle"
       style="{{ $style }}; {{ $full ? 'width:100%;' : '' }}"
       data-ad-client="{{ $client }}"
       data-ad-slot="{{ $slotId }}"
       data-ad-format="{{ $format }}"
       data-full-width-responsive="true"></ins>
  <script>(adsbygoogle = window.adsbygoogle || []).push({});</script>
@else
  <div class="card text-center text-muted p-4">AdSense</div>
@endif
