@extends('layouts.app')
@section('title', 'جدول تمرين')
@section('content')
<div class="page-head"><h1>{{ $plan->exists ? 'تعديل الجدول' : 'جدول تمرين جديد' }}</h1></div>
<form method="POST" action="{{ $plan->exists ? route('admin.workout-plans.update', $plan) : route('admin.workout-plans.store') }}">
    @csrf @if($plan->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="member_id" label="المشترك" type="select" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->code])->all()" :value="$plan->member_id" required />
        <x-field name="trainer_id" label="الكابتن المسؤول" type="select" :options="$trainers->pluck('name', 'id')->all()" :value="$plan->trainer_id" />
        <x-field name="title" label="اسم الجدول" :value="$plan->title" required placeholder="مثال: تضخيم — 4 أيام" />
        <x-field name="goal" label="الهدف" :value="$plan->goal" />
        <x-field name="starts_at" label="يبدأ في" type="date" :value="$plan->starts_at?->format('Y-m-d')" />
        <x-field name="ends_at" label="ينتهي في" type="date" :value="$plan->ends_at?->format('Y-m-d')" />
        <x-field name="notes" label="ملاحظات للمشترك" type="textarea" :value="$plan->notes" col="col-12" />
        <div class="col-12"><div class="form-check form-switch fs-5"><input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $plan->active ?? true))><label class="form-check-label" for="active">فعّال (يظهر للمشترك)</label></div></div>
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">{{ $plan->exists ? 'حفظ' : 'التالي: إضافة الأيام' }}</button><a href="{{ route('admin.workout-plans.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
