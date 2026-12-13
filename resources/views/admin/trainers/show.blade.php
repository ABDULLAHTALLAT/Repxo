@extends('layouts.app')
@section('title', $trainer->name)
@section('content')
<div class="page-head">
    <div class="d-flex align-items-center gap-3"><span class="avatar lg ember">{{ mb_substr($trainer->name, 0, 1) }}</span>
        <div><h1>{{ $trainer->name }}</h1><div class="sub">{{ $trainer->specialty ?: 'كابتن' }} · {{ $trainer->phone ?: 'بدون هاتف' }}</div></div></div>
    <div class="d-flex gap-2">
        <form class="d-flex gap-2"><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control"><button class="btn btn-dark">عرض</button></form>
        <a href="{{ route('admin.trainers.edit', $trainer) }}" class="btn btn-light"><i class="bi bi-pencil"></i></a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico"><i class="bi bi-people"></i></div><div><div class="num">{{ $stats['classes_done'] }}</div><div class="lbl">حصة جماعية منفذة ({{ $stats['attendees'] }} حضور)</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico steel"><i class="bi bi-person-video3"></i></div><div><div class="num">{{ $stats['private_done'] }}</div><div class="lbl">حصة برايفت منفذة</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico ink"><i class="bi bi-person-check"></i></div><div><div class="num">{{ $stats['private_members'] }}</div><div class="lbl">مشترك برايفت</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico green"><i class="bi bi-wallet2"></i></div><div><div class="num">{{ number_format($stats['total_earn']) }}</div><div class="lbl">المستحق ({{ config('gym.currency') }})</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card mb-3"><div class="card-head">المشتركين البرايفت — {{ $month->translatedFormat('F') }}</div>
            <table class="table"><thead><tr><th>المشترك</th><th>عدد الحصص</th><th>مستحق الكابتن</th></tr></thead><tbody>
            @forelse($privateMembers as $row)
                <tr><td><a href="{{ route('admin.members.show', $row['member']) }}" class="fw-bold text-reset">{{ $row['member']->name }}</a></td><td>{{ $row['count'] }}</td><td>{{ number_format($row['earn']) }}</td></tr>
            @empty
                <tr><td colspan="3"><div class="empty">لا توجد حصص برايفت مكتملة</div></td></tr>
            @endforelse
            </tbody></table>
        </div>
        <div class="card"><div class="card-head">حصص برايفت قادمة</div>
            @forelse($upcoming as $p)
                <div class="d-flex justify-content-between px-3 py-2 border-bottom"><span class="fw-bold">{{ $p->member->name }}</span><span class="text-muted">{{ $p->starts_at->translatedFormat('D j M — h:i A') }}</span></div>
            @empty
                <div class="empty">لا توجد حصص قادمة</div>
            @endforelse
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card"><div class="card-head">الحصص الجماعية — {{ $month->translatedFormat('F') }}</div>
            <table class="table"><thead><tr><th>الحصة</th><th>الموعد</th><th>الحجوزات</th><th>الحالة</th></tr></thead><tbody>
            @forelse($classes as $c)
                <tr><td><a href="{{ route('admin.class-sessions.show', $c) }}" class="fw-bold text-reset">{{ $c->title }}</a></td><td>{{ $c->starts_at->translatedFormat('j M h:i A') }}</td><td>{{ $c->active_bookings_count }}/{{ $c->capacity }}</td>
                <td><span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger'][$c->status] }}">{{ $c->status_label }}</span></td></tr>
            @empty
                <tr><td colspan="4"><div class="empty">لا توجد حصص جماعية</div></td></tr>
            @endforelse
            </tbody></table>
        </div>
        <div class="card mt-3"><div class="card-body-pad small text-muted">
            المستحق = {{ number_format($stats['class_earn']) }} (عن {{ $stats['classes_done'] }} حصة جماعية) + {{ number_format($stats['private_earn']) }} (عن {{ $stats['private_done'] }} حصة برايفت) = <b class="text-dark">{{ number_format($stats['total_earn']) }} {{ config('gym.currency') }}</b>
        </div></div>
    </div>
</div>
@endsection
