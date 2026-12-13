@extends('layouts.portal')
@section('title', 'التغذية')
@section('content')
@if($nutritionist)
    <div class="day-card mb-3 d-flex align-items-center gap-3"><span class="avatar ember"><i class="bi bi-heart-pulse"></i></span>
        <div><div class="small text-muted">أخصائي التغذية</div><div class="fw-bold">د. {{ $nutritionist->name }}</div>@if($nutritionist->phone)<a class="small" href="tel:{{ $nutritionist->phone }}">{{ $nutritionist->phone }}</a>@endif</div></div>
@endif
@if(! $plan)
    <div class="day-card text-center text-muted">لم يتم تجهيز برنامج تغذية لك بعد — اسأل الأخصائي.</div>
@else
    <div class="hero-card mb-3"><div class="text-white-50">{{ $plan->title }}</div><div class="big">{{ number_format($plan->calories) }} سعر / يوم</div>
        <div class="mt-2 d-flex flex-wrap gap-2"><span class="badge-soft danger">بروتين {{ $plan->protein_g }}ج</span><span class="badge-soft warning">كارب {{ $plan->carbs_g }}ج</span><span class="badge-soft info">دهون {{ $plan->fat_g }}ج</span><span class="badge-soft success">ماء {{ $plan->water_l }} لتر</span></div></div>
    @foreach($plan->meals as $m)
        <div class="day-card mb-2"><div class="d-flex justify-content-between"><div class="fw-bold">{{ $m->name }}</div><div class="text-muted small"><i class="bi bi-clock"></i> {{ $m->meal_time }}</div></div>
            <div class="small text-muted mt-1" style="white-space:pre-line">{{ $m->foods }}</div>
            <div class="mt-2"><span class="badge-soft ember">{{ $m->calories }} سعر</span> <span class="badge-soft secondary">ب {{ $m->protein_g }}</span> <span class="badge-soft secondary">ك {{ $m->carbs_g }}</span> <span class="badge-soft secondary">د {{ $m->fat_g }}</span></div></div>
    @endforeach
    @if($plan->notes)<div class="alert alert-info small mt-3">{{ $plan->notes }}</div>@endif
@endif
@endsection
