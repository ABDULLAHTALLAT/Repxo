@extends('layouts.app')
@section('title', 'طلب #'.$order->id)
@section('content')
<div class="page-head"><div><h1>طلب رقم {{ $order->id }}</h1><div class="sub">{{ $order->created_at->translatedFormat('j F Y — h:i A') }} · {{ $order->member?->name ?? 'عميل خارجي' }}</div></div>
    <div class="d-flex gap-2 no-print"><button onclick="window.print()" class="btn btn-light"><i class="bi bi-printer"></i> طباعة</button>
    <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" data-confirm="حذف الطلب وإرجاع المخزون؟">@csrf @method('DELETE')<button class="btn btn-outline-danger">حذف</button></form></div></div>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><table class="table"><thead><tr><th>المنتج</th><th>السعر</th><th>الكمية</th><th>الإجمالي</th></tr></thead><tbody>
        @foreach($order->items as $i)<tr><td class="fw-bold">{{ $i->name }}</td><td>{{ number_format($i->price, 2) }}</td><td>{{ $i->quantity }}</td><td>{{ number_format($i->price * $i->quantity, 2) }}</td></tr>@endforeach
    </tbody></table></div></div>
    <div class="col-lg-4"><div class="card"><div class="card-body-pad"><dl class="kv">
        <dt>الإجمالي</dt><dd>{{ number_format($order->total, 2) }}</dd><dt>الخصم</dt><dd>{{ number_format($order->discount, 2) }}</dd>
        <dt>الصافي</dt><dd>{{ number_format($order->net, 2) }}</dd><dt>المدفوع</dt><dd class="text-success">{{ number_format($order->paid, 2) }}</dd>
        <dt>المتبقي</dt><dd class="{{ $order->remaining > 0 ? 'text-danger' : '' }}">{{ number_format($order->remaining, 2) }}</dd>
    </dl>
    @if($order->remaining > 0)
        <hr><form method="POST" action="{{ route('admin.payments.store') }}" class="row g-2 no-print">@csrf
            <input type="hidden" name="type" value="order"><input type="hidden" name="id" value="{{ $order->id }}">
            <div class="col-6"><input type="number" step="0.01" name="amount" value="{{ $order->remaining }}" class="form-control" required></div>
            <div class="col-6"><select name="method" class="form-select">@foreach(config('gym.payment_methods') as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
            <div class="col-12"><button class="btn btn-primary w-100">تسجيل دفعة</button></div>
        </form>
    @endif
    </div></div></div>
</div>
@endsection
