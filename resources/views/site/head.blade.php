@php
    /*
     | Shared <head> for the public pages (home, about, contact).
     | The page sets $seo = [page, title, description, keywords, graph] before including this.
    */
    $lang = app()->getLocale();
    $isAr = $lang === 'ar';
    $pageUrl = fn ($l) => route($seo['page'], $l === 'ar' ? ['lang' => 'ar'] : []);
    $canonical = $pageUrl($lang);
    $og = asset('brand/og-image.png');
    $homeEn = route('home');
    $org = ['@type' => 'Organization', '@id' => $homeEn.'#org', 'name' => 'REPXO', 'url' => $homeEn, 'logo' => asset('brand/icon-512.png'),
        'sameAs' => [config('gym.github'), config('gym.designer_url')],
        'areaServed' => ['@type' => 'Country', 'name' => 'Egypt'],
        'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Cairo', 'addressCountry' => 'EG'],
        'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'customer support', 'telephone' => '+'.config('gym.whatsapp'), 'email' => config('gym.email'), 'availableLanguage' => ['English', 'Arabic']]]];
    $graph = ['@context' => 'https://schema.org', '@graph' => array_merge([$org,
        ['@type' => 'WebSite', '@id' => $homeEn.'#website', 'url' => $homeEn, 'name' => 'REPXO', 'inLanguage' => ['en', 'ar'], 'publisher' => ['@id' => $homeEn.'#org']]],
        $seo['graph'] ?? [])];
@endphp
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $seo['title'] }}</title>
    <meta name="description" content="{{ $seo['description'] }}">
    <meta name="keywords" content="{{ $seo['keywords'] }}">
    <meta name="author" content="{{ config('gym.designer') }}">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="en" href="{{ $pageUrl('en') }}">
    <link rel="alternate" hreflang="ar" href="{{ $pageUrl('ar') }}">
    <link rel="alternate" hreflang="x-default" href="{{ $pageUrl('en') }}">
    <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLMs.txt">

    {{-- GEO: geographic targeting (Cairo, Egypt) --}}
    <meta name="geo.region" content="EG-C">
    <meta name="geo.placename" content="{{ $isAr ? 'القاهرة، مصر' : 'Cairo, Egypt' }}">
    <meta name="geo.position" content="30.0444;31.2357">
    <meta name="ICBM" content="30.0444, 31.2357">
    <meta name="content-language" content="{{ $lang }}">

    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="REPXO">
    <meta property="og:title" content="{{ $seo['title'] }}">
    <meta property="og:description" content="{{ $seo['description'] }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $og }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="REPXO — smart gym management system">
    <meta property="og:locale" content="{{ $isAr ? 'ar_AR' : 'en_US' }}">
    <meta property="og:locale:alternate" content="{{ $isAr ? 'en_US' : 'ar_AR' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seo['title'] }}">
    <meta name="twitter:description" content="{{ $seo['description'] }}">
    <meta name="twitter:image" content="{{ $og }}">

    <x-brand-head />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
    <link href="{{ asset('css/pages.css') }}" rel="stylesheet">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    <script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
