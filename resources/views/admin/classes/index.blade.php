@extends('layouts.app')
@section('title', 'الحصص والحجوزات')
@section('content')
<div class="page-head"><div><h1>الحصص الجماعية</h1><div class="sub">جدول الحصص والحجوزات</div></div>
    <a href="{{ route('admin.class-sessions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> حصة جديدة</a></div>
<form class="filter-bar">
    <select name="when" class="form-select"><option value="">القادمة</option><option value="past" @selected(request('when') === 'past')>السابقة</option></select>
    <select name="trainer_id" class="form-select"><option value="">كل الكباتن</option>@foreach($trainers as $t)<option value="{{ $t->id }}" @selected(request('trainer_id') == $t->id)>{{ $t->name }}</option>@endforeach</select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>الحصة</th><th>الموعد</th><th>الكابتن</th><th>الحجوزات</th><th>المكان</th><th>الحالة</th></tr></thead><tbody>
    @forelse($sessions as $c)
        <tr onclick="location='{{ route('admin.class-sessions.show', $c) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $c->title }}</td>
            <td>{{ $c->starts_at->translatedFormat('l j M') }}<div class="small text-muted">{{ $c->starts_at->format('h:i A') }} — {{ $c->ends_at->format('h:i A') }}</div></td>
            <td>{{ $c->trainer->name }}</td>
            <td><div class="progress" style="height:8px;width:110px"><div class="progress-bar" style="width:{{ min(100, $c->active_bookings_count / max(1, $c->capacity) * 100) }}%;background:var(--ember)"></div></div><small>{{ $c->active_bookings_count }} / {{ $c->capacity }}</small></td>
            <td>{{ $c->room ?: '—' }}</td>
            <td><span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger'][$c->status] }}">{{ $c->status_label }}</span></td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-calendar-x"></i>لا توجد حصص</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $sessions->links() }}</div>
@endsection
