@extends('layouts.app')
@section('title', 'الباقات')
@section('content')
<div class="page-head"><div><h1>الباقات</h1><div class="sub">أنواع الاشتراكات المتاحة</div></div>
    <a href="{{ route('admin.plans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> باقة جديدة</a></div>
<div class="row g-3">
@forelse($plans as $p)
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body-pad">
        <div class="d-flex justify-content-between"><h4 class="mb-0">{{ $p->name }}</h4><span class="badge-soft {{ $p->active ? 'success' : 'secondary' }}">{{ $p->active ? 'متاحة' : 'موقوفة' }}</span></div>
        <div class="my-3"><span class="fs-2 fw-bold">{{ number_format($p->price) }}</span> <span class="text-muted">{{ config('gym.currency') }} / {{ $p->duration_days }} يوم</span></div>
        <p class="text-muted small">{{ $p->description ?: '—' }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="small text-muted">{{ $p->subscriptions_count }} اشتراك</span>
            <div class="d-flex gap-1">
                <a href="{{ route('admin.plans.edit', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.plans.destroy', $p) }}" data-confirm="حذف الباقة؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
            </div>
        </div>
    </div></div></div>
@empty
    <div class="col-12"><div class="card"><div class="empty"><i class="bi bi-tags"></i>أضف أول باقة اشتراك</div></div></div>
@endforelse
</div>
@endsection
