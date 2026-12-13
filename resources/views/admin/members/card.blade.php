@extends('layouts.app')
@section('title', 'بطاقة المشترك')
@section('content')
<div class="page-head no-print"><div><h1>بطاقة المشترك</h1><div class="sub">كود QR فريد — لا يتكرر بين مشتركين</div></div>
    <div class="d-flex gap-2">
        <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> طباعة</button>
        <form method="POST" action="{{ route('admin.members.qr.regenerate', $member) }}" data-confirm="سيتم إلغاء الكود الحالي وإنشاء كود جديد. متابعة؟">@csrf<button class="btn btn-outline-danger"><i class="bi bi-arrow-repeat"></i> كود جديد (فقدان البطاقة)</button></form>
        <a href="{{ route('admin.members.show', $member) }}" class="btn btn-light">رجوع</a>
    </div>
</div>
<div class="cards-grid single"><x-member-card :member="$member" /></div>
@endsection
@push('scripts')<script src="{{ asset('js/vendor/qrcode.js') }}"></script><script src="{{ asset('js/qr-render.js') }}"></script>@endpush
