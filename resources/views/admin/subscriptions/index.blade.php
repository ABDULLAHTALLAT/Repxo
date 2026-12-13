@extends('layouts.app')
@section('title', 'الاشتراكات')
@section('content')
<div class="page-head"><div><h1>الاشتراكات</h1><div class="sub">{{ $subscriptions->total() }} اشتراك</div></div>
    <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> اشتراك جديد</a></div>
<form class="filter-bar">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="اسم أو هاتف المشترك">
    <select name="state" class="form-select">
        <option value="">كل الاشتراكات</option>
        @foreach(['active' => 'سارية', 'expiring' => 'تنتهي خلال 7 أيام', 'expired' => 'منتهية', 'cancelled' => 'ملغاة'] as $k => $v)
            <option value="{{ $k }}" @selected(request('state') === $k)>{{ $v }}</option>
        @endforeach
    </select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>المشترك</th><th>الباقة</th><th>الفترة</th><th>الصافي</th><th>المتبقي</th><th>الحالة</th></tr></thead>
    <tbody>
    @forelse($subscriptions as $s)
        <tr onclick="location='{{ route('admin.subscriptions.show', $s) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $s->member->name }}<div class="small text-muted fw-normal">{{ $s->member->phone }}</div></td>
            <td>{{ $s->plan->name }}</td>
            <td>{{ $s->starts_at->format('Y/m/d') }} ← {{ $s->ends_at->format('Y/m/d') }}</td>
            <td>{{ number_format($s->net) }}</td>
            <td class="{{ $s->remaining > 0 ? 'text-danger fw-bold' : 'text-success' }}">{{ $s->remaining > 0 ? number_format($s->remaining) : 'مسدد' }}</td>
            <td><span class="badge-soft {{ $s->state_color }}">{{ $s->state_label }}</span></td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-card-checklist"></i>لا توجد اشتراكات</div></td></tr>
    @endforelse
    </tbody>
</table></div></div>
<div class="mt-3">{{ $subscriptions->links() }}</div>
@endsection
