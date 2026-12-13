@extends('layouts.app')
@section('title', 'برامج التغذية')
@section('content')
<div class="page-head"><div><h1>برامج التغذية</h1><div class="sub">خطط الأكل للمشتركين</div></div>
    <a href="{{ route('admin.diet-plans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> برنامج جديد</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>البرنامج</th><th>المشترك</th><th>الأخصائي</th><th>السعرات</th><th>بروتين/كارب/دهون</th><th>الحالة</th></tr></thead><tbody>
    @forelse($plans as $p)
        <tr onclick="location='{{ route('admin.diet-plans.show', $p) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $p->title }}<div class="small text-muted fw-normal">{{ $p->meals_count }} وجبات</div></td>
            <td>{{ $p->member->name }}</td><td>{{ $p->nutritionist?->name ?? '—' }}</td>
            <td>{{ number_format($p->calories) }}</td><td>{{ $p->protein_g }} / {{ $p->carbs_g }} / {{ $p->fat_g }}</td>
            <td><span class="badge-soft {{ $p->active ? 'success' : 'secondary' }}">{{ $p->active ? 'فعّال' : 'متوقف' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-egg-fried"></i>لا توجد برامج تغذية</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $plans->links() }}</div>
@endsection
