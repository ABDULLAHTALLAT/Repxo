@extends('layouts.app')
@section('title', $plan->title)
@section('content')
@php $sum = ['c' => $plan->meals->sum('calories'), 'p' => $plan->meals->sum('protein_g'), 'k' => $plan->meals->sum('carbs_g'), 'f' => $plan->meals->sum('fat_g')]; @endphp
<div class="page-head">
    <div><h1>{{ $plan->title }}</h1><div class="sub">للمشترك <a href="{{ route('admin.members.show', $plan->member) }}">{{ $plan->member->name }}</a>@if($plan->nutritionist) · د. {{ $plan->nutritionist->name }}@endif
        <span class="badge-soft {{ $plan->active ? 'success' : 'secondary' }} ms-2">{{ $plan->active ? 'فعّال' : 'متوقف' }}</span></div></div>
    <div class="d-flex gap-2"><button onclick="window.print()" class="btn btn-light no-print"><i class="bi bi-printer"></i> طباعة</button>
        <a href="{{ route('admin.diet-plans.edit', $plan) }}" class="btn btn-light no-print"><i class="bi bi-pencil"></i></a>
        <form method="POST" action="{{ route('admin.diet-plans.destroy', $plan) }}" data-confirm="حذف البرنامج؟" class="no-print">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i></button></form></div>
</div>
<div class="row g-3 mb-3">
    <div class="col-6 col-md-3"><div class="card stat"><div class="ico"><i class="bi bi-fire"></i></div><div><div class="num">{{ number_format($plan->calories) }}</div><div class="lbl">سعر / يوم</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat"><div class="ico" style="background:#fde8e8;color:#b42318"><i class="bi bi-egg"></i></div><div><div class="num">{{ $plan->protein_g }}</div><div class="lbl">بروتين (جم)</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat"><div class="ico" style="background:#fff4d6;color:#8a5a00"><i class="bi bi-basket"></i></div><div><div class="num">{{ $plan->carbs_g }}</div><div class="lbl">كربوهيدرات (جم)</div></div></div></div>
    <div class="col-6 col-md-3"><div class="card stat"><div class="ico steel"><i class="bi bi-droplet"></i></div><div><div class="num">{{ $plan->fat_g }}</div><div class="lbl">دهون (جم) · ماء {{ $plan->water_l }} لتر</div></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card"><div class="card-head">الوجبات <span class="small fw-normal text-muted">مجموع الوجبات: {{ $sum['c'] }} سعر · ب {{ $sum['p'] }} · ك {{ $sum['k'] }} · د {{ $sum['f'] }}</span></div>
            @forelse($plan->meals as $m)
                <div class="d-flex gap-3 p-3 border-bottom">
                    <div class="text-center" style="min-width:64px"><div class="fw-bold">{{ $m->meal_time ?: '—' }}</div><i class="bi bi-clock text-muted"></i></div>
                    <div class="flex-grow-1"><div class="fw-bold">{{ $m->name }}</div><div class="text-muted small" style="white-space:pre-line">{{ $m->foods }}</div>
                        <div class="mt-1"><span class="badge-soft ember">{{ $m->calories }} سعر</span> <span class="badge-soft secondary">ب {{ $m->protein_g }}</span> <span class="badge-soft secondary">ك {{ $m->carbs_g }}</span> <span class="badge-soft secondary">د {{ $m->fat_g }}</span></div></div>
                    <form method="POST" action="{{ route('admin.diet-meals.destroy', $m) }}" class="no-print">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form>
                </div>
            @empty<div class="empty"><i class="bi bi-egg-fried"></i>أضف الوجبات من النموذج</div>@endforelse
        </div>
        @if($plan->notes)<div class="alert alert-info mt-3">{{ $plan->notes }}</div>@endif
    </div>
    <div class="col-lg-4 no-print"><div class="card"><div class="card-head">إضافة وجبة</div><div class="card-body-pad">
        <form method="POST" action="{{ route('admin.diet-plans.meals.store', $plan) }}" class="row g-2">@csrf
            <x-field name="name" label="اسم الوجبة" col="col-8" required placeholder="الغداء" /><x-field name="meal_time" label="الوقت" type="time" col="col-4" />
            <x-field name="foods" label="الأطعمة والكميات" type="textarea" rows="3" col="col-12" placeholder="150 جم دجاج مشوي + 1 كوب أرز…" />
            <x-field name="calories" label="سعر" type="number" col="col-6" /><x-field name="protein_g" label="بروتين" type="number" col="col-6" />
            <x-field name="carbs_g" label="كارب" type="number" col="col-6" /><x-field name="fat_g" label="دهون" type="number" col="col-6" />
            <div class="col-12"><button class="btn btn-primary w-100">إضافة</button></div>
        </form></div></div></div>
</div>
@endsection
