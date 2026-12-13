@extends('layouts.app')
@section('title', 'منتج')
@section('content')
<div class="page-head"><h1>{{ $product->exists ? 'تعديل منتج' : 'منتج جديد' }}</h1></div>
<form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf @if($product->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="اسم المنتج" :value="$product->name" required />
        <x-field name="sku" label="كود المنتج (SKU)" :value="$product->sku" />
        <x-field name="category" label="التصنيف" :value="$product->category" placeholder="مكملات، مشروبات، إكسسوارات…" />
        <x-field name="stock" label="الكمية بالمخزون" type="number" :value="$product->stock ?? 0" required />
        <x-field name="price" label="سعر البيع" type="number" step="0.01" :value="$product->price" required />
        <x-field name="cost" label="سعر التكلفة" type="number" step="0.01" :value="$product->cost ?? 0" />
        <x-field name="description" label="الوصف" type="textarea" :value="$product->description" col="col-12" />
        <div class="col-12"><div class="form-check form-switch fs-5"><input class="form-check-input" type="checkbox" name="active" value="1" id="active" @checked(old('active', $product->active ?? true))><label class="form-check-label" for="active">متاح للبيع</label></div></div>
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.products.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
