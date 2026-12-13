@extends('layouts.app')
@section('title', 'المبيعات')
@section('content')
<div class="page-head"><div><h1>المبيعات</h1><div class="sub">طلبات بيع المنتجات</div></div><div class="d-flex gap-2"><a href="{{ route('admin.orders.report') }}" class="btn btn-outline-primary"><i class="bi bi-bar-chart"></i> تقرير المنتجات</a><a href="{{ route('admin.orders.create') }}" class="btn btn-primary"><i class="bi bi-bag-plus"></i> بيع جديد</a></div></div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>#</th><th>التاريخ</th><th>العميل</th><th>أخذ</th><th>الصافي</th><th>المتبقي</th></tr></thead><tbody>
    @forelse($orders as $o)
        <tr onclick="location='{{ route('admin.orders.show', $o) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $o->id }}</td><td>{{ $o->created_at->format('Y/m/d h:i A') }}</td><td>{{ $o->member?->name ?? 'عميل خارجي' }}</td>
            <td class="small">@foreach($o->items as $it)<span class="badge-soft secondary mb-1">{{ $it->name }} × {{ $it->quantity }}</span> @endforeach</td><td class="fw-bold">{{ number_format($o->net, 2) }}</td>
            <td class="{{ $o->remaining > 0 ? 'text-danger fw-bold' : 'text-success' }}">{{ $o->remaining > 0 ? number_format($o->remaining, 2) : 'مسدد' }}</td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-bag"></i>لا توجد مبيعات</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
