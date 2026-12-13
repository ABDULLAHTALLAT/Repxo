@extends('layouts.app')
@section('title', 'بطاقات المشتركين')
@section('content')
<div class="page-head no-print"><div><h1>بطاقات المشتركين</h1><div class="sub">{{ $members->count() }} بطاقة جاهزة للطباعة</div></div>
    <button onclick="window.print()" class="btn btn-primary"><i class="bi bi-printer"></i> طباعة الكل</button></div>
<div class="cards-grid">@foreach($members as $m)<x-member-card :member="$m" />@endforeach</div>
@endsection
@push('scripts')<script src="{{ asset('js/vendor/qrcode.js') }}"></script><script src="{{ asset('js/qr-render.js') }}"></script>@endpush
