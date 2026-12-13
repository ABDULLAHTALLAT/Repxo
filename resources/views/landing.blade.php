@php
    /* ------------------------------------------------------------------
       REPXO public landing page (EN default / AR) — SEO + GEO ready
       All copy lives in lang/en/landing.php and lang/ar/landing.php
    ------------------------------------------------------------------ */
    $t = trans('landing');
    $lang = app()->getLocale();
    $isAr = $lang === 'ar';
    $base = rtrim(config('app.url'), '/');
    $urlEn = url('/');
    $urlAr = url('/').'?lang=ar';
    $canonical = $isAr ? $urlAr : $urlEn;
    $og = asset('brand/og-image.png');
    $repo = config('gym.github');
    $icons = ['dashboard' => 'bi-speedometer2', 'qr' => 'bi-qr-code-scan', 'members' => 'bi-people', 'schedule' => 'bi-calendar-event', 'billing' => 'bi-credit-card-2-front', 'workouts' => 'bi-play-circle', 'nutrition' => 'bi-heart-pulse', 'shop' => 'bi-bag-check', 'portal' => 'bi-phone'];
    $cta = auth()->check() ? (auth()->user()->isMember() ? route('portal.home') : route('admin.dashboard')) : route('login');

    // ---- Structured data (JSON-LD): Organization, WebSite, SoftwareApplication, FAQPage, BreadcrumbList ----
    $graph = [
        '@context' => 'https://schema.org',
        '@graph' => [
            ['@type' => 'Organization', '@id' => $urlEn.'#org', 'name' => 'REPXO', 'url' => $urlEn, 'logo' => asset('brand/icon-512.png'), 'sameAs' => [$repo],
                'areaServed' => ['@type' => 'Country', 'name' => 'Egypt'],
                'address' => ['@type' => 'PostalAddress', 'addressLocality' => 'Cairo', 'addressCountry' => 'EG']],
            ['@type' => 'WebSite', '@id' => $urlEn.'#website', 'url' => $urlEn, 'name' => 'REPXO', 'inLanguage' => ['en', 'ar'], 'publisher' => ['@id' => $urlEn.'#org']],
            ['@type' => 'SoftwareApplication', '@id' => $urlEn.'#app', 'name' => 'REPXO', 'applicationCategory' => 'BusinessApplication', 'applicationSubCategory' => 'Gym management software',
                'operatingSystem' => 'Web (PHP 8.2+, Laravel 12)', 'description' => $t['meta']['description'], 'url' => $urlEn, 'image' => $og, 'inLanguage' => ['en', 'ar'],
                'license' => 'https://opensource.org/licenses/MIT', 'isAccessibleForFree' => true,
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
                'featureList' => array_map(fn ($i) => $i[1], $t['features']['items']),
                'publisher' => ['@id' => $urlEn.'#org']],
            ['@type' => 'FAQPage', 'inLanguage' => $lang, 'mainEntity' => array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $t['faq']['items'])],
            ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'REPXO', 'item' => $canonical]]],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $t['meta']['title'] }}</title>
    <meta name="description" content="{{ $t['meta']['description'] }}">
    <meta name="keywords" content="{{ $t['meta']['keywords'] }}">
    <meta name="author" content="REPXO">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="{{ $canonical }}">
    <link rel="alternate" hreflang="en" href="{{ $urlEn }}">
    <link rel="alternate" hreflang="ar" href="{{ $urlAr }}">
    <link rel="alternate" hreflang="x-default" href="{{ $urlEn }}">
    <link rel="alternate" type="text/plain" href="{{ url('/llms.txt') }}" title="LLMs.txt">

    {{-- GEO: geographic targeting (Cairo, Egypt) --}}
    <meta name="geo.region" content="EG-C">
    <meta name="geo.placename" content="{{ $t['meta']['placename'] }}">
    <meta name="geo.position" content="30.0444;31.2357">
    <meta name="ICBM" content="30.0444, 31.2357">
    <meta name="content-language" content="{{ $lang }}">

    {{-- Open Graph / Twitter --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="REPXO">
    <meta property="og:title" content="{{ $t['meta']['title'] }}">
    <meta property="og:description" content="{{ $t['meta']['description'] }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:image" content="{{ $og }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="REPXO — smart gym management system">
    <meta property="og:locale" content="{{ $t['meta']['og_locale'] }}">
    <meta property="og:locale:alternate" content="{{ $isAr ? 'en_US' : 'ar_AR' }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $t['meta']['title'] }}">
    <meta name="twitter:description" content="{{ $t['meta']['description'] }}">
    <meta name="twitter:image" content="{{ $og }}">

    <x-brand-head />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
    <script>document.documentElement.classList.replace('no-js', 'js');</script>
    <script type="application/ld+json">{!! json_encode($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

{{-- ===================== NAV ===================== --}}
<header class="nav" id="top">
    <div class="wrap nav-in">
        <a href="{{ route('home') }}" class="nav-logo" aria-label="REPXO"><img src="{{ asset('brand/logo-light.svg') }}" alt="REPXO" width="180" height="50"></a>
        <nav class="nav-links" id="navLinks" aria-label="Main">
            <a href="#what">{{ $t['nav']['what'] }}</a>
            <a href="#features">{{ $t['nav']['features'] }}</a>
            <a href="#impact">{{ $t['nav']['impact'] }}</a>
            <a href="#how">{{ $t['nav']['how'] }}</a>
            <a href="#faq">{{ $t['nav']['faq'] }}</a>
        </nav>
        <div class="nav-actions">
            <a class="lang-pill" href="{{ route('home', ['lang' => $isAr ? 'en' : 'ar']) }}" hreflang="{{ $isAr ? 'en' : 'ar' }}" lang="{{ $isAr ? 'en' : 'ar' }}"><i class="bi bi-translate"></i> {{ $t['footer']['lang'] }}</a>
            <a class="btn btn-lime btn-sm" href="{{ $cta }}">{{ auth()->check() ? $t['nav']['dashboard'] : $t['nav']['login'] }}</a>
            <button class="burger" id="burger" aria-label="{{ $t['nav']['menu'] }}" aria-expanded="false" aria-controls="navLinks"><i class="bi bi-list"></i></button>
        </div>
    </div>
</header>

<main id="main">
{{-- ===================== HERO ===================== --}}
<section class="hero">
    <div class="hero-glow" aria-hidden="true"></div>
    <div class="wrap hero-grid">
        <div class="hero-copy">
            <span class="eyebrow"><i class="bi bi-lightning-charge-fill"></i> {{ $t['hero']['eyebrow'] }}</span>
            <h1>{{ $t['hero']['title_a'] }} <span class="lime">{{ $t['hero']['title_b'] }}</span></h1>
            <p class="lead">{{ $t['hero']['sub'] }}</p>
            <div class="cta-row">
                <a href="{{ $cta }}" class="btn btn-lime btn-lg">{{ $t['hero']['cta_primary'] }} <i class="bi bi-arrow-right-short arrow"></i></a>
                <a href="#how" class="btn btn-ghost btn-lg">{{ $t['hero']['cta_secondary'] }}</a>
            </div>
            <ul class="trust">
                @foreach($t['hero']['trust'] as $tr)<li><i class="bi bi-check2"></i> {{ $tr }}</li>@endforeach
            </ul>
        </div>

        {{-- product preview (pure HTML/CSS) --}}
        <div class="hero-visual" aria-hidden="true">
            <div class="mock">
                <div class="mock-bar"><span></span><span></span><span></span><b>{{ $t['hero']['mock_title'] }}</b></div>
                <div class="mock-stats">
                    @foreach($t['hero']['mock_stats'] as [$lbl, $val])
                        <div><small>{{ $lbl }}</small><strong>{{ $val }}</strong></div>
                    @endforeach
                </div>
                <div class="mock-chart">
                    <small>{{ $t['hero']['mock_bars'] }}</small>
                    <div class="bars">@foreach([38, 52, 44, 70, 62, 88, 76] as $h)<i style="--h:{{ $h }}%"></i>@endforeach</div>
                </div>
            </div>
            <div class="scan-card">
                <div class="scan-head"><i class="bi bi-qr-code-scan"></i> {{ $t['hero']['mock_scan'] }}</div>
                <div class="qr"><i></i><i></i><i></i><i></i><span></span></div>
                <div class="scan-ok"><i class="bi bi-check-circle-fill"></i> {{ $t['hero']['mock_scan_ok'] }}</div>
            </div>
        </div>
    </div>
</section>

{{-- ===================== STRIP ===================== --}}
<section class="strip" aria-label="REPXO in numbers">
    <div class="wrap strip-grid">
        @foreach($t['strip'] as [$n, $l])
            <div><strong>{{ $n }}</strong><span>{{ $l }}</span></div>
        @endforeach
    </div>
</section>

{{-- ===================== WHAT ===================== --}}
<section class="sec" id="what">
    <div class="wrap what-grid">
        <div>
            <span class="kicker">{{ $t['what']['kicker'] }}</span>
            <h2>{{ $t['what']['title'] }}</h2>
            <p class="muted">{{ $t['what']['text'] }}</p>
        </div>
        <ul class="checks">
            @foreach($t['what']['points'] as $p)<li><i class="bi bi-lightning-charge-fill"></i><span>{{ $p }}</span></li>@endforeach
        </ul>
    </div>
</section>

{{-- ===================== FEATURES ===================== --}}
<section class="sec sec-dark" id="features">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['features']['kicker'] }}</span>
            <h2>{{ $t['features']['title'] }}</h2>
        </div>
        <div class="feat-grid">
            @foreach($t['features']['items'] as $i => [$key, $name, $desc])
                <article class="feat reveal" style="--d:{{ ($i % 3) * 80 }}ms">
                    <span class="feat-ico"><i class="bi {{ $icons[$key] }}"></i></span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $desc }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== IMPACT ===================== --}}
<section class="sec" id="impact">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['impact']['kicker'] }}</span>
            <h2>{{ $t['impact']['title'] }}</h2>
        </div>
        <div class="compare">
            <div class="cmp-col cmp-before"><h3><i class="bi bi-x-circle"></i> {{ $t['impact']['before_title'] }}</h3>
                <ul>@foreach($t['impact']['rows'] as $r)<li>{{ $r[0] }}</li>@endforeach</ul></div>
            <div class="cmp-col cmp-after"><h3><i class="bi bi-check-circle-fill"></i> {{ $t['impact']['after_title'] }}</h3>
                <ul>@foreach($t['impact']['rows'] as $r)<li>{{ $r[1] }}</li>@endforeach</ul></div>
        </div>
        <p class="impact-note">{{ $t['impact']['note'] }}</p>
    </div>
</section>

{{-- ===================== HOW ===================== --}}
<section class="sec sec-tint" id="how">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['how']['kicker'] }}</span>
            <h2>{{ $t['how']['title'] }}</h2>
        </div>
        <ol class="steps">
            @foreach($t['how']['steps'] as $i => [$name, $desc])
                <li class="reveal" style="--d:{{ $i * 70 }}ms"><span class="step-n">{{ $i + 1 }}</span><h3>{{ $name }}</h3><p>{{ $desc }}</p></li>
            @endforeach
        </ol>

        <div class="how-grid">
            <div class="code-card">
                <div class="code-head"><span>{{ $t['how']['code_label'] }}</span><button type="button" class="copy" data-copy="composer install&#10;composer gym&#10;php artisan serve"><i class="bi bi-clipboard"></i></button></div>
<pre dir="ltr"><code><span class="c-dim">$</span> composer install
<span class="c-dim">$</span> composer gym
<span class="c-dim">$</span> php artisan serve
<span class="c-dim"># →</span> http://127.0.0.1:8000</code></pre>
            </div>

            <div class="acc-card">
                <h3>{{ $t['how']['accounts_title'] }}</h3>
                <div class="table-wrap"><table>
                    <thead><tr>@foreach($t['how']['accounts_head'] as $h)<th>{{ $h }}</th>@endforeach</tr></thead>
                    <tbody>@foreach($t['how']['accounts'] as $row)<tr><td>{{ $row[0] }}</td><td dir="ltr"><code>{{ $row[1] }}</code></td><td dir="ltr"><code>{{ $row[2] }}</code></td><td dir="ltr"><code>{{ $row[3] }}</code></td></tr>@endforeach</tbody>
                </table></div>
                <h3 class="mt">{{ $t['how']['roles_title'] }}</h3>
                <ul class="roles">@foreach($t['how']['roles'] as [$r, $d])<li><b>{{ $r }}</b><span>{{ $d }}</span></li>@endforeach</ul>
            </div>
        </div>
    </div>
</section>

{{-- ===================== FAQ ===================== --}}
<section class="sec" id="faq">
    <div class="wrap faq-wrap">
        <div class="sec-head left">
            <span class="kicker">{{ $t['faq']['kicker'] }}</span>
            <h2>{{ $t['faq']['title'] }}</h2>
        </div>
        <div class="faq">
            @foreach($t['faq']['items'] as $i => [$q, $a])
                <details {{ $i === 0 ? 'open' : '' }}><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== CTA ===================== --}}
<section class="cta-band">
    <div class="wrap cta-in">
        <h2>{{ $t['cta']['title'] }}</h2>
        <p>{{ $t['cta']['text'] }}</p>
        <div class="cta-row center">
            <a href="{{ $cta }}" class="btn btn-ink btn-lg">{{ $t['cta']['primary'] }} <i class="bi bi-arrow-right-short arrow"></i></a>
            <a href="{{ $repo }}" class="btn btn-outline-ink btn-lg" rel="noopener" target="_blank"><i class="bi bi-github"></i> {{ $t['cta']['secondary'] }}</a>
        </div>
    </div>
</section>
</main>

{{-- ===================== FOOTER ===================== --}}
<footer class="foot">
    <div class="wrap foot-in">
        <div>
            <img src="{{ asset('brand/logo-light.svg') }}" alt="REPXO" width="150" height="42">
            <p>{{ $t['footer']['tag'] }}</p>
        </div>
        <div>
            <h4>{{ $t['footer']['links'] }}</h4>
            <a href="#features">{{ $t['nav']['features'] }}</a>
            <a href="#how">{{ $t['nav']['how'] }}</a>
            <a href="#faq">{{ $t['nav']['faq'] }}</a>
            <a href="{{ route('login') }}">{{ $t['nav']['login'] }}</a>
            <a href="{{ $repo }}" rel="noopener" target="_blank">GitHub</a>
        </div>
        <div>
            <h4>REPXO</h4>
            <a href="{{ route('home', ['lang' => 'en']) }}" hreflang="en" lang="en">English</a>
            <a href="{{ route('home', ['lang' => 'ar']) }}" hreflang="ar" lang="ar">العربية</a>
            <a href="{{ url('/llms.txt') }}">llms.txt</a>
            <a href="{{ route('sitemap') }}">sitemap.xml</a>
        </div>
    </div>
    <div class="wrap foot-bot"><span>© {{ date('Y') }} REPXO. {{ $t['footer']['rights'] }}</span><span>{{ $t['footer']['built'] }}</span></div>
</footer>

<script src="{{ asset('js/landing.js') }}" defer></script>
</body>
</html>
