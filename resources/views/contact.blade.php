@php
    /* REPXO — Contact page (EN default / AR). Copy: lang/en|ar/site.php, key "contact" */
    $s = trans('site');
    $c = $s['contact'];
    $isAr = app()->getLocale() === 'ar';
    $active = 'contact';
    $cta = route('login');
    $wa = 'https://wa.me/'.config('gym.whatsapp').'?text='.rawurlencode($s['whatsapp']['msg']);
    $values = [
        'phone' => ['+20 122 544 7438', $wa, true],
        'email' => [config('gym.email'), 'mailto:'.config('gym.email'), true],
        'site' => ['abdullahtallat.com', config('gym.designer_url'), true],
        'geo' => [$isAr ? 'القاهرة، مصر' : 'Cairo, Egypt', null, false],
    ];
    $seo = [
        'page' => 'contact', 'title' => $c['meta']['title'], 'description' => $c['meta']['description'], 'keywords' => $c['meta']['keywords'],
        'graph' => [
            ['@type' => 'ContactPage', '@id' => route('contact').'#page', 'url' => route('contact'), 'name' => $c['meta']['title'], 'description' => $c['meta']['description'], 'inLanguage' => app()->getLocale()],
            ['@type' => 'BreadcrumbList', 'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => $s['nav']['home'], 'item' => route('home')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $s['nav']['contact'], 'item' => route('contact')]]],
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
            <span class="eyebrow"><i class="bi bi-chat-dots-fill"></i> {{ $c['hero']['eyebrow'] }}</span>
            <h1>{{ $c['hero']['title_a'] }} <span class="lime">{{ $c['hero']['title_b'] }}</span></h1>
            <p class="lead">{{ $c['hero']['sub'] }}</p>
        </div>
    </section>

    <section class="sec">
        <div class="wrap">
            <div class="contact-cards">
                @foreach($c['cards'] as $i => [$ico, $name, $desc, $key])
                    @php [$text, $href, $ext] = $values[$key]; @endphp
                    @php $tag = $href ? 'a' : 'div'; @endphp
                    <{{ $tag }} @if($href) href="{{ $href }}" @if($ext) target="_blank" rel="noopener" @endif @endif class="ccard reveal {{ $key === 'phone' ? 'ccard-wa' : '' }}" style="--d:{{ $i * 70 }}ms">
                        <span class="ccard-ico"><i class="bi {{ $ico }}"></i></span>
                        <h3>{{ $name }}</h3>
                        <p>{{ $desc }}</p>
                        <b dir="ltr">{{ $text }}</b>
                    </{{ $tag }}>
                @endforeach
            </div>
        </div>
    </section>

    <section class="sec sec-tint">
        <div class="wrap form-grid">
            <div>
                <h2>{{ $c['quick']['title'] }}</h2>
                <div class="faq quick">
                    @foreach($c['quick']['items'] as $i => [$q, $a])
                        <details name="quick" {{ $i === 0 ? 'open' : '' }}><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
                    @endforeach
                </div>
            </div>

            <form class="cform" id="contactForm" novalidate
                  data-wa="{{ config('gym.whatsapp') }}" data-email="{{ config('gym.email') }}"
                  data-subject="{{ $c['form']['subject'] }}" data-required="{{ $c['form']['required'] }}"
                  data-labels='@json($c['form']['tpl'])'>
                <h2>{{ $c['form']['title'] }}</h2>
                <p class="muted">{{ $c['form']['sub'] }}</p>
                <div class="row2">
                    <label>{{ $c['form']['name'] }}<input type="text" name="name" autocomplete="name" required></label>
                    <label>{{ $c['form']['phone'] }}<input type="tel" name="phone" dir="ltr" autocomplete="tel"></label>
                </div>
                <div class="row2">
                    <label>{{ $c['form']['gym'] }}<input type="text" name="gym"></label>
                    <label>{{ $c['form']['topic'] }}
                        <select name="topic">@foreach($c['form']['topics'] as $tp)<option>{{ $tp }}</option>@endforeach</select>
                    </label>
                </div>
                <label>{{ $c['form']['message'] }}<textarea name="message" rows="5" required></textarea></label>
                <p class="form-err" id="formErr" role="alert" hidden></p>
                <div class="cta-row">
                    <button type="button" class="btn btn-wa btn-lg" data-send="wa"><i class="bi bi-whatsapp"></i> {{ $c['form']['whatsapp'] }}</button>
                    <button type="button" class="btn btn-ink btn-lg" data-send="email"><i class="bi bi-envelope"></i> {{ $c['form']['email'] }}</button>
                </div>
                <small class="form-note">{{ $c['form']['note'] }}</small>
            </form>
        </div>
    </section>
</main>

@include('site.footer')
</body>
</html>
