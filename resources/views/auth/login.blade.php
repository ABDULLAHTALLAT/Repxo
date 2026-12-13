<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sign in to REPXO — the smart gym management system with QR check-in, memberships, billing, workouts and nutrition.">
    <meta name="robots" content="noindex, nofollow">
    <meta name="author" content="{{ config('gym.designer') }}">
    <title>تسجيل الدخول — {{ config('gym.name') }}</title>
    <x-brand-head />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/gym.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-wrap">
    <div class="login-art">
        <a href="{{ route('home') }}" class="brand border-0 p-0"><img src="{{ asset('brand/logo-light.svg') }}" alt="{{ config('gym.name') }}" style="height:46px"></a>
        <div>
            <h2>كل مشترك، كل حصة، كل تمرين… <em>في مكان واحد.</em></h2>
            <p class="mt-3 text-white-50">إدارة الاشتراكات والكباتن والحجوزات والحصص الخاصة وجداول التمرين بالفيديو.</p>
        </div>
        <div class="small text-white-50">© {{ date('Y') }} {{ config('gym.name') }}</div>
    </div>
    <div class="login-form">
        <div class="position-absolute top-0 end-0 m-3"><x-lang-switch /></div>
        <form method="POST" action="{{ route('login') }}" style="width:100%;max-width:380px">
            @csrf
            <h3 class="mb-1">أهلًا بعودتك 👋</h3>
            <p class="text-muted mb-4">سجّل دخولك للمتابعة. المشترك يدخل برقم هاتفه.</p>

            @error('username')<div class="alert alert-danger py-2">{{ $message }}</div>@enderror

            <div class="mb-3">
                <label class="form-label fw-semibold">اسم المستخدم / رقم الهاتف</label>
                <input name="username" value="{{ old('username') }}" class="form-control form-control-lg" autofocus required>
            </div>
            <div class="mb-3">
                <label class="form-label fw-semibold">كلمة المرور</label>
                <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">تذكرني</label>
            </div>
            <button class="btn btn-primary btn-lg w-100">تسجيل الدخول</button>
        </form>
    </div>
</div>
</body>
</html>
