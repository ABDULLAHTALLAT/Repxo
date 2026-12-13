@extends('layouts.app')
@section('title', 'تقرير المبيعات')
@section('content')
<div class="page-head"><div><h1>تقرير المنتجات المباعة</h1><div class="sub">ماذا اشترى كل مشترك — وكل منتج اشتراه مين</div></div>
    <form class="d-flex gap-2 flex-wrap"><input type="date" name="from" value="{{ $from->format('Y-m-d') }}" class="form-control" style="width:auto"><input type="date" name="to" value="{{ $to->format('Y-m-d') }}" class="form-control" style="width:auto"><button class="btn btn-dark">عرض</button></form>
</div>
<div class="row g-3 mb-3">
    <div class="col-6 col-lg-3"><div class="card stat"><div><div class="text-muted small">إجمالي المبيعات</div><div class="fs-4 fw-bold">{{ number_format($totalRevenue, 2) }} {{ config('gym.currency') }}</div></div></div></div>
    <div class="col-6 col-lg-3"><div class="card stat"><div><div class="text-muted small">القطع المباعة</div><div class="fs-4 fw-bold">{{ $totalQty }}</div></div></div></div>
</div>
<div class="row g-3">
    <div class="col-xl-6"><div class="card"><div class="card-head">حسب المنتج</div><div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>المنتج</th><th>الكمية</th><th>الإجمالي</th><th>اشتراه</th></tr></thead><tbody>
        @forelse($byProduct as $r)
            <tr><td class="fw-bold">{{ $r['name'] }}</td><td>{{ $r['qty'] }}</td><td>{{ number_format($r['revenue'], 2) }}</td>
                <td class="small">@foreach($r['buyers'] as $b => $q)<span class="badge-soft secondary mb-1">{{ $b }} × {{ $q }}</span> @endforeach</td></tr>
        @empty<tr><td colspan="4"><div class="empty"><i class="bi bi-bag"></i>لا توجد مبيعات</div></td></tr>@endforelse
        </tbody></table></div></div></div>
    <div class="col-xl-6"><div class="card"><div class="card-head">حسب المشترك</div><div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>المشترك</th><th>أخذ</th><th>الإجمالي</th></tr></thead><tbody>
        @forelse($byMember as $r)
            <tr><td class="fw-bold">@if($r['member'])<a class="text-reset" href="{{ route('admin.members.show', $r['member']) }}">{{ $r['name'] }}</a>@else{{ $r['name'] }}@endif</td>
                <td class="small">@foreach($r['items'] as $p => $q)<span class="badge-soft ember mb-1">{{ $p }} × {{ $q }}</span> @endforeach</td><td>{{ number_format($r['total'], 2) }}</td></tr>
        @empty<tr><td colspan="3"><div class="empty"><i class="bi bi-people"></i>لا توجد مبيعات</div></td></tr>@endforelse
        </tbody></table></div></div></div>
</div>
@endsection
