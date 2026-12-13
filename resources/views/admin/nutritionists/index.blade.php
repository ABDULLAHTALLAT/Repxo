@extends('layouts.app')
@section('title', 'أخصائيو التغذية')
@section('content')
<div class="page-head"><div><h1>أخصائيو التغذية</h1><div class="sub">الدكاترة المسؤولون عن برامج التغذية</div></div>
    <a href="{{ route('admin.nutritionists.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> أخصائي جديد</a></div>
<div class="row g-3">
@forelse($nutritionists as $n)
    <div class="col-md-6 col-xl-4"><div class="card h-100"><div class="card-body-pad">
        <div class="d-flex align-items-center gap-3 mb-2"><span class="avatar lg ember"><i class="bi bi-heart-pulse"></i></span>
            <div><h5 class="mb-0">د. {{ $n->name }}</h5><div class="small text-muted">{{ $n->specialty ?: 'أخصائي تغذية' }}</div></div></div>
        <div class="small text-muted mb-2">{{ $n->phone ?: '—' }} @unless($n->active)<span class="badge-soft secondary ms-1">موقوف</span>@endunless</div>
        <p class="small">{{ \Illuminate\Support\Str::limit($n->bio, 110) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="small text-muted">{{ $n->members_count }} مشترك · {{ $n->diet_plans_count }} برنامج</span>
            <div class="d-flex gap-1"><a href="{{ route('admin.nutritionists.edit', $n) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
            <form method="POST" action="{{ route('admin.nutritionists.destroy', $n) }}" data-confirm="حذف الأخصائي؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></div>
        </div>
    </div></div></div>
@empty
    <div class="col-12"><div class="card"><div class="empty"><i class="bi bi-heart-pulse"></i>أضف أول أخصائي تغذية</div></div></div>
@endforelse
</div>
@endsection
