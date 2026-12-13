@extends('layouts.app')
@section('title', $member->exists ? 'تعديل مشترك' : 'مشترك جديد')
@section('content')
<div class="page-head"><h1>{{ $member->exists ? 'تعديل: '.$member->name : 'مشترك جديد' }}</h1></div>
<form method="POST" action="{{ $member->exists ? route('admin.members.update', $member) : route('admin.members.store') }}">
    @csrf @if($member->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="الاسم بالكامل" :value="$member->name" required />
        <x-field name="phone" label="رقم الهاتف (يستخدم لدخول المشترك)" :value="$member->phone" required />
        <x-field name="gender" label="النوع" type="select" :options="['male' => 'ذكر', 'female' => 'أنثى']" :value="$member->gender" required />
        <x-field name="birth_date" label="تاريخ الميلاد" type="date" :value="$member->birth_date?->format('Y-m-d')" />
        <x-field name="height" label="الطول (سم)" type="number" :value="$member->height" col="col-md-3" />
        <x-field name="weight" label="الوزن (كجم)" type="number" step="0.1" :value="$member->weight" col="col-md-3" />
        <x-field name="goal" label="الهدف" :value="$member->goal" placeholder="تضخيم، تنشيف، لياقة…" col="col-md-6" />
        <x-field name="email" label="البريد الإلكتروني" type="email" :value="$member->email" />
        <x-field name="emergency_phone" label="هاتف للطوارئ" :value="$member->emergency_phone" />
        <x-field name="joined_at" label="تاريخ الانضمام" type="date" :value="$member->joined_at?->format('Y-m-d')" required />
        <x-field name="status" label="الحالة" type="select" :options="['active' => 'نشط', 'inactive' => 'موقوف']" :value="$member->status ?? 'active'" required />
        <x-field name="nutritionist_id" label="أخصائي التغذية" type="select" :options="$nutritionists->pluck('name', 'id')->all()" :value="$member->nutritionist_id" />
        <x-field name="password" label="كلمة مرور بوابة المشترك" type="password" :hint="$member->exists ? 'اتركها فارغة بدون تغيير' : 'اتركها فارغة وسيكون الافتراضي رقم الهاتف'" />
        <x-field name="notes" label="ملاحظات" type="textarea" :value="$member->notes" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary px-4">حفظ</button>
        <a href="{{ url()->previous() }}" class="btn btn-light">إلغاء</a>
    </div>
</form>
@endsection
