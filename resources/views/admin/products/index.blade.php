@extends('layouts.app')
@section('title', 'المنتجات')
@section('content')
<div class="page-head"><div><h1>المنتجات</h1><div class="sub">مخزون المتجر</div></div>
    <div class="d-flex gap-2"><a href="{{ route('admin.orders.create') }}" class="btn btn-primary"><i class="bi bi-bag-plus"></i> بيع جديد</a><a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary"><i class="bi bi-plus-lg"></i> منتج</a></div></div>
<form class="filter-bar">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="اسم المنتج / SKU">
    <select name="category" class="form-select"><option value="">كل التصنيفات</option>@foreach($categories as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>المنتج</th><th>التصنيف</th><th>السعر</th><th>التكلفة</th><th>المخزون</th><th>الحالة</th><th></th></tr></thead><tbody>
    @forelse($products as $p)
        <tr>
            <td class="fw-bold">{{ $p->name }}<div class="small text-muted fw-normal">{{ $p->sku }}</div></td>
            <td>{{ $p->category ?: '—' }}</td><td>{{ number_format($p->price, 2) }}</td><td>{{ number_format($p->cost, 2) }}</td>
            <td><span class="badge-soft {{ $p->stock == 0 ? 'danger' : ($p->stock <= 5 ? 'warning' : 'success') }}">{{ $p->stock }}</span></td>
            <td><span class="badge-soft {{ $p->active ? 'success' : 'secondary' }}">{{ $p->active ? 'متاح' : 'موقوف' }}</span></td>
            <td class="text-end text-nowrap"><a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" data-confirm="حذف المنتج؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-trash"></i></button></form></td>
        </tr>
    @empty
        <tr><td colspan="7"><div class="empty"><i class="bi bi-box-seam"></i>لا توجد منتجات</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
