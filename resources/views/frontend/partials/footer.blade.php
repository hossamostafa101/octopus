<footer class="footer-dark mt-4">
  <div class="container py-4">
    {{-- Top row: logo + blurb + social --}}
    <div class="d-flex flex-column flex-md-row align-items-start justify-content-between gap-3 pb-3 border-bottom footer-divider">
      <div class="d-flex align-items-center gap-2">
        <div class="footer-brand-badge"><strong class="text-info">ق</strong></div>
        <div>
          <div class="text-white fw-bold">{{ __('messages.site_name') }}</div>
          <div class="small">{{ __('messages.footer.tagline') }}</div>
        </div>
      </div>
      <div class="ms-md-auto d-flex align-items-center gap-3">
        <a href="#" aria-label="{{ __('messages.social.x') }}"><i class="bi bi-twitter-x"></i></a>
        <a href="#" aria-label="{{ __('messages.social.facebook') }}"><i class="bi bi-facebook"></i></a>
        <a href="#" aria-label="{{ __('messages.social.instagram') }}"><i class="bi bi-instagram"></i></a>
        <a href="#" aria-label="{{ __('messages.social.youtube') }}"><i class="bi bi-youtube"></i></a>
        <a href="#" aria-label="{{ __('messages.social.telegram') }}"><i class="bi bi-telegram"></i></a>
      </div>
    </div>

    {{-- Links grid --}}
    <div class="row g-3 pt-3">
      {{-- Quick links --}}
      <div class="col-6 col-md-3">
        <div class="footer-title">{{ __('messages.footer.quick_links') }}</div>
        <ul class="list-unstyled small mb-0">
          <li><a href="{{ url('/devices') }}">{{ __('messages.devices') }}</a></li>
          <li><a href="{{ url('/compare') }}">{{ __('messages.compare') }}</a></li>
          <li><a href="{{ url('/reviews') }}">{{ __('messages.reviews') }}</a></li>
          <li><a href="{{ url('/news') }}">{{ __('messages.news') }}</a></li>
          <li><a href="{{ url('/articles/guides') }}">{{ __('messages.footer.guides_articles') }}</a></li>
        </ul>
      </div>

      {{-- Popular brands --}}
      <div class="col-6 col-md-3">
        <div class="footer-title">{{ __('messages.footer.popular_brands') }}</div>
        <ul class="list-unstyled small mb-0">
          <li><a href="{{ url('/brands/apple') }}">Apple</a></li>
          <li><a href="{{ url('/brands/samsung') }}">Samsung</a></li>
          <li><a href="{{ url('/brands/xiaomi') }}">Xiaomi</a></li>
          <li><a href="{{ url('/brands/oppo') }}">OPPO</a></li>
          <li><a href="{{ url('/brands/vivo') }}">vivo</a></li>
        </ul>
      </div>

      {{-- Help & policies --}}
      <div class="col-6 col-md-3">
        <div class="footer-title">{{ __('messages.footer.help') }}</div>
        <ul class="list-unstyled small mb-0">
          <li><a href="{{ url('/about') }}">{{ __('messages.about') }}</a></li>
          <li><a href="{{ url('/contact') }}">{{ __('messages.contact') }}</a></li>
          <li><a href="{{ url('/privacy') }}">{{ __('messages.privacy') }}</a></li>
          <li><a href="{{ url('/terms') }}">{{ __('messages.terms') }}</a></li>
          <li><a href="{{ url('/faq') }}">{{ __('messages.faq') }}</a></li>
        </ul>
      </div>

      {{-- Newsletter + contact --}}
      <div class="col-12 col-md-3">
        <div class="footer-title">{{ __('messages.footer.newsletter') }}</div>
        <form action="#" method="post" class="d-flex gap-2 mb-2">
          <input type="email" class="form-control form-control-sm news-input"
                 placeholder="{{ __('messages.footer.newsletter_placeholder') }}" required>
          <button class="btn btn-info btn-sm text-white">{{ __('messages.footer.subscribe') }}</button>
        </form>
        <div class="small">{{ __('messages.footer.newsletter_copy') }}</div>

        <div class="footer-title mt-3">{{ __('messages.footer.contact') }}</div>
        <ul class="list-unstyled small mb-0">
          <li><i class="bi bi-envelope me-1"></i> support@qarenly.example</li>
          <li><i class="bi bi-whatsapp me-1"></i> +20 100 000 0000</li>
        </ul>
      </div>
    </div>
  </div>

  {{-- Mini bar --}}
  <div class="footer-mini py-2">
    <div class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-2">
      <div class="small">{!! __('messages.footer.copyright', ['year' => date('Y')]) !!}</div>
      <div class="d-flex flex-wrap gap-3 small">
        <a href="{{ url('/privacy') }}">{{ __('messages.footer.privacy_policy') }}</a>
        <a href="{{ url('/cookies') }}">{{ __('messages.footer.cookies') }}</a>
        <a href="{{ url('/legal') }}">{{ __('messages.footer.legal') }}</a>
      </div>
    </div>
  </div>
</footer>
