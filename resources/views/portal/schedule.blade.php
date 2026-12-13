@extends('layouts.portal')
@section('title', 'الحصص')
@section('content')
<h4 class="mb-3">حصص الأسبوعين القادمين</h4>
@unless($isActive)<div class="alert alert-warning">اشتراكك غير ساري، لن تتمكن من الحجز قبل التجديد.</div>@endunless
@forelse($sessions as $date => $list)
    <div class="fw-bold text-muted mt-3 mb-2">{{ \Carbon\Carbon::parse($date)->translatedFormat('l j F') }}</div>
    @foreach($list as $s)
        @php $mine = $myBookings->get($s->id); $full = $s->active_bookings_count >= $s->capacity; @endphp
        <div class="day-card mb-2 d-flex justify-content-between align-items-center">
            <div>
                <div class="fw-bold">{{ $s->title }}</div>
                <div class="small text-muted">{{ $s->starts_at->format('h:i A') }} · {{ $s->trainer->name }} @if($s->room)· {{ $s->room }}@endif</div>
                <div class="small {{ $full ? 'text-danger' : 'text-muted' }}">{{ $s->active_bookings_count }} / {{ $s->capacity }} مكان</div>
            </div>
            @if($mine)
                <form method="POST" action="{{ route('portal.cancel', $mine) }}" onsubmit="return confirm('إلغاء الحجز؟')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">إلغاء الحجز</button></form>
            @elseif($full)<span class="badge-soft danger">مكتملة</span>
            @else
                <form method="POST" action="{{ route('portal.book', $s) }}">@csrf<button class="btn btn-sm btn-primary" @disabled(! $isActive)>احجز</button></form>
            @endif
        </div>
    @endforeach
@empty
    <div class="day-card text-center text-muted">لا توجد حصص مجدولة حاليًا</div>
@endforelse
@endsection
