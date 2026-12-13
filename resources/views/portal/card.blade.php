@extends('layouts.portal')
@section('title', 'كودي')
@section('content')
<div class="text-center text-muted small mb-3">اعرض هذا الكود عند الاستقبال لتسجيل الحضور والانصراف</div>
<div class="cards-grid single"><x-member-card :member="$member" /></div>
@endsection
@push('scripts')<script src="{{ asset('js/vendor/qrcode.js') }}"></script><script src="{{ asset('js/qr-render.js') }}"></script>@endpush
