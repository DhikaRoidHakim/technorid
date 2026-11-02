User-agent: *
@if (app()->isProduction())
Disallow:
@else
Disallow: /
@endif

Sitemap: {{ route('sitemap') }}
