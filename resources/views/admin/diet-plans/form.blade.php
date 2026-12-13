@extends('layouts.app')
@section('title', 'برنامج تغذية')
@section('content')
<div class="page-head"><h1>{{ $plan->exists ? 'تعديل البرنامج' : 'برنامج تغذية جديد' }}</h1></div>
<form method="POST" action="{{ $plan->exists ? route('admin.diet-plans.update', $plan) : route('admin.diet-plans.store') }}">
    @csrf @if($plan->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="member_id" label="المشترك" type="select" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->code])->all()" :value="$plan->member_id" required />
        <x-field name="nutritionist_id" label="أخصائي التغذية" type="select" :options="$nutritionists->pluck('name', 'id')->all()" :value="$plan->nutritionist_id" />
        <x-field name="title" label="اسم البرنامج" :value="$plan->title" required />
        <x-field name="goal" label="الهدف" :value="$plan->goal" />
        <x-field name="calories" label="السعرات اليومية" type="number" :value="$plan->calories" required col="col-6 col-md-3" />
        <x-field name="protein_g" label="بروتين (جم)" type="number" :value="$plan->protein_g" required col="col-6 col-md-3" />
        <x-field name="carbs_g" label="كربوهيدرات (جم)" type="number" :value="$plan->carbs_g" required col="col-6 col-md-3" />
        <x-field name="fat_g" label="دهون (جم)" type="number" :value="$plan->fat_g" required col="col-6 col-md-3" />
        <x-field name="water_l" label="الماء (لتر)" type="number" step="0.1" :value="$plan->water_l" required col="col-md-4" />
        <x-field name="starts_at" label="يبدأ في" type="date" :value="$plan->starts_at?->format('Y-m-d')" col="col-md-4" />
        <x-field name="ends_at" label="ينتهي في" type="date" :value="$plan->ends_at?->format('Y-m-d')" col="col-md-4" />
        <x-field name="notes" label="تعليمات الأخصائي" type="textarea" :value="$plan->notes" col="col-12" />
        <div class="col-12"><div class="form-check form-switch fs-5"><input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $plan->active ?? true))><label class="form-check-label" for="active">فعّال (يظهر للمشترك)</label></div></div>
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.diet-plans.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
