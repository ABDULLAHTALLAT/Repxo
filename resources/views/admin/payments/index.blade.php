@extends('layouts.app')
@section('title', 'المدفوعات')
@section('content')
<div class="page-head"><div><h1>المدفوعات</h1><div class="sub">إجمالي النتائج: <b class="text-success">{{ number_format($total) }} {{ config('gym.currency') }}</b></div></div></div>
<form class="filter-bar">
    <input type="date" name="from" value="{{ request('from') }}" class="form-control" title="من">
    <input type="date" name="to" value="{{ request('to') }}" class="form-control" title="إلى">
    <select name="method" class="form-select"><option value="">كل الطرق</option>@foreach(config('gym.payment_methods') as $k => $v)<option value="{{ $k }}" @selected(request('method') === $k)>{{ $v }}</option>@endforeach</select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>التاريخ</th><th>المشترك</th><th>البند</th><th>المبلغ</th><th>الطريقة</th><th>استلمها</th></tr></thead><tbody>
    @forelse($payments as $p)
        <tr><td>{{ $p->paid_at->format('Y/m/d h:i A') }}</td><td>{{ $p->member?->name ?? 'عميل خارجي' }}</td><td><span class="badge-soft ember">{{ $p->payable_label }}</span></td><td class="fw-bold">{{ number_format($p->amount) }}</td><td>{{ $p->method_label }}</td><td>{{ $p->receiver?->name ?? '—' }}</td></tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-cash-coin"></i>لا توجد مدفوعات</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $payments->links() }}</div>
@endsection
