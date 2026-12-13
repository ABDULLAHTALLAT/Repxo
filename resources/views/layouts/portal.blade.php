<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="REPXO member portal: your QR card, workouts, classes, diet plan and body analysis.">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="{{ config('gym.designer') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'حسابي') — {{ config('gym.name') }}</title>
    <x-brand-head />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gym.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body class="portal-body">
<div class="portal-top">
    <a href="{{ route('portal.home') }}"><img src="{{ asset('brand/logo-light.svg') }}" alt="{{ config('gym.name') }}"></a>
    <div class="d-flex gap-2"><x-lang-switch class="btn-outline-light" />
    <form method="POST" action="{{ route('logout') }}">@csrf
        <button class="btn btn-sm btn-outline-light"><i class="bi bi-box-arrow-left"></i> خروج</button>
    </form></div>
</div>
<div class="portal-wrap">
    @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
    @yield('content')
</div>
<nav class="portal-nav">
    <a href="{{ route('portal.home') }}" class="{{ request()->routeIs('portal.home') ? 'active' : '' }}"><i class="bi bi-house-door"></i>الرئيسية</a>
    <a href="{{ route('portal.card') }}" class="{{ request()->routeIs('portal.card') ? 'active' : '' }}"><i class="bi bi-qr-code"></i>كودي</a>
    <a href="{{ route('portal.workouts') }}" class="{{ request()->routeIs('portal.workouts', 'portal.player') ? 'active' : '' }}"><i class="bi bi-lightning-charge"></i>تمارينى</a>
    <a href="{{ route('portal.schedule') }}" class="{{ request()->routeIs('portal.schedule') ? 'active' : '' }}"><i class="bi bi-calendar-check"></i>الحصص</a>
    <a href="{{ route('portal.diet') }}" class="{{ request()->routeIs('portal.diet') ? 'active' : '' }}"><i class="bi bi-egg-fried"></i>التغذية</a>
    <a href="{{ route('portal.body') }}" class="{{ request()->routeIs('portal.body') ? 'active' : '' }}"><i class="bi bi-person-bounding-box"></i>جسمي</a>
</nav>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
