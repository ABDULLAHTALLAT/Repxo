@extends('layouts.app')
@section('title', 'أخصائي تغذية')
@section('content')
<div class="page-head"><h1>{{ $nutritionist->exists ? 'تعديل بيانات الأخصائي' : 'أخصائي تغذية جديد' }}</h1></div>
<form method="POST" action="{{ $nutritionist->exists ? route('admin.nutritionists.update', $nutritionist) : route('admin.nutritionists.store') }}">
    @csrf @if($nutritionist->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="الاسم" :value="$nutritionist->name" required />
        <x-field name="specialty" label="التخصص" :value="$nutritionist->specialty" placeholder="تغذية علاجية، تغذية رياضية…" />
        <x-field name="phone" label="الهاتف" :value="$nutritionist->phone" />
        <x-field name="email" label="البريد" type="email" :value="$nutritionist->email" />
        <x-field name="bio" label="نبذة" type="textarea" :value="$nutritionist->bio" col="col-12" />
        <div class="col-12"><div class="form-check form-switch fs-5"><input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $nutritionist->active ?? true))><label class="form-check-label" for="active">يعمل حاليًا</label></div></div>
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.nutritionists.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
