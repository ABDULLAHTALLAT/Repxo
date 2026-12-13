@extends('layouts.portal')
@section('title', 'تمارينى')
@section('content')
@if(! $plan)
    <div class="day-card text-center text-muted">لم يتم تجهيز جدول تمرين لك بعد — اسأل الكابتن.</div>
@else
    <h4 class="mb-0">{{ $plan->title }}</h4>
    <div class="text-muted small mb-3">{{ $plan->goal }} @if($plan->trainer) · الكابتن {{ $plan->trainer->name }}@endif</div>
    @if($plan->notes)<div class="alert alert-info small">{{ $plan->notes }}</div>@endif
    @foreach($plan->days as $d)
        <a href="{{ route('portal.player', $d) }}" class="day-card mb-2 {{ $d->weekday === now()->dayOfWeek ? 'today' : '' }}">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="fw-bold fs-5">{{ $d->title }}</div>
                    <div class="small text-muted">{{ $d->weekday_label ?? 'أي يوم' }} · {{ $d->items->count() }} تمارين</div>
                    <div class="small mt-1">{{ $d->items->pluck('exercise.name')->take(4)->implode('، ') }}@if($d->items->count() > 4)…@endif</div>
                </div>
                @if(in_array($d->id, $doneIds))<span class="badge-soft success"><i class="bi bi-check2"></i> تم</span>@else<i class="bi bi-chevron-left fs-4 text-muted"></i>@endif
            </div>
        </a>
    @endforeach
@endif
@endsection
