@extends('layouts.portal')
@section('title', 'جسمي')
@section('content')
@if(! $a)
    <div class="day-card text-center text-muted">لم يتم أخذ قياسات جسمك بعد — اطلبها من الاستقبال أو أخصائي التغذية.</div>
@else
    <div class="text-center mb-3">{!! $avatar !!}</div>
    <div class="row g-2 mb-3 text-center">
        <div class="col-4"><div class="day-card"><div class="fs-4 fw-bold">{{ $an['bmi'] }}</div><div class="small text-muted">BMI</div><span class="badge-soft {{ $an['bmi_cat'][1] }}">{{ $an['bmi_cat'][0] }}</span></div></div>
        <div class="col-4"><div class="day-card"><div class="fs-4 fw-bold">{{ $an['body_fat'] }}%</div><div class="small text-muted">الدهون</div><span class="badge-soft {{ $an['bf_cat'][1] }}">{{ $an['bf_cat'][0] }}</span></div></div>
        <div class="col-4"><div class="day-card"><div class="fs-4 fw-bold">{{ $an['lean_mass'] }}</div><div class="small text-muted">عضلات وعظام (كجم)</div></div></div>
    </div>
    <div class="day-card mb-3 small"><div><b>نوع الجسم:</b> {{ $an['type'] }}</div><div class="mt-1"><b>الوزن المثالي:</b> {{ $an['ideal_weight'] }} كجم · <b>سعراتك اليومية لهدفك:</b> {{ number_format($an['goal_calories']) }}</div></div>
    @if($an['parts'])
    <div class="day-card mb-3"><div class="fw-bold mb-2">قياساتك مقارنة بالمثالي</div>
        @foreach($an['parts'] as $p)
            <div class="d-flex justify-content-between small mb-1"><span>{{ $p['label'] }}</span><span>{{ $p['value'] }} / {{ $p['ideal'] }} سم</span></div>
            <div class="progress mb-2" style="height:6px"><div class="progress-bar {{ $p['status'] === 'ok' ? 'bg-success' : ($p['status'] === 'weak' ? 'bg-warning' : ($p['status'] === 'high' ? 'bg-danger' : 'bg-info')) }}" style="width:{{ min(100, $p['pct']) }}%"></div></div>
        @endforeach
    </div>
    @endif
    <div class="small text-muted text-center">آخر قياس: {{ $a->measured_at->format('Y/m/d') }}</div>
@endif
@endsection
