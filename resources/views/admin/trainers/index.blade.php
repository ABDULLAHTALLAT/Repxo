@extends('layouts.app')
@section('title', 'الكباتن')
@section('content')
<div class="page-head">
    <div><h1>الكباتن</h1><div class="sub">تقرير شهر {{ $month->translatedFormat('F Y') }}</div></div>
    <div class="d-flex gap-2">
        <form class="d-flex gap-2"><input type="month" name="month" value="{{ $month->format('Y-m') }}" class="form-control"><button class="btn btn-dark">عرض</button></form>
        <a href="{{ route('admin.trainers.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> كابتن</a>
    </div>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-4"><div class="card stat"><div class="ico"><i class="bi bi-activity"></i></div><div><div class="num">{{ $totals['sessions'] }}</div><div class="lbl">إجمالي الحصص المنفذة</div></div></div></div>
    <div class="col-md-4"><div class="card stat"><div class="ico steel"><i class="bi bi-person-video3"></i></div><div><div class="num">{{ $totals['private'] }}</div><div class="lbl">حصص برايفت</div></div></div></div>
    <div class="col-md-4"><div class="card stat"><div class="ico green"><i class="bi bi-wallet2"></i></div><div><div class="num">{{ number_format($totals['earn']) }}</div><div class="lbl">مستحقات الكباتن ({{ config('gym.currency') }})</div></div></div></div>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>الكابتن</th><th>حصص جماعية</th><th>حصص برايفت</th><th>مشتركين برايفت</th><th>إجمالي الحصص</th><th>المستحق</th><th></th></tr></thead><tbody>
    @forelse($trainers as $t)
        <tr>
            <td><div class="d-flex align-items-center gap-2"><span class="avatar ember">{{ mb_substr($t->name, 0, 1) }}</span><div><a href="{{ route('admin.trainers.show', ['trainer' => $t, 'month' => $month->format('Y-m')]) }}" class="fw-bold text-reset">{{ $t->name }}</a><div class="small text-muted">{{ $t->specialty ?: '—' }} @unless($t->active)<span class="badge-soft secondary">موقوف</span>@endunless</div></div></div></td>
            <td>{{ $t->stats['classes_done'] }} <span class="small text-muted">/ {{ $t->stats['classes_total'] }}</span></td>
            <td>{{ $t->stats['private_done'] }}</td>
            <td>{{ $t->stats['private_members'] }}</td>
            <td><span class="badge-soft ember">{{ $t->stats['total_sessions'] }}</span></td>
            <td class="fw-bold">{{ number_format($t->stats['total_earn']) }}</td>
            <td class="text-end"><a href="{{ route('admin.trainers.edit', $t) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a></td>
        </tr>
    @empty
        <tr><td colspan="7"><div class="empty"><i class="bi bi-person-badge"></i>أضف أول كابتن</div></td></tr>
    @endforelse
    </tbody></table></div></div>
@endsection
