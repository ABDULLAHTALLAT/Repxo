@extends('layouts.app')
@section('title', 'تفاصيل الاشتراك')
@section('content')
@php $s = $subscription; @endphp
<div class="page-head">
    <div><h1>اشتراك {{ $s->member->name }}</h1><div class="sub">{{ $s->plan->name }} <span class="badge-soft {{ $s->state_color }} ms-2">{{ $s->state_label }}</span></div></div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.subscriptions.create', ['member_id' => $s->member_id]) }}" class="btn btn-primary">تجديد</a>
        @if($s->status === 'active')
            <form method="POST" action="{{ route('admin.subscriptions.cancel', $s) }}" data-confirm="إلغاء الاشتراك؟">@csrf @method('PATCH')<button class="btn btn-outline-danger">إلغاء الاشتراك</button></form>
        @endif
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-5"><div class="card"><div class="card-head">التفاصيل</div><div class="card-body-pad"><dl class="kv">
        <dt>المشترك</dt><dd><a href="{{ route('admin.members.show', $s->member) }}">{{ $s->member->name }}</a></dd>
        <dt>الفترة</dt><dd>{{ $s->starts_at->format('Y/m/d') }} ← {{ $s->ends_at->format('Y/m/d') }}</dd>
        <dt>المتبقي من المدة</dt><dd>{{ $s->days_left >= 0 ? $s->days_left.' يوم' : 'منتهي' }}</dd>
        <dt>السعر</dt><dd>{{ number_format($s->price) }}</dd>
        <dt>الخصم</dt><dd>{{ number_format($s->discount) }}</dd>
        <dt>الصافي</dt><dd>{{ number_format($s->net) }}</dd>
        <dt>المدفوع</dt><dd class="text-success">{{ number_format($s->paid) }}</dd>
        <dt>المتبقي</dt><dd class="{{ $s->remaining > 0 ? 'text-danger' : '' }}">{{ number_format($s->remaining) }}</dd>
        <dt>ملاحظات</dt><dd>{{ $s->notes ?: '—' }}</dd>
    </dl></div></div></div>
    <div class="col-lg-7">
        <div class="card mb-3"><div class="card-head">الدفعات</div>
            <table class="table"><thead><tr><th>التاريخ</th><th>المبلغ</th><th>الطريقة</th><th>استلمها</th><th></th></tr></thead><tbody>
            @forelse($s->payments as $p)
                <tr><td>{{ $p->paid_at->format('Y/m/d h:i A') }}</td><td class="fw-bold">{{ number_format($p->amount) }}</td><td>{{ $p->method_label }}</td><td>{{ $p->receiver?->name ?? '—' }}</td>
                <td><form method="POST" action="{{ route('admin.payments.destroy', $p) }}" data-confirm="حذف الدفعة؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td></tr>
            @empty
                <tr><td colspan="5"><div class="empty">لا توجد دفعات</div></td></tr>
            @endforelse
            </tbody></table>
        </div>
        @if($s->remaining > 0)
        <div class="card"><div class="card-head">تسجيل دفعة جديدة</div><div class="card-body-pad">
            <form method="POST" action="{{ route('admin.payments.store') }}" class="row g-2">@csrf
                <input type="hidden" name="type" value="subscription"><input type="hidden" name="id" value="{{ $s->id }}">
                <div class="col-md-4"><input type="number" step="0.01" name="amount" value="{{ $s->remaining }}" class="form-control" required></div>
                <div class="col-md-4"><select name="method" class="form-select">@foreach(config('gym.payment_methods') as $k => $v)<option value="{{ $k }}">{{ $v }}</option>@endforeach</select></div>
                <div class="col-md-4"><button class="btn btn-primary w-100">تسجيل</button></div>
            </form>
        </div></div>
        @endif
    </div>
</div>
@endsection
