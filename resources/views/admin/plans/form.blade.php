@extends('layouts.app')
@section('title', 'باقة')
@section('content')
<div class="page-head"><h1>{{ $plan->exists ? 'تعديل باقة' : 'باقة جديدة' }}</h1></div>
<form method="POST" action="{{ $plan->exists ? route('admin.plans.update', $plan) : route('admin.plans.store') }}">
    @csrf @if($plan->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="اسم الباقة" :value="$plan->name" required placeholder="مثال: اشتراك شهري" />
        <x-field name="duration_days" label="المدة (بالأيام)" type="number" :value="$plan->duration_days" required />
        <x-field name="price" label="السعر" type="number" step="0.01" :value="$plan->price" required />
        <div class="col-md-6 d-flex align-items-end"><div class="form-check form-switch fs-5">
            <input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $plan->active ?? true))><label class="form-check-label" for="active">متاحة للبيع</label>
        </div></div>
        <x-field name="description" label="الوصف" type="textarea" :value="$plan->description" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.plans.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
