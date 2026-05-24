{{-- resources/views/frontend/devices/partials/buy-amazon.blade.php --}}
@php
  $url = $device->amazon_final_url;  // accessor from the model
  $price = $device->amazon_price_formatted;
@endphp

@if($url)
<div class="card mb-3 shadow-sm">
  <div class="card-body d-flex align-items-center gap-3">
    <img src="{{ asset('public/frontend/assets/img/amazon.png') }}" alt="Amazon" style="height:28px">
    <div class="flex-grow-1">
      <div class="fw-semibold">الشراء من أمازون</div>
      @if($price)
        <div class="text-muted small">السعر التقريبي: <span class="fw-bold">{{ $price }}</span>
          @if($device->amazon_price_checked_at)
            <span class="ms-1">({{ $device->amazon_price_checked_at->diffForHumans() }})</span>
          @endif
        </div>
      @else
        <div class="text-muted small">تحقق من السعر الحالي</div>
      @endif
    </div>
    <a class="btn btn-warning" href="{{ $url }}" target="_blank" rel="nofollow sponsored noopener">عرض السعر</a>
  </div>
</div>
@endif
