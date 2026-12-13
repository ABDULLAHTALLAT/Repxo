@extends('layouts.app')
@section('title', 'تحليل الجسم')
@section('content')
@php $statusLabel = ['weak' => ['أقل من المثالي — يحتاج تقوية', 'warning'], 'strong' => ['متطور', 'info'], 'ok' => ['مناسب', 'success'], 'high' => ['أعلى من المطلوب', 'danger']]; $groups = config('gym.muscle_groups'); @endphp
<div class="page-head">
    <div class="d-flex align-items-center gap-3"><span class="avatar lg">{{ mb_substr($a->member->name, 0, 1) }}</span>
        <div><h1>تحليل جسم {{ $a->member->name }}</h1><div class="sub">قياس {{ $a->measured_at->translatedFormat('j F Y') }} · {{ $a->height_cm + 0 }} سم · {{ $a->weight_kg + 0 }} كجم · هدفه: <b>{{ \App\Services\BodyAnalyzer::GOALS[$a->goal] }}</b></div></div></div>
    <div class="d-flex flex-wrap gap-2">
        <form method="POST" action="{{ route('admin.assessments.create-workout', $a) }}" data-confirm="سيتم إنشاء جدول تمرين جديد وإيقاف الجداول القديمة للمشترك. متابعة؟">@csrf<button class="btn btn-primary"><i class="bi bi-clipboard2-pulse"></i> إنشاء جدول تمرين</button></form>
        <form method="POST" action="{{ route('admin.assessments.create-diet', $a) }}" data-confirm="سيتم إنشاء برنامج تغذية جديد وإيقاف القديم. متابعة؟">@csrf<button class="btn btn-outline-primary"><i class="bi bi-egg-fried"></i> إنشاء برنامج تغذية</button></form>
        <a href="{{ route('admin.assessments.create', ['member_id' => $a->member_id]) }}" class="btn btn-light">قياس جديد</a>
        <a href="{{ route('admin.assessments.edit', $a) }}" class="btn btn-light"><i class="bi bi-pencil"></i></a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-5"><div class="card h-100"><div class="card-head">رسم الجسم من القياسات</div>
        <div class="card-body-pad text-center">{!! $avatar !!}
            <div class="small text-muted mt-2"><span class="badge-soft warning">برتقالي</span> ضعيف &nbsp; <span class="badge-soft danger">أحمر</span> أعلى من المطلوب &nbsp; <span class="badge-soft info">أزرق</span> متطور</div></div></div></div>
    <div class="col-lg-7">
        <div class="row g-3">
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico steel"><i class="bi bi-speedometer"></i></div><div><div class="num">{{ $an['bmi'] }}</div><div class="lbl">مؤشر الكتلة <span class="badge-soft {{ $an['bmi_cat'][1] }}">{{ $an['bmi_cat'][0] }}</span></div></div></div></div>
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico"><i class="bi bi-droplet-half"></i></div><div><div class="num">{{ $an['body_fat'] }}%</div><div class="lbl">الدهون <span class="badge-soft {{ $an['bf_cat'][1] }}">{{ $an['bf_cat'][0] }}</span></div></div></div></div>
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico green"><i class="bi bi-lightning-charge"></i></div><div><div class="num">{{ $an['lean_mass'] }}</div><div class="lbl">كتلة خالية من الدهون (كجم)</div></div></div></div>
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico ink"><i class="bi bi-fire"></i></div><div><div class="num">{{ number_format($an['bmr']) }}</div><div class="lbl">معدل الحرق الأساسي BMR</div></div></div></div>
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico"><i class="bi bi-activity"></i></div><div><div class="num">{{ number_format($an['tdee']) }}</div><div class="lbl">سعرات الحفاظ على الوزن</div></div></div></div>
            <div class="col-6 col-md-4"><div class="card stat"><div class="ico steel"><i class="bi bi-bullseye"></i></div><div><div class="num">{{ $an['ideal_weight'] }}</div><div class="lbl">الوزن المثالي (كجم)</div></div></div></div>
        </div>
        <div class="card mt-3"><div class="card-body-pad small">
            <div class="mb-1"><b>نوع الجسم:</b> {{ $an['type'] }}</div>
            <div class="mb-1"><b>الوزن الصحي لطوله:</b> من {{ $an['weight_range'][0] }} إلى {{ $an['weight_range'][1] }} كجم @if($an['weight_diff'] > 2) <span class="text-danger">(أعلى من المثالي بـ {{ $an['weight_diff'] }} كجم)</span>@elseif($an['weight_diff'] < -2)<span class="text-info">(أقل من المثالي بـ {{ abs($an['weight_diff']) }} كجم)</span>@endif</div>
            <div class="mb-1"><b>كتلة الدهون:</b> {{ $an['fat_mass'] }} كجم · <span class="text-muted">مصدر النسبة: {{ $an['bf_source'] }}</span></div>
            @if($an['whr'])<div class="mb-1"><b>نسبة الخصر للأرداف:</b> {{ $an['whr'] }} @if($an['whr'] > ($a->member->gender === 'female' ? 0.85 : 0.9))<span class="badge-soft danger">مرتفعة</span>@else<span class="badge-soft success">جيدة</span>@endif</div>@endif
            @if($an['whtr'])<div class="mb-1"><b>نسبة الخصر للطول:</b> {{ $an['whtr'] }} @if($an['whtr'] > 0.5)<span class="badge-soft warning">أعلى من 0.5</span>@else<span class="badge-soft success">جيدة</span>@endif</div>@endif
            @if($an['chest_waist'])<div><b>نسبة الصدر للخصر (شكل V):</b> {{ $an['chest_waist'] }} <span class="text-muted">(المثالي 1.35 فأكثر)</span></div>@endif
        </div></div>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-7"><div class="card h-100"><div class="card-head">مقارنة القياسات بالمثالي (لنفس الطول)</div>
        <table class="table"><thead><tr><th>الجزء</th><th>قياسه</th><th>المثالي</th><th>النسبة</th><th>التقييم</th></tr></thead><tbody>
        @forelse($an['parts'] as $p)
            <tr><td class="fw-bold">{{ $p['label'] }}</td><td>{{ $p['value'] }}</td><td>{{ $p['ideal'] }}</td>
                <td style="min-width:120px"><div class="progress" style="height:8px"><div class="progress-bar" style="width:{{ min(100, $p['pct']) }}%;background:var(--ember)"></div></div><small>{{ $p['pct'] }}%</small></td>
                <td><span class="badge-soft {{ $statusLabel[$p['status']][1] }}">{{ $statusLabel[$p['status']][0] }}</span></td></tr>
        @empty
            <tr><td colspan="5"><div class="empty">أضف محيطات الجسم لتظهر المقارنة</div></td></tr>
        @endforelse
        </tbody></table></div></div>
    <div class="col-lg-5"><div class="card h-100"><div class="card-head">الأهداف الغذائية اليومية</div><div class="card-body-pad">
        <div class="text-center mb-3"><div class="display-6 fw-bold">{{ number_format($an['goal_calories']) }}</div><div class="text-muted">سعر حراري / يوم</div></div>
        @php $tot = max(1, $an['protein'] * 4 + $an['carbs'] * 4 + $an['fat'] * 9); @endphp
        <div class="progress mb-2" style="height:14px"><div class="progress-bar bg-danger" style="width:{{ $an['protein'] * 4 / $tot * 100 }}%"></div><div class="progress-bar bg-warning" style="width:{{ $an['carbs'] * 4 / $tot * 100 }}%"></div><div class="progress-bar bg-info" style="width:{{ $an['fat'] * 9 / $tot * 100 }}%"></div></div>
        <div class="d-flex justify-content-between small"><span><span class="text-danger">●</span> بروتين {{ $an['protein'] }}ج</span><span><span class="text-warning">●</span> كارب {{ $an['carbs'] }}ج</span><span><span class="text-info">●</span> دهون {{ $an['fat'] }}ج</span></div>
        <hr><div class="small"><i class="bi bi-droplet text-info"></i> الماء: <b>{{ $an['water'] }} لتر</b> يوميًا</div>
        @if($a->nutritionist)<div class="small mt-1"><i class="bi bi-heart-pulse text-danger"></i> الأخصائي: <b>د. {{ $a->nutritionist->name }}</b></div>@endif
    </div></div></div>
</div>

<div class="card mb-3"><div class="card-head">التمارين المقترحة وطريقة التدريب — {{ $rec['split'] }}
    @if($an['priority'])<span class="small fw-normal">عضلات الأولوية: @foreach($an['priority'] as $g)<span class="badge-soft warning">{{ $groups[$g] ?? $g }}</span> @endforeach</span>@endif</div>
    <div class="card-body-pad">
        <div class="row g-2 mb-3 text-center">
            <div class="col-6 col-md-3"><div class="p-2 rounded-3" style="background:var(--ember-soft)"><div class="fw-bold fs-5">{{ $rec['scheme']['sets'] }}</div><div class="small text-muted">مجموعات</div></div></div>
            <div class="col-6 col-md-3"><div class="p-2 rounded-3" style="background:var(--ember-soft)"><div class="fw-bold fs-5">{{ $rec['scheme']['reps'] }}</div><div class="small text-muted">تكرار</div></div></div>
            <div class="col-6 col-md-3"><div class="p-2 rounded-3" style="background:var(--ember-soft)"><div class="fw-bold fs-5">{{ $rec['scheme']['rest'] }} ث</div><div class="small text-muted">راحة</div></div></div>
            <div class="col-6 col-md-3"><div class="p-2 rounded-3" style="background:var(--ember-soft)"><div class="fw-bold">{{ $rec['scheme']['tempo'] }}</div><div class="small text-muted">الإيقاع</div></div></div>
        </div>
        <div class="alert alert-info small">{{ $rec['scheme']['note'] }}</div>
        <div class="row g-3">
        @foreach($rec['days'] as $d)
            <div class="col-md-6 col-xl-4"><div class="border rounded-3 h-100">
                <div class="p-2 px-3 fw-bold" style="background:#f8fafb">{{ $d['title'] }} <span class="badge-soft ember">{{ $d['weekday_label'] }}</span></div>
                <ul class="list-group list-group-flush">
                @foreach($d['items'] as $it)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.exercises.show', $it['exercise']) }}" class="text-reset">{{ $it['exercise']->name }}@if($it['priority'])<i class="bi bi-star-fill text-warning ms-1" title="أولوية"></i>@endif</a>
                        <span class="small text-muted text-nowrap">{{ $it['sets'] }} × {{ $it['reps'] }}</span>
                    </li>
                @endforeach
                </ul></div></div>
        @endforeach
        </div>
        <h6 class="mt-4">نصائح للتنفيذ</h6>
        <ul class="mb-0">@foreach($rec['tips'] as $t)<li class="mb-1">{{ $t }}</li>@endforeach</ul>
    </div></div>

@if($history->count() > 1)
<div class="card"><div class="card-head">تطور القياسات</div><div class="card-body-pad"><canvas id="hist" height="90"></canvas></div></div>
@endif
<div class="small text-muted mt-3">* التحليل تقديري للإرشاد ولا يغني عن استشارة طبيب أو أخصائي تغذية.</div>
@endsection
@if($history->count() > 1)
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('hist'), { type: 'line', data: { labels: @json($history->map(fn ($h) => $h->measured_at->format('Y/m/d'))),
        datasets: [{ label: 'الوزن (كجم)', data: @json($history->pluck('weight_kg')->map(fn ($v) => (float) $v)), borderColor: '#7fa800', tension: .3 },
                   { label: 'الخصر (سم)', data: @json($history->pluck('waist')->map(fn ($v) => $v ? (float) $v : null)), borderColor: '#0D0F0D', tension: .3 }] }, options: { font: { family: 'Tajawal' } } });
</script>
@endpush
@endif
