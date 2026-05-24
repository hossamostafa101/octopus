@php
  // === Safe inputs ===
  $seo   = $seo   ?? null;
  $model = $model ?? null;

  // If $seo is an array, cast to object; if null make an empty object
  if (is_array($seo)) { $seo = (object) $seo; }
  if (!is_object($seo)) { $seo = (object) []; }

  // Helper to check model methods safely
  $hasMethod = function ($m, $fn) {
      return is_object($m) && method_exists($m, $fn);
  };

  // ---- Title ----
  $title = $seo->meta_title
        ?? ($hasMethod($model,'getSeoTitle') ? $model->getSeoTitle() : null)
        ?? ($model->title ?? config('app.name'));

  $suffix = config('seo.title_suffix');
  if ($suffix && !\Illuminate\Support\Str::contains($title, (string) $suffix)) {
      $title .= (config('seo.title_separator', ' | ')).$suffix;
  }

  // ---- Description ----
  $desc = $seo->meta_description
        ?? ($hasMethod($model,'getSeoDescriptionFallback') ? $model->getSeoDescriptionFallback() : null);
  $desc = $desc ? \Illuminate\Support\Str::limit(strip_tags($desc), 155) : null;

  // ---- Canonical ----
  $canonical = $seo->canonical_url
             ?? ($hasMethod($model,'getCanonicalFallback') ? $model->getCanonicalFallback() : url()->current());

  // Optionally strip some params from canonical
  $strip = (array) (config('seo.strip_params') ?? []);
  if ($strip) {
      $u = parse_url($canonical) ?: [];
      $qs = [];
      if (!empty($u['query'])) parse_str($u['query'], $qs);
      foreach ($strip as $k) unset($qs[$k]);
      $canonical = ($u['scheme'] ?? 'https').'://'.($u['host'] ?? request()->getHost()).($u['path'] ?? '')
                 .(count($qs) ? '?'.http_build_query($qs) : '');
  }

  // ---- Images ----
  $img = $seo->og_image
       ?? $seo->twitter_image
       ?? ($hasMethod($model,'getSeoImageFallback') ? $model->getSeoImageFallback() : null)
       ?? (config('seo.fallback_image') ? asset(config('seo.fallback_image')) : null);

  // ---- Robots ----
  $noindex  = ($seo->robots_noindex  ?? null);
  if ($noindex === null) {
      // default: allow indexing only if prod (or override via config)
      $noindex = ! (bool) (config('seo.allow_indexing', app()->isProduction()));
  }
  $nofollow = (bool) ($seo->robots_nofollow ?? false);
@endphp

@php
    // ---- OG type حسب نوع الصفحة/الموديل ----
    $ogType = 'website';
    if (is_object($model)) {
        if ($model instanceof \App\Models\Device) {
            $ogType = 'product';
        } elseif (
            $model instanceof \App\Models\Article ||
            $model instanceof \App\Models\NewsArticle ||
            $model instanceof \App\Models\Review
        ) {
            $ogType = 'article';
        }
    }

    // ---- عناوين وأوصاف OG/Twitter مع سلالم قوية ----
    $ogTitle = $seo->og_title ?? $title;
    $ogDesc  = $seo->og_description ?? $desc;

    $twTitle = $seo->twitter_title ?? $ogTitle;
    $twDesc  = $seo->twitter_description ?? $ogDesc;
@endphp



<title>{{ $title }}</title>
@if($desc)<meta name="description" content="{{ $desc }}">@endif
<link rel="canonical" href="{{ $canonical }}">

<meta name="robots" content="{{ $noindex ? 'noindex' : 'index' }}, {{ $nofollow ? 'nofollow' : 'follow' }}">

<meta property="og:site_name" content="{{ config('seo.site_name') }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:title" content="{{ $ogTitle }}">
@if($ogDesc)<meta property="og:description" content="{{ $ogDesc }}">@endif
<meta property="og:url" content="{{ $canonical }}">
@if($img)<meta property="og:image" content="{{ $img }}">@endif
@if(config('seo.facebook_app_id'))<meta property="fb:app_id" content="{{ config('seo.facebook_app_id') }}">@endif

<meta name="twitter:card" content="summary_large_image">
@if(config('seo.twitter_site'))<meta name="twitter:site" content="{{ config('seo.twitter_site') }}">@endif
<meta name="twitter:title" content="{{ $twTitle }}">
@if($twDesc)<meta name="twitter:description" content="{{ $twDesc }}">@endif
@if($img)<meta name="twitter:image" content="{{ $img }}">@endif

{{-- Optional JSON-LD --}}
{{-- Optional JSON-LD --}}
@php
    // read $seo->jsonld safely (stdClass may not have the property)
    $jsonldRaw = (is_object($seo) && property_exists($seo, 'jsonld')) ? $seo->jsonld : null;
    $jsonld    = is_string($jsonldRaw) ? trim($jsonldRaw) : '';
@endphp

@if($jsonld !== '')
    <script type="application/ld+json">{!! $jsonld !!}</script>
@else
    @if($ogType === 'article' && optional($model)->published_at)
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Article",
          "headline": @json($model->title ?? $model->name ?? ''),
          "datePublished": "{{ optional($model->published_at)->toIso8601String() }}",
          "image": @json($img),
          "mainEntityOfPage": @json($canonical)
        }
        </script>
    @elseif($ogType === 'product')
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Product",
          "name": @json($model->name ?? ''),
          "image": @json($img),
          "url": @json($canonical)
        }
        </script>
    @endif
@endif
