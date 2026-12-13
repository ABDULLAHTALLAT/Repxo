@extends('layouts.app')
@section('title', 'حصة جماعية')
@section('content')
<div class="page-head"><h1>{{ $session->exists ? 'تعديل الحصة' : 'حصة جماعية جديدة' }}</h1></div>
<form method="POST" action="{{ $session->exists ? route('admin.class-sessions.update', $session) : route('admin.class-sessions.store') }}">
    @csrf @if($session->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="title" label="اسم الحصة" :value="$session->title" required placeholder="كروس فيت، زومبا، يوجا…" />
        <x-field name="trainer_id" label="الكابتن" type="select" :options="$trainers->pluck('name', 'id')->all()" :value="$session->trainer_id" required />
        <x-field name="starts_at" label="موعد البدء" type="datetime-local" :value="$session->starts_at?->format('Y-m-d\TH:i')" required />
        <x-field name="duration_minutes" label="المدة (دقيقة)" type="number" :value="$session->exists ? $session->duration : 60" required col="col-md-3" />
        <x-field name="capacity" label="عدد الأماكن" type="number" :value="$session->capacity" required col="col-md-3" />
        <x-field name="room" label="القاعة / المكان" :value="$session->room" />
        @unless($session->exists)
            <x-field name="repeat_weeks" label="تكرار أسبوعي لمدة (أسابيع)" type="number" min="1" max="12" value="1" hint="1 = حصة واحدة فقط" />
        @endunless
        <x-field name="description" label="وصف" type="textarea" :value="$session->description" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.class-sessions.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
