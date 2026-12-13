@extends('layouts.portal')
@section('title', 'الرئيسية')
@section('content')
<div class="hero-card mb-3">
    <div class="text-white-50">أهلًا بك</div>
    <div class="big">{{ $member->name }}</div>
    <div class="mt-3 d-flex flex-wrap gap-2">
        @if($subscription)
            <span class="badge-soft success">اشتراكك ساري حتى {{ $subscription->ends_at->format('Y/m/d') }}</span>
            <span class="badge-soft {{ $subscription->days_left <= 5 ? 'warning' : 'info' }}">باقي {{ $subscription->days_left }} يوم</span>
        @else
            <span class="badge-soft danger">لا يوجد اشتراك ساري — جدّد من الاستقبال</span>
        @endif
        <span class="badge-soft ember">{{ $monthWorkouts }} تمرين هذا الشهر</span>
        <a href="{{ route('portal.card') }}" class="badge-soft info"><i class="bi bi-qr-code"></i> كودي للحضور</a>
    </div>
</div>

<h5 class="mb-2">تمرين اليوم</h5>
@if($todayDay)
    <a href="{{ route('portal.player', $todayDay) }}" class="day-card today mb-3">
        <div class="d-flex justify-content-between align-items-center">
            <div><div class="fs-5 fw-bold">{{ $todayDay->title }}</div><div class="text-muted small">{{ $todayDay->items->count() }} تمارين @if($todayDay->muscle_group) · {{ config('gym.muscle_groups')[$todayDay->muscle_group] }}@endif</div></div>
            @if($doneToday)<span class="badge-soft success"><i class="bi bi-check2-circle"></i> تم اليوم</span>
            @else<span class="btn btn-primary"><i class="bi bi-play-fill"></i> ابدأ</span>@endif
        </div>
    </a>
@elseif($plan)
    <div class="day-card mb-3"><div class="fw-bold">اليوم راحة 😴</div><div class="small text-muted">لا يوجد تمرين مجدول اليوم. يمكنك اختيار يوم من <a href="{{ route('portal.workouts') }}">جدولك</a>.</div></div>
@else
    <div class="day-card mb-3 text-muted">لم يتم تجهيز جدول تمرين لك بعد — اسأل الكابتن.</div>
@endif

<h5 class="mb-2 mt-4">حصصي القادمة</h5>
@forelse($bookings as $b)
    <div class="day-card mb-2 d-flex justify-content-between align-items-center">
        <div><div class="fw-bold">{{ $b->classSession->title }}</div><div class="small text-muted">{{ $b->classSession->starts_at->translatedFormat('l j M — h:i A') }} · {{ $b->classSession->trainer->name }}</div></div>
        <form method="POST" action="{{ route('portal.cancel', $b) }}" onsubmit="return confirm('إلغاء الحجز؟')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger">إلغاء</button></form>
    </div>
@empty
    <div class="text-muted small mb-2">لا توجد حجوزات. <a href="{{ route('portal.schedule') }}">احجز حصة</a></div>
@endforelse

@if($privateSessions->count())
<h5 class="mb-2 mt-4">حصصي الخاصة</h5>
@foreach($privateSessions as $p)
    <div class="day-card mb-2"><div class="fw-bold">مع الكابتن {{ $p->trainer->name }}</div><div class="small text-muted">{{ $p->starts_at->translatedFormat('l j M — h:i A') }}</div></div>
@endforeach
@endif
@endsection
