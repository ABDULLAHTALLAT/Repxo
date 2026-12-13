@extends('layouts.app')
@section('title', $member->name)
@section('content')
@php $current = $member->activeSubscriptions->sortByDesc('ends_at')->first(); @endphp
<div class="page-head">
    <div class="d-flex align-items-center gap-3">
        <span class="avatar lg">{{ mb_substr($member->name, 0, 1) }}</span>
        <div>
            <h1>{{ $member->name }}</h1>
            <div class="sub"><code>{{ $member->code }}</code> · {{ $member->phone }}
                @if($current)<span class="badge-soft success ms-2">اشتراك ساري حتى {{ $current->ends_at->format('Y/m/d') }}</span>@else<span class="badge-soft secondary ms-2">لا يوجد اشتراك ساري</span>@endif
            </div>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.subscriptions.create', ['member_id' => $member->id]) }}" class="btn btn-primary"><i class="bi bi-card-checklist"></i> اشتراك / تجديد</a>
        <a href="{{ route('admin.private-sessions.create', ['member_id' => $member->id]) }}" class="btn btn-outline-primary"><i class="bi bi-person-video3"></i> حصة خاصة</a>
        <a href="{{ route('admin.workout-plans.create', ['member_id' => $member->id]) }}" class="btn btn-outline-primary"><i class="bi bi-clipboard2-pulse"></i> جدول تمرين</a>
        <a href="{{ route('admin.assessments.create', ['member_id' => $member->id]) }}" class="btn btn-outline-primary"><i class="bi bi-person-bounding-box"></i> تقييم الجسم</a>
        <a href="{{ route('admin.orders.create', ['member_id' => $member->id]) }}" class="btn btn-outline-primary"><i class="bi bi-bag-plus"></i> بيع منتجات</a>
        <a href="{{ route('admin.members.card', $member) }}" class="btn btn-outline-primary"><i class="bi bi-qr-code"></i> بطاقة QR</a>
        <a href="{{ route('admin.members.edit', $member) }}" class="btn btn-light"><i class="bi bi-pencil"></i> تعديل</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-4">
        <div class="card mb-3"><div class="card-body-pad"><a href="{{ route('admin.members.card', $member) }}" class="d-block text-reset"><x-member-card :member="$member" /></a></div></div>
        <div class="card mb-3"><div class="card-head">البيانات</div><div class="card-body-pad">
            <dl class="kv">
                <dt>النوع</dt><dd>{{ $member->gender === 'male' ? 'ذكر' : 'أنثى' }}</dd>
                <dt>السن</dt><dd>{{ $member->age ? $member->age.' سنة' : '—' }}</dd>
                <dt>الطول / الوزن</dt><dd>{{ $member->height ?? '—' }} سم / {{ $member->weight ?? '—' }} كجم</dd>
                <dt>الهدف</dt><dd>{{ $member->goal ?? '—' }}</dd>
                <dt>البريد</dt><dd>{{ $member->email ?? '—' }}</dd>
                <dt>الطوارئ</dt><dd>{{ $member->emergency_phone ?? '—' }}</dd>
                <dt>الانضمام</dt><dd>{{ $member->joined_at->format('Y/m/d') }}</dd>
                <dt>الحضور هذا الشهر</dt><dd>{{ $attendanceCount }} يوم</dd>
                <dt>تمارين مكتملة</dt><dd>{{ $workoutsDone }} هذا الشهر</dd>
            </dl>
            @if($member->notes)<hr><div class="small text-muted">{{ $member->notes }}</div>@endif
        </div></div>

        <div class="card mb-3"><div class="card-head">الجسم والتغذية <a href="{{ route('admin.assessments.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-light"><i class="bi bi-plus"></i></a></div><div class="card-body-pad small">
            <div class="mb-2"><span class="text-muted">أخصائي التغذية:</span> <b>{{ $member->nutritionist?->name ?? '—' }}</b></div>
            @if($lastAssessment)
                <div class="mb-1"><span class="text-muted">آخر قياس:</span> {{ $lastAssessment->measured_at->format('Y/m/d') }} — {{ $lastAssessment->weight_kg + 0 }} كجم / {{ $lastAssessment->height_cm + 0 }} سم</div>
                <a href="{{ route('admin.assessments.show', $lastAssessment) }}" class="btn btn-sm btn-primary">عرض تحليل الجسم</a>
            @else<div class="text-muted">لا يوجد تقييم بعد.</div>@endif
            <div class="mt-2"><span class="text-muted">برنامج التغذية:</span>
                @if($dietPlan)<a href="{{ route('admin.diet-plans.show', $dietPlan) }}" class="fw-bold">{{ $dietPlan->title }}</a> ({{ $dietPlan->calories }} سعر)@else —@endif</div>
        </div></div>

        <div class="card"><div class="card-head">جداول التمرين <a href="{{ route('admin.workout-plans.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-light"><i class="bi bi-plus"></i></a></div>
            @forelse($member->workoutPlans as $p)
                <a href="{{ route('admin.workout-plans.show', $p) }}" class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom text-reset">
                    <div><div class="fw-bold">{{ $p->title }}</div><div class="small text-muted">{{ $p->days->count() }} أيام @if($p->trainer) · {{ $p->trainer->name }}@endif</div></div>
                    <span class="badge-soft {{ $p->active ? 'success' : 'secondary' }}">{{ $p->active ? 'فعّال' : 'متوقف' }}</span>
                </a>
            @empty
                <div class="empty">لا يوجد جدول تمرين</div>
            @endforelse
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-3"><div class="card-head">الاشتراكات</div>
            <div class="table-responsive"><table class="table">
                <thead><tr><th>الباقة</th><th>الفترة</th><th>الصافي</th><th>المدفوع</th><th>المتبقي</th><th>الحالة</th></tr></thead>
                <tbody>
                @forelse($member->subscriptions as $s)
                    <tr onclick="location='{{ route('admin.subscriptions.show', $s) }}'" style="cursor:pointer">
                        <td class="fw-bold">{{ $s->plan->name }}</td>
                        <td>{{ $s->starts_at->format('Y/m/d') }} ← {{ $s->ends_at->format('Y/m/d') }}</td>
                        <td>{{ number_format($s->net) }}</td><td>{{ number_format($s->paid) }}</td>
                        <td class="{{ $s->remaining > 0 ? 'text-danger fw-bold' : '' }}">{{ number_format($s->remaining) }}</td>
                        <td><span class="badge-soft {{ $s->state_color }}">{{ $s->state_label }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6"><div class="empty">لا توجد اشتراكات</div></td></tr>
                @endforelse
                </tbody>
            </table></div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6"><div class="card h-100"><div class="card-head">الحضور والانصراف</div>
                @forelse($attendances as $a)
                    <div class="d-flex justify-content-between px-3 py-2 border-bottom">
                        <div><div class="fw-bold">{{ $a->checked_in_at->translatedFormat('D j M') }}</div><div class="small text-muted">{{ $a->checked_in_at->format('h:i A') }} ← {{ $a->checked_out_at ? $a->checked_out_at->format('h:i A') : '—' }}</div></div>
                        @if($a->minutes !== null)<span class="badge-soft info">{{ intdiv($a->minutes, 60) }}:{{ str_pad($a->minutes % 60, 2, '0', STR_PAD_LEFT) }}</span>@else<span class="badge-soft success">داخل الصالة</span>@endif
                    </div>
                @empty
                    <div class="empty">لا يوجد حضور</div>
                @endforelse
            </div></div>
            <div class="col-md-6"><div class="card h-100"><div class="card-head">المنتجات التي اشتراها <a href="{{ route('admin.orders.create', ['member_id' => $member->id]) }}" class="btn btn-sm btn-light"><i class="bi bi-plus"></i></a></div>
                @forelse($purchases as $o)
                    <a href="{{ route('admin.orders.show', $o) }}" class="d-block px-3 py-2 border-bottom text-reset">
                        <div class="d-flex justify-content-between"><div class="small text-muted">{{ $o->created_at->translatedFormat('j M Y — h:i A') }}</div><b>{{ number_format($o->net, 2) }}</b></div>
                        @foreach($o->items as $it)<span class="badge-soft ember mb-1">{{ $it->name }} × {{ $it->quantity }}</span> @endforeach
                    </a>
                @empty
                    <div class="empty">لا توجد مشتريات</div>
                @endforelse
            </div></div>
        </div>

        <div class="row g-3">
            <div class="col-md-6"><div class="card h-100"><div class="card-head">آخر الحجوزات</div>
                @forelse($bookings as $b)
                    <div class="d-flex justify-content-between px-3 py-2 border-bottom">
                        <div><div class="fw-bold">{{ $b->classSession->title }}</div><div class="small text-muted">{{ $b->classSession->starts_at->translatedFormat('D j M — h:i A') }}</div></div>
                        <span class="badge-soft {{ ['booked'=>'info','attended'=>'success','no_show'=>'warning'][$b->status] }}">{{ $b->status_label }}</span>
                    </div>
                @empty
                    <div class="empty">لا توجد حجوزات</div>
                @endforelse
            </div></div>
            <div class="col-md-6"><div class="card h-100"><div class="card-head">الحصص الخاصة</div>
                @forelse($privateSessions as $p)
                    <div class="d-flex justify-content-between px-3 py-2 border-bottom">
                        <div><div class="fw-bold">{{ $p->trainer->name }}</div><div class="small text-muted">{{ $p->starts_at->translatedFormat('D j M — h:i A') }}</div></div>
                        <span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger','no_show'=>'warning'][$p->status] }}">{{ $p->status_label }}</span>
                    </div>
                @empty
                    <div class="empty">لا توجد حصص خاصة</div>
                @endforelse
            </div></div>
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.members.destroy', $member) }}" class="mt-4" data-confirm="حذف المشترك سيحذف كل اشتراكاته وحجوزاته. متأكد؟">
    @csrf @method('DELETE')
    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف المشترك</button>
</form>
@endsection
