<div class="offcanvas offcanvas-end" tabindex="-1" id="mobileMenu" aria-labelledby="mobileMenuLabel">
  <div class="offcanvas-header">
    <h5 id="mobileMenuLabel" class="mb-0">{{ __('messages.menu') }}</h5>
    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="{{ __('messages.close') }}"></button>
  </div>

  <div class="offcanvas-body">
    <nav class="list-group list-group-flush">
      <a class="list-group-item list-group-item-action" href="{{ url('/devices') }}">{{ __('messages.devices') }}</a>

      <details class="px-2 py-1">
        <summary class="cursor-pointer list-group-item list-group-item-action">{{ __('messages.brands') }}</summary>
        <div class="d-flex flex-wrap gap-2 px-2 pt-2">
          @php
            $popularBrands = ['Apple','Samsung','Xiaomi','OPPO','vivo','Huawei','Realme','OnePlus','Nokia','Sony','Infinix','Nothing'];
          @endphp
          @foreach($popularBrands as $pb)
            <a class="btn btn-outline-secondary btn-sm" href="{{ url('/devices?brand[]='.urlencode($pb)) }}">{{ $pb }}</a>
          @endforeach
        </div>
      </details>

      <a class="list-group-item list-group-item-action" href="{{ url('/reviews') }}">{{ __('messages.reviews') }}</a>
      <a class="list-group-item list-group-item-action" href="{{ url('/news') }}">{{ __('messages.news') }}</a>
      <a class="list-group-item list-group-item-action" href="{{ url('/compare') }}">{{ __('messages.compare') }}</a>
      <a class="list-group-item list-group-item-action" href="{{ url('/articles/guides') }}">{{ __('messages.guides') }}</a>

      <hr>
      <div class="d-flex gap-2 px-2">
        <a href="{{ url('/compare') }}" class="btn btn-outline-secondary btn-sm position-relative">
          {{ __('messages.compare') }}
          <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-info">2</span>
        </a>
        <a href="{{ url('/favorites') }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.favorites') }}</a>
        <a href="{{ url('/login') }}" class="btn btn-outline-secondary btn-sm">{{ __('messages.login') }}</a>
      </div>

      <hr class="my-3">
      <div class="d-flex gap-2">
        <a class="q-soc" data-net="fb" href="#" target="_blank" aria-label="{{ __('messages.social.facebook') }}"><i class="bi bi-facebook"></i></a>
        <a class="q-soc" data-net="x"  href="#" target="_blank" aria-label="{{ __('messages.social.x') }}"><i class="bi bi-twitter-x"></i></a>
        <a class="q-soc" data-net="ig" href="#" target="_blank" aria-label="{{ __('messages.social.instagram') }}"><i class="bi bi-instagram"></i></a>
        <a class="q-soc" data-net="yt" href="#" target="_blank" aria-label="{{ __('messages.social.youtube') }}"><i class="bi bi-youtube"></i></a>
        <a class="q-soc" data-net="tg" href="#" target="_blank" aria-label="{{ __('messages.social.telegram') }}"><i class="bi bi-telegram"></i></a>
      </div>
      <div class="dropdown ms-2">
  <button class="btn btn-sm btn-outline-light dropdown-toggle" data-bs-toggle="dropdown">
    {{ app()->getLocale() === 'ar' ? 'العربية' : (app()->getLocale() === 'fr' ? 'Français' : 'English') }}
  </button>
  <ul class="dropdown-menu dropdown-menu-end">
    <li><a class="dropdown-item" href="{{ route('lang.switch','ar') }}">{{ __('messages.lang.ar') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('lang.switch','en') }}">{{ __('messages.lang.en') }}</a></li>
    <li><a class="dropdown-item" href="{{ route('lang.switch','fr') }}">{{ __('messages.lang.fr') }}</a></li>
  </ul>
</div>
    </nav>
  </div>
</div>
