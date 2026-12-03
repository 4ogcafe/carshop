<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @php($seo = $page['props']['seo'] ?? null)
    @php($crawl = \App\Support\Crawlable::forPage($page))
    @if ($seo)
        <title inertia>{{ $seo['title'] }}</title>
        <meta inertia="description" name="description" content="{{ $seo['description'] }}" />
        <link inertia="canonical" rel="canonical" href="{{ $seo['canonical'] }}" />
        <meta inertia="robots" name="robots" content="{{ $seo['robots'] }}" />
        <link inertia="alt-ja" rel="alternate" hreflang="ja" href="{{ $seo['alternates']['ja'] }}" />
        <link inertia="alt-en" rel="alternate" hreflang="en" href="{{ $seo['alternates']['en'] }}" />
        <link inertia="alt-x" rel="alternate" hreflang="x-default" href="{{ $seo['alternates']['ja'] }}" />
        <meta inertia="og:site_name" property="og:site_name" content="{{ $seo['site_name'] ?? 'バクリモーター' }}" />
        <meta inertia="og:locale" property="og:locale" content="{{ $seo['og_locale'] ?? 'ja_JP' }}" />
        <meta inertia="og:title" property="og:title" content="{{ $seo['title'] }}" />
        <meta inertia="og:description" property="og:description" content="{{ $seo['description'] }}" />
        <meta inertia="og:url" property="og:url" content="{{ $seo['canonical'] }}" />
        <meta inertia="og:image" property="og:image" content="{{ $seo['image'] }}" />
        <meta inertia="og:image:width" property="og:image:width" content="1200" />
        <meta inertia="og:image:height" property="og:image:height" content="630" />
        <meta inertia="og:image:alt" property="og:image:alt" content="{{ $seo['title'] }}" />
        <meta inertia="og:type" property="og:type" content="{{ $seo['og_type'] ?? 'website' }}" />
        <meta inertia="twitter:card" name="twitter:card" content="summary_large_image" />
        <meta inertia="twitter:title" name="twitter:title" content="{{ $seo['title'] }}" />
        <meta inertia="twitter:description" name="twitter:description" content="{{ $seo['description'] }}" />
        <meta inertia="twitter:image" name="twitter:image" content="{{ $seo['image'] }}" />
        <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $seo['json_ld']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @if ($crawl['json_ld'])
            <script type="application/ld+json">{!! json_encode($crawl['json_ld'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
        @endif
    @endif
    <script src="/js/geo-boot.js"></script>
    <style>.js #geo{position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}</style>
    <link rel="icon" href="/favicon.ico?v=2" sizes="any" />
    <link rel="icon" type="image/png" href="/favicon-32.png?v=2" sizes="32x32" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Noto+Sans+JP:wght@400;500;700;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="antialiased bg-gray-50 text-gray-900">
    <script data-page="app" type="application/json">{!! json_encode($page, JSON_HEX_TAG) !!}</script>
    <div id="app">{!! $crawl['html'] !!}</div>
</body>
</html>
