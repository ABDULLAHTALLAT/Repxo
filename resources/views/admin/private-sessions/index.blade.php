@extends('layouts.app')
@section('title', 'الحصص الخاصة')
@section('content')
<div class="page-head"><div><h1>الحصص الخاصة (برايفت)</h1><div class="sub">{{ $sessions->total() }} حصة</div></div>
    <a href="{{ route('admin.private-sessions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> حجز حصة خاصة</a></div>
<form class="filter-bar">
    <input type="date" name="date" value="{{ request('date') }}" class="form-control">
    <select name="trainer_id" class="form-select"><option value="">كل الكباتن</option>@foreach($trainers as $t)<option value="{{ $t->id }}" @selected(request('trainer_id') == $t->id)>{{ $t->name }}</option>@endforeach</select>
    <select name="status" class="form-select"><option value="">كل الحالات</option>@foreach(config('gym.session_status') as $k => $v)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $v }}</option>@endforeach</select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>الموعد</th><th>المشترك</th><th>الكابتن</th><th>السعر</th><th>المدفوع</th><th>الحالة</th><th></th></tr></thead><tbody>
    @forelse($sessions as $s)
        @php $paid = $s->payments->sum('amount'); @endphp
        <tr>
            <td>{{ $s->starts_at->translatedFormat('D j M') }}<div class="small text-muted">{{ $s->starts_at->format('h:i A') }} · {{ $s->duration_minutes }} د</div></td>
            <td><a href="{{ route('admin.members.show', $s->member) }}" class="fw-bold text-reset">{{ $s->member->name }}</a></td>
            <td>{{ $s->trainer->name }}</td>
            <td>{{ number_format($s->price) }}</td>
            <td class="{{ $paid < $s->price ? 'text-danger' : 'text-success' }}">{{ number_format($paid) }}</td>
            <td><span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger','no_show'=>'warning'][$s->status] }}">{{ $s->status_label }}</span></td>
            <td class="text-end text-nowrap">
                @if($s->status === 'scheduled')
                    <form method="POST" action="{{ route('admin.private-sessions.status', $s) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="completed"><button class="btn btn-sm btn-outline-success" title="تمت"><i class="bi bi-check-lg"></i></button></form>
                    <form method="POST" action="{{ route('admin.private-sessions.status', $s) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="no_show"><button class="btn btn-sm btn-outline-warning" title="لم يحضر"><i class="bi bi-person-x"></i></button></form>
                    <form method="POST" action="{{ route('admin.private-sessions.status', $s) }}" class="d-inline">@csrf @method('PATCH')<input type="hidden" name="status" value="cancelled"><button class="btn btn-sm btn-outline-danger" title="إلغاء"><i class="bi bi-x-lg"></i></button></form>
                @endif
                <a href="{{ route('admin.private-sessions.edit', $s) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            </td>
        </tr>
    @empty
        <tr><td colspan="7"><div class="empty"><i class="bi bi-person-video3"></i>لا توجد حصص خاصة</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $sessions->links() }}</div>
@endsection
