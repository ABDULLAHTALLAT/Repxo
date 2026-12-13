<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="REPXO admin dashboard: members, QR attendance, subscriptions, billing, classes, workouts, nutrition and store.">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="{{ config('gym.designer') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'لوحة التحكم') — {{ config('gym.name') }}</title>
    <x-brand-head />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gym.css') }}" rel="stylesheet">
    @stack('head')
</head>
<body>
@php
    $nav = [
        'الرئيسية' => [
            ['admin.dashboard', 'bi-speedometer2', 'لوحة التحكم', 'admin.dashboard'],
            ['admin.attendance.index', 'bi-qr-code-scan', 'الحضور والانصراف', 'admin.attendance.*'],
        ],
        'المشتركين' => [
            ['admin.members.index', 'bi-people', 'المشتركين', 'admin.members.index'],
            ['admin.members.cards', 'bi-person-vcard', 'بطاقات QR', 'admin.members.cards'],
            ['admin.subscriptions.index', 'bi-card-checklist', 'الاشتراكات', 'admin.subscriptions.*'],
            ['admin.plans.index', 'bi-tags', 'الباقات', 'admin.plans.*'],
            ['admin.payments.index', 'bi-cash-coin', 'المدفوعات', 'admin.payments.*'],
        ],
        'التدريب' => [
            ['admin.trainers.index', 'bi-person-badge', 'الكباتن', 'admin.trainers.*'],
            ['admin.class-sessions.index', 'bi-calendar-event', 'الحصص والحجوزات', 'admin.class-sessions.*'],
            ['admin.private-sessions.index', 'bi-person-video3', 'الحصص الخاصة', 'admin.private-sessions.*'],
            ['admin.workout-plans.index', 'bi-clipboard2-pulse', 'جداول التمرين', 'admin.workout-plans.*'],
            ['admin.exercises.index', 'bi-lightning-charge', 'مكتبة التمارين', 'admin.exercises.*'],
        ],
        'التغذية والجسم' => [
            ['admin.assessments.index', 'bi-person-bounding-box', 'تقييم وتحليل الجسم', 'admin.assessments.*'],
            ['admin.diet-plans.index', 'bi-egg-fried', 'برامج التغذية', 'admin.diet-plans.*'],
            ['admin.nutritionists.index', 'bi-heart-pulse', 'أخصائيو التغذية', 'admin.nutritionists.*'],
        ],
        'المتجر' => [
            ['admin.products.index', 'bi-box-seam', 'المنتجات', 'admin.products.*'],
            ['admin.orders.index', 'bi-bag-check', 'المبيعات', 'admin.orders.index'],
            ['admin.orders.report', 'bi-bar-chart', 'تقرير المنتجات', 'admin.orders.report'],
        ],
    ];
@endphp
<div class="app">
    <aside class="sidebar" id="sidebar">
        <a href="{{ route('admin.dashboard') }}" class="brand"><img src="{{ asset('brand/logo-light.svg') }}" alt="{{ config('gym.name') }}"></a>
        @foreach($nav as $group => $links)
            <div class="nav-group">{{ $group }}</div>
            @foreach($links as [$route, $icon, $label, $pattern])
                <a href="{{ route($route) }}" class="side-link {{ request()->routeIs($pattern) ? 'active' : '' }}">
                    <i class="bi {{ $icon }}"></i> {{ $label }}
                </a>
            @endforeach
        @endforeach
        <div class="side-foot">
            <div class="fw-bold text-white">{{ auth()->user()->name }}</div>
            <div class="small mb-2">{{ auth()->user()->role === 'admin' ? 'مدير النظام' : 'موظف استقبال' }}</div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="btn btn-sm btn-outline-light w-100"><i class="bi bi-box-arrow-left"></i> تسجيل الخروج</button>
            </form>
        </div>
    </aside>

    <div class="main">
        <div class="topbar">
            <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="bi bi-list fs-5"></i></button>
            <form action="{{ route('admin.members.index') }}" class="flex-grow-1" style="max-width:420px">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input name="q" class="form-control" placeholder="ابحث عن مشترك بالاسم أو الهاتف أو الكود…">
                </div>
            </form>
            <div class="ms-auto d-flex align-items-center gap-3"><span class="text-muted small d-none d-md-block">{{ now()->translatedFormat('l j F Y') }}</span><x-lang-switch /></div>
        </div>

        <main class="content">
            @if(session('success'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle"></i> {{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if(session('error'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle"></i> {{ session('error') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
            @if($errors->any() && ! request()->routeIs('login'))
                <div class="alert alert-danger"><b>برجاء تصحيح الأخطاء التالية:</b><ul class="mb-0 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => {
        if (!confirm(f.dataset.confirm)) e.preventDefault();
    }));
</script>
@stack('scripts')
</body>
</html>
