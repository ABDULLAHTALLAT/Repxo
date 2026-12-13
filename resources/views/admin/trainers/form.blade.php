@extends('layouts.app')
@section('title', 'كابتن')
@section('content')
<div class="page-head"><h1>{{ $trainer->exists ? 'تعديل: '.$trainer->name : 'كابتن جديد' }}</h1></div>
<form method="POST" action="{{ $trainer->exists ? route('admin.trainers.update', $trainer) : route('admin.trainers.store') }}">
    @csrf @if($trainer->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="اسم الكابتن" :value="$trainer->name" required />
        <x-field name="specialty" label="التخصص" :value="$trainer->specialty" placeholder="كمال أجسام، كروس فيت، يوجا…" />
        <x-field name="phone" label="الهاتف" :value="$trainer->phone" />
        <x-field name="email" label="البريد الإلكتروني" type="email" :value="$trainer->email" />
        <x-field name="session_rate" label="أجر الكابتن عن الحصة الخاصة" type="number" step="0.01" :value="$trainer->session_rate ?? 0" required hint="يُحسب له عن كل حصة برايفت مكتملة" />
        <x-field name="class_rate" label="أجر الكابتن عن الحصة الجماعية" type="number" step="0.01" :value="$trainer->class_rate ?? 0" required hint="يُحسب له عن كل حصة جماعية مكتملة" />
        <x-field name="bio" label="نبذة" type="textarea" :value="$trainer->bio" col="col-12" />
        <div class="col-12"><div class="form-check form-switch fs-5"><input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $trainer->active ?? true))><label class="form-check-label" for="active">يعمل حاليًا</label></div></div>
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.trainers.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@if($trainer->exists)
<form method="POST" action="{{ route('admin.trainers.destroy', $trainer) }}" class="mt-4" data-confirm="حذف الكابتن؟">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف الكابتن</button></form>
@endif
@endsection
