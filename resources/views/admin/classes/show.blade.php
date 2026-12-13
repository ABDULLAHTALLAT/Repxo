@extends('layouts.app')
@section('title', $session->title)
@section('content')
<div class="page-head">
    <div><h1>{{ $session->title }}</h1>
        <div class="sub">{{ $session->starts_at->translatedFormat('l j F — h:i A') }} · {{ $session->duration }} دقيقة · الكابتن <a href="{{ route('admin.trainers.show', $session->trainer) }}">{{ $session->trainer->name }}</a>
        <span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger'][$session->status] }} ms-2">{{ $session->status_label }}</span></div></div>
    <div class="d-flex flex-wrap gap-2">
        @if($session->status === 'scheduled')
            <form method="POST" action="{{ route('admin.class-sessions.status', $session) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn-success"><i class="bi bi-check2-circle"></i> تمت الحصة</button></form>
            <form method="POST" action="{{ route('admin.class-sessions.status', $session) }}" data-confirm="إلغاء الحصة؟">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button class="btn btn-outline-danger">إلغاء الحصة</button></form>
        @else
            <form method="POST" action="{{ route('admin.class-sessions.status', $session) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="scheduled"><button class="btn btn-light">إعادة جدولة</button></form>
        @endif
        <a href="{{ route('admin.class-sessions.edit', $session) }}" class="btn btn-light"><i class="bi bi-pencil"></i></a>
        <form method="POST" action="{{ route('admin.class-sessions.destroy', $session) }}" data-confirm="حذف الحصة وكل حجوزاتها؟">@csrf @method('DELETE')<button class="btn btn-light text-danger"><i class="bi bi-trash"></i></button></form>
    </div>
</div>
@php $count = $session->bookings->whereIn('status', ['booked','attended'])->count(); @endphp
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><div class="card-head">الحجوزات <span class="badge-soft ember">{{ $count }} / {{ $session->capacity }}</span></div>
        <table class="table"><thead><tr><th>المشترك</th><th>الحالة</th><th class="text-end">تغيير</th></tr></thead><tbody>
        @forelse($session->bookings as $b)
            <tr>
                <td><a href="{{ route('admin.members.show', $b->member) }}" class="fw-bold text-reset">{{ $b->member->name }}</a><div class="small text-muted">{{ $b->member->phone }}</div></td>
                <td><span class="badge-soft {{ ['booked'=>'info','attended'=>'success','no_show'=>'warning'][$b->status] }}">{{ $b->status_label }}</span></td>
                <td class="text-end text-nowrap">
                    <form method="POST" action="{{ route('admin.bookings.update', $b) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="attended"><button class="btn btn-sm btn-outline-success" title="حضر"><i class="bi bi-check-lg"></i></button></form>
                    <form method="POST" action="{{ route('admin.bookings.update', $b) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="no_show"><button class="btn btn-sm btn-outline-warning" title="لم يحضر"><i class="bi bi-person-x"></i></button></form>
                    <form method="POST" action="{{ route('admin.bookings.destroy', $b) }}" class="d-inline" data-confirm="إلغاء الحجز؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-x-lg"></i></button></form>
                </td>
            </tr>
        @empty
            <tr><td colspan="3"><div class="empty"><i class="bi bi-person-plus"></i>لا توجد حجوزات بعد</div></td></tr>
        @endforelse
        </tbody></table>
    </div></div>
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-head">حجز مشترك</div><div class="card-body-pad">
            @if($session->status === 'scheduled')
            <form method="POST" action="{{ route('admin.bookings.store', $session) }}">@csrf
                <select name="member_id" class="form-select mb-2" required><option value="">اختر مشترك (اشتراكه ساري)</option>@foreach($members as $m)<option value="{{ $m->id }}">{{ $m->name }} — {{ $m->code }}</option>@endforeach</select>
                <button class="btn btn-primary w-100">حجز</button>
            </form>
            @else<div class="text-muted small">الحجز متاح فقط للحصص المجدولة.</div>@endif
        </div></div>
        <div class="card"><div class="card-body-pad small">
            <div><b>المكان:</b> {{ $session->room ?: '—' }}</div>
            <div class="mt-1 text-muted">{{ $session->description ?: 'بدون وصف' }}</div>
        </div></div>
    </div>
</div>
@endsection
