@php
    $s = trans('site');
    $n = $s['nav'];
    $isAr = app()->getLocale() === 'ar';
    $home = route('home');
    $cta = auth()->check() ? (auth()->user()->isMember() ? route('portal.home') : route('admin.dashboard')) : route('login');
    $link = fn ($page) => $page === ($active ?? '') ? 'active' : '';
@endphp
<a class="skip" href="#main">{{ $n['skip'] }}</a>
<header class="nav" id="top">
    <div class="wrap nav-in">
        <a href="{{ $home }}" class="nav-logo" aria-label="REPXO"><img src="{{ asset('brand/logo-light.svg') }}" alt="REPXO" width="180" height="50"></a>
        <nav class="nav-links" id="navLinks" aria-label="Main">
            <a href="{{ $home }}" class="{{ $link('home') }}">{{ $n['home'] }}</a>
            <a href="{{ $home }}#features">{{ $n['features'] }}</a>
            <a href="{{ $home }}#how">{{ $n['how'] }}</a>
            <a href="{{ $home }}#faq">{{ $n['faq'] }}</a>
            <a href="{{ route('about') }}" class="{{ $link('about') }}">{{ $n['about'] }}</a>
            <a href="{{ route('contact') }}" class="{{ $link('contact') }}">{{ $n['contact'] }}</a>
        </nav>
        <div class="nav-actions">
            <a class="lang-pill" href="{{ route($active, ['lang' => $isAr ? 'en' : 'ar']) }}" hreflang="{{ $isAr ? 'en' : 'ar' }}" lang="{{ $isAr ? 'en' : 'ar' }}"><i class="bi bi-translate"></i> {{ $n['switch'] }}</a>
            <a class="btn btn-lime btn-sm" href="{{ $cta }}">{{ auth()->check() ? $n['dashboard'] : $n['login'] }}</a>
            <button class="burger" id="burger" aria-label="{{ $n['menu'] }}" aria-expanded="false" aria-controls="navLinks"><i class="bi bi-list"></i></button>
        </div>
    </div>
</header>
