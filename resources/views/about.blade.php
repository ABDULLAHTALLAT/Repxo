@php
    /* REPXO — About page (EN default / AR). Copy: lang/en|ar/site.php, key "about" */
    $s = trans('site');
    $a = $s['about'];
    $isAr = app()->getLocale() === 'ar';
    $active = 'about';
    $cta = route('contact');
    $seo = [
        'page' => 'about', 'title' => $a['meta']['title'], 'description' => $a['meta']['description'], 'keywords' => $a['meta']['keywords'],
        'graph' => [
            ['@type' => 'AboutPage', '@id' => route('about').'#page', 'url' => route('about'), 'name' => $a['meta']['title'], 'description' => $a['meta']['description'], 'inLanguage' => app()->getLocale(), 'about' => ['@id' => route('home').'#org']],
            ['@type' => 'Person', 'name' => config('gym.designer'), 'url' => config('gym.designer_url'), 'jobTitle' => 'Designer & developer'],
            ['@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $s['nav']['home'], 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $s['nav']['about'], 'item' => route('about')]]],
        ],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}" class="no-js">
<head>
@include('site.head')
</head>
<body class="page-sub">
@include('site.header')

<main id="main">
    <section class="hero hero-sub">
        <div class="hero-glow" aria-hidden="true"></div>
        <div class="wrap hero-sub-in">
            <span class="eyebrow"><i class="bi bi-lightning-charge-fill"></i> {{ $a['hero']['eyebrow'] }}</span>
            <h1>{{ $a['hero']['title_a'] }} <span class="lime">{{ $a['hero']['title_b'] }}</span></h1>
            <p class="lead">{{ $a['hero']['sub'] }}</p>
        </div>
    </section>

    <section class="strip" aria-label="REPXO in numbers">
        <div class="wrap strip-grid">
            @foreach($a['numbers'] as [$n, $l])<div><strong>{{ $n }}</strong><span>{{ $l }}</span></div>@endforeach
        </div>
    </section>

    <section class="sec">
        <div class="wrap story-grid">
            <div>
                <span class="kicker">{{ $a['story']['kicker'] }}</span>
                <h2>{{ $a['story']['title'] }}</h2>
            </div>
            <div class="story-text">
                @foreach($a['story']['paras'] as $p)<p>{{ $p }}</p>@endforeach
            </div>
        </div>
    </section>

    <section class="sec sec-dark">
        <div class="wrap">
            <div class="sec-head"><span class="kicker">{{ $a['pillars']['kicker'] }}</span><h2>{{ $a['pillars']['title'] }}</h2></div>
            <div class="feat-grid">
                @foreach($a['pillars']['items'] as $i => [$ico, $name, $desc])
                    <article class="feat reveal" style="--d:{{ $i * 80 }}ms"><span class="feat-ico"><i class="bi {{ $ico }}"></i></span><h3>{{ $name }}</h3><p>{{ $desc }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="sec-head"><span class="kicker">{{ $a['values']['kicker'] }}</span><h2>{{ $a['values']['title'] }}</h2></div>
            <div class="aud-grid">
                @foreach($a['values']['items'] as $i => [$ico, $name, $desc])
                    <article class="aud reveal" style="--d:{{ $i * 70 }}ms"><i class="bi {{ $ico }}"></i><h3>{{ $name }}</h3><p>{{ $desc }}</p></article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec sec-tint">
        <div class="wrap designer">
            <div>
                <span class="kicker">{{ $a['designer']['kicker'] }}</span>
                <h2>{{ $a['designer']['title'] }}</h2>
                <p class="muted">{{ $a['designer']['text'] }}</p>
                <a class="btn btn-ink btn-lg" href="{{ config('gym.designer_url') }}" rel="noopener" target="_blank"><i class="bi bi-box-arrow-up-right"></i> {{ $a['designer']['cta'] }}</a>
            </div>
            <div class="designer-card" aria-hidden="true">
                <img src="{{ asset('brand/logo-symbol.svg') }}" alt="" width="92" height="92">
                <b>{{ config('gym.designer') }}</b>
                <span dir="ltr">abdullahtallat.com</span>
            </div>
        </div>
    </section>

    <section class="cta-band">
        <div class="wrap cta-in">
            <h2>{{ $a['cta']['title'] }}</h2>
            <p>{{ $a['cta']['text'] }}</p>
            <div class="cta-row center">
                <a href="{{ route('contact') }}" class="btn btn-ink btn-lg">{{ $a['cta']['primary'] }} <i class="bi bi-arrow-right-short arrow"></i></a>
                <a href="{{ config('gym.github') }}" class="btn btn-outline-ink btn-lg" rel="noopener" target="_blank"><i class="bi bi-github"></i> {{ $a['cta']['secondary'] }}</a>
            </div>
        </div>
    </section>
</main>

@include('site.footer')
</body>
</html>
