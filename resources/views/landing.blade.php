@php
    /* ------------------------------------------------------------------
       REPXO public home page (EN default / AR) — SEO + GEO ready
       Copy: lang/en/landing.php + lang/ar/landing.php (shared bits in site.php)
    ------------------------------------------------------------------ */
    $t = trans('landing');
    $lang = app()->getLocale();
    $isAr = $lang === 'ar';
    $repo = config('gym.github');
    $icons = ['dashboard' => 'bi-speedometer2', 'qr' => 'bi-qr-code-scan', 'members' => 'bi-people', 'schedule' => 'bi-calendar-event', 'billing' => 'bi-credit-card-2-front', 'workouts' => 'bi-play-circle', 'nutrition' => 'bi-heart-pulse', 'shop' => 'bi-bag-check', 'portal' => 'bi-phone'];
    $cta = auth()->check() ? (auth()->user()->isMember() ? route('portal.home') : route('admin.dashboard')) : route('login');
    $active = 'home';
    $seo = [
        'page' => 'home', 'title' => $t['meta']['title'], 'description' => $t['meta']['description'], 'keywords' => $t['meta']['keywords'],
        'graph' => [
            ['@type' => 'SoftwareApplication', '@id' => route('home').'#app', 'name' => 'REPXO', 'applicationCategory' => 'BusinessApplication', 'applicationSubCategory' => 'Gym management software',
                'operatingSystem' => 'Web (PHP 8.2+, Laravel 12)', 'description' => $t['meta']['description'], 'url' => route('home'), 'image' => asset('brand/og-image.png'), 'inLanguage' => ['en', 'ar'],
                'license' => 'https://opensource.org/licenses/MIT', 'isAccessibleForFree' => true, 'creator' => ['@type' => 'Person', 'name' => config('gym.designer'), 'url' => config('gym.designer_url')],
                'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
                'featureList' => array_map(fn ($i) => $i[1], $t['features']['items']), 'publisher' => ['@id' => route('home').'#org']],
            ['@type' => 'FAQPage', 'inLanguage' => $lang, 'mainEntity' => array_map(fn ($q) => ['@type' => 'Question', 'name' => $q[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $q[1]]], $t['faq']['items'])],
            ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'REPXO', 'item' => route('home')]]],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ $lang }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}" class="no-js">
<head>
@include('site.head')
</head>
<body class="page-home">
@include('site.header')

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

{{-- ===================== TOUR ===================== --}}
<section class="sec sec-tint" id="tour">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['tour']['kicker'] }}</span>
            <h2>{{ $t['tour']['title'] }}</h2>
        </div>
        @foreach($t['tour']['items'] as $i => [$ico, $name, $desc, $panel, $rows])
            <div class="tour-row {{ $i % 2 ? 'flip' : '' }} reveal">
                <div class="tour-copy">
                    <span class="tour-ico"><i class="bi {{ $ico }}"></i></span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $desc }}</p>
                </div>
                <div class="panel" aria-hidden="true">
                    <div class="panel-head"><i></i><i></i><i></i><b>{{ $panel }}</b></div>
                    @foreach($rows as [$a, $b])
                        <div class="panel-row"><span>{{ $a }}</span><em>{{ $b }}</em></div>
                    @endforeach
                </div>
            </div>
        @endforeach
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

{{-- ===================== AUDIENCE ===================== --}}
<section class="sec" id="audience">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['audience']['kicker'] }}</span>
            <h2>{{ $t['audience']['title'] }}</h2>
        </div>
        <div class="aud-grid">
            @foreach($t['audience']['items'] as $i => [$ico, $name, $desc])
                <article class="aud reveal" style="--d:{{ $i * 70 }}ms"><i class="bi {{ $ico }}"></i><h3>{{ $name }}</h3><p>{{ $desc }}</p></article>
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

{{-- ===================== BILINGUAL ===================== --}}
<section class="sec sec-dark" id="bilingual">
    <div class="wrap bi-grid">
        <div>
            <span class="kicker">{{ $t['bilingual']['kicker'] }}</span>
            <h2>{{ $t['bilingual']['title'] }}</h2>
            <p class="bi-text">{{ $t['bilingual']['text'] }}</p>
        </div>
        <div class="bi-cards" aria-hidden="true">
            @foreach(['en_card' => 'en', 'ar_card' => 'ar'] as $key => $code)
                @php [$name, $hello, $sub, $dir] = $t['bilingual'][$key]; @endphp
                <div class="bi-card" dir="{{ strtolower($dir) }}" lang="{{ $code }}">
                    <span class="bi-tag">{{ $name }} · {{ $dir }}</span>
                    <strong>{{ $hello }}</strong>
                    <p>{{ $sub }}</p>
                    <div class="bi-chip"><i class="bi bi-qr-code"></i> GP-7K2Q9</div>
                </div>
            @endforeach
        </div>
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

{{-- ===================== SECURITY / STACK ===================== --}}
<section class="sec" id="trust">
    <div class="wrap">
        <div class="sec-head">
            <span class="kicker">{{ $t['security']['kicker'] }}</span>
            <h2>{{ $t['security']['title'] }}</h2>
        </div>
        <div class="aud-grid">
            @foreach($t['security']['items'] as $i => [$ico, $name, $desc])
                <article class="aud reveal" style="--d:{{ $i * 70 }}ms"><i class="bi {{ $ico }}"></i><h3>{{ $name }}</h3><p>{{ $desc }}</p></article>
            @endforeach
        </div>
        <div class="stack"><b>{{ $t['security']['stack_title'] }}</b>@foreach($t['security']['stack'] as $x)<span>{{ $x }}</span>@endforeach</div>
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
                <details name="faq" {{ $i === 0 ? 'open' : '' }}><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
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
            <a href="{{ route('contact') }}" class="btn btn-outline-ink btn-lg"><i class="bi bi-chat-dots"></i> {{ trans('site.nav.contact') }}</a>
        </div>
    </div>
</section>
</main>

@include('site.footer')
</body>
</html>
