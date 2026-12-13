@php
    $s = trans('site');
    $f = $s['footer'];
    $n = $s['nav'];
    $home = route('home');
    $wa = 'https://wa.me/'.config('gym.whatsapp').'?text='.rawurlencode($s['whatsapp']['msg']);
@endphp
<footer class="foot">
    <div class="wrap foot-in">
        <div>
            <img src="{{ asset('brand/logo-light.svg') }}" alt="REPXO" width="150" height="42">
            <p>{{ $f['tag'] }}</p>
        </div>
        <div>
            <h4>{{ $f['pages'] }}</h4>
            <a href="{{ $home }}">{{ $n['home'] }}</a>
            <a href="{{ $home }}#features">{{ $n['features'] }}</a>
            <a href="{{ $home }}#faq">{{ $n['faq'] }}</a>
            <a href="{{ route('about') }}">{{ $n['about'] }}</a>
            <a href="{{ route('contact') }}">{{ $n['contact'] }}</a>
            <a href="{{ route('login') }}">{{ $n['login'] }}</a>
        </div>
        <div>
            <h4>{{ $f['talk'] }}</h4>
            <a href="{{ $wa }}" rel="noopener" target="_blank"><i class="bi bi-whatsapp"></i> <span dir="ltr">{{ config('gym.phone') }}</span></a>
            <a href="mailto:{{ config('gym.email') }}"><i class="bi bi-envelope"></i> {{ config('gym.email') }}</a>
            <a href="{{ config('gym.github') }}" rel="noopener" target="_blank"><i class="bi bi-github"></i> GitHub</a>
            <a href="{{ route('home', ['lang' => 'en']) }}" hreflang="en" lang="en">English</a>
            <a href="{{ route('home', ['lang' => 'ar']) }}" hreflang="ar" lang="ar">العربية</a>
        </div>
    </div>
    <div class="wrap foot-bot">
        <span>© {{ date('Y') }} REPXO. {{ $f['rights'] }}</span>
        <span class="credit">{{ $f['design'] }} <a href="{{ config('gym.designer_url') }}" rel="noopener" target="_blank" class="credit-link">{{ config('gym.designer') }}</a></span>
    </div>
</footer>

{{-- Floating WhatsApp button --}}
<a class="wa-float" href="{{ $wa }}" target="_blank" rel="noopener" aria-label="{{ $s['whatsapp']['label'] }}" title="{{ $s['whatsapp']['label'] }}">
    <i class="bi bi-whatsapp"></i><span class="wa-tip">{{ $s['whatsapp']['label'] }}</span>
</a>

<script src="{{ asset('js/landing.js') }}" defer></script>
<script src="{{ asset('js/faq.js') }}" defer></script>
<script src="{{ asset('js/contact.js') }}" defer></script>
