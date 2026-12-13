@extends('layouts.app')
@section('title', $plan->title)
@section('content')
<div class="page-head">
    <div><h1>{{ $plan->title }}</h1>
        <div class="sub">للمشترك <a href="{{ route('admin.members.show', $plan->member) }}">{{ $plan->member->name }}</a>@if($plan->trainer) · الكابتن {{ $plan->trainer->name }}@endif
        <span class="badge-soft {{ $plan->active ? 'success' : 'secondary' }} ms-2">{{ $plan->active ? 'فعّال' : 'متوقف' }}</span></div></div>
    <div class="d-flex gap-2"><a href="{{ route('admin.workout-plans.edit', $plan) }}" class="btn btn-light"><i class="bi bi-pencil"></i> تعديل</a>
        <form method="POST" action="{{ route('admin.workout-plans.destroy', $plan) }}" data-confirm="حذف الجدول بالكامل؟">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        @forelse($plan->days as $day)
        <div class="card mb-3">
            <div class="card-head">
                <div><i class="bi bi-calendar-day text-muted"></i> {{ $day->title }}
                    @if($day->weekday_label)<span class="badge-soft ember ms-1">{{ $day->weekday_label }}</span>@endif
                    @if($day->muscle_group)<span class="badge-soft secondary">{{ config('gym.muscle_groups')[$day->muscle_group] }}</span>@endif</div>
                <form method="POST" action="{{ route('admin.workout-days.destroy', $day) }}" data-confirm="حذف هذا اليوم؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
            </div>
            <table class="table">
                <thead><tr><th>#</th><th>التمرين</th><th>المجموعات</th><th>التكرار</th><th>الراحة</th><th></th></tr></thead><tbody>
                @forelse($day->items as $i => $it)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><a href="{{ route('admin.exercises.show', $it->exercise) }}" class="fw-bold text-reset">{{ $it->exercise->name }}</a>@if($it->exercise->video_url)<i class="bi bi-play-circle-fill text-success ms-1" title="فيديو"></i>@endif
                            @if($it->notes)<div class="small text-muted">{{ $it->notes }}</div>@endif</td>
                        <td>{{ $it->sets }}</td><td>{{ $it->reps }}</td><td>{{ $it->rest_seconds }} ث</td>
                        <td class="text-end"><form method="POST" action="{{ route('admin.workout-items.destroy', $it) }}">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-x-lg"></i></button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty py-3">لا توجد تمارين في هذا اليوم</div></td></tr>
                @endforelse
                </tbody>
            </table>
            <form method="POST" action="{{ route('admin.workout-days.items.store', $day) }}" class="p-3 border-top row g-2" style="background:#fafbfc">@csrf
                <div class="col-md-4"><select name="exercise_id" class="form-select form-select-sm" required>
                    <option value="">+ أضف تمرين…</option>
                    @foreach($exercises->groupBy('muscle_group') as $g => $list)
                        <optgroup label="{{ config('gym.muscle_groups')[$g] ?? $g }}">@foreach($list as $e)<option value="{{ $e->id }}">{{ $e->name }}</option>@endforeach</optgroup>
                    @endforeach</select></div>
                <div class="col-3 col-md-2"><input type="number" name="sets" value="3" min="1" class="form-control form-control-sm" title="مجموعات"></div>
                <div class="col-3 col-md-2"><input name="reps" value="12" class="form-control form-control-sm" title="تكرار"></div>
                <div class="col-3 col-md-2"><input type="number" name="rest_seconds" value="60" min="0" class="form-control form-control-sm" title="راحة بالثواني"></div>
                <div class="col-3 col-md-2"><button class="btn btn-sm btn-primary w-100">إضافة</button></div>
                <div class="col-12"><input name="notes" class="form-control form-control-sm" placeholder="ملاحظة للمشترك (اختياري)"></div>
            </form>
        </div>
        @empty
            <div class="card"><div class="empty"><i class="bi bi-calendar-plus"></i>ابدأ بإضافة يوم تمرين من النموذج الجانبي (مثال: يوم الكتف)</div></div>
        @endforelse
    </div>

    <div class="col-lg-4">
        <div class="card"><div class="card-head">إضافة يوم تمرين</div><div class="card-body-pad">
            <form method="POST" action="{{ route('admin.workout-plans.days.store', $plan) }}" class="row g-3">@csrf
                <x-field name="title" label="اسم اليوم" col="col-12" required placeholder="يوم الكتف" />
                <x-field name="muscle_group" label="العضلة" type="select" :options="config('gym.muscle_groups')" col="col-12" />
                <x-field name="weekday" label="يوم الأسبوع (يظهر للمشترك تلقائيًا)" type="select" :options="config('gym.weekdays')" col="col-12" />
                <div class="col-12"><button class="btn btn-primary w-100">إضافة اليوم</button></div>
            </form>
        </div></div>
        @if($plan->notes)<div class="card mt-3"><div class="card-body-pad small">{{ $plan->notes }}</div></div>@endif
    </div>
</div>
@endsection
