@extends('layouts.app')
@section('title', 'حصة خاصة')
@section('content')
<div class="page-head"><h1>{{ $session->exists ? 'تعديل الحصة الخاصة' : 'حجز حصة خاصة' }}</h1></div>
<form method="POST" action="{{ $session->exists ? route('admin.private-sessions.update', $session) : route('admin.private-sessions.store') }}">
    @csrf @if($session->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="member_id" label="المشترك" type="select" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->code])->all()" :value="$session->member_id" required />
        <x-field name="trainer_id" label="الكابتن" type="select" :options="$trainers->pluck('name', 'id')->all()" :value="$session->trainer_id" required />
        <x-field name="starts_at" label="الموعد" type="datetime-local" :value="$session->starts_at?->format('Y-m-d\TH:i')" required />
        <x-field name="duration_minutes" label="المدة (دقيقة)" type="number" :value="$session->duration_minutes" required col="col-md-3" />
        <x-field name="price" label="سعر الحصة" type="number" step="0.01" :value="$session->price ?? 0" required col="col-md-3" />
        @unless($session->exists)
            <x-field name="paid" label="المدفوع الآن" type="number" step="0.01" min="0" col="col-md-3" />
            <x-field name="method" label="طريقة الدفع" type="select" :options="config('gym.payment_methods')" value="cash" required col="col-md-3" />
        @endunless
        <x-field name="notes" label="ملاحظات" type="textarea" :value="$session->notes" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.private-sessions.index') }}" class="btn btn-light">إلغاء</a>
    @if($session->exists)<span class="ms-auto"></span>@endif</div>
</form>
@if($session->exists)
<form method="POST" action="{{ route('admin.private-sessions.destroy', $session) }}" class="mt-4" data-confirm="حذف الحصة؟">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف</button></form>
@endif
@endsection
