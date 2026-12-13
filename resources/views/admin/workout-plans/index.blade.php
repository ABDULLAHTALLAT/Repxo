@extends('layouts.app')
@section('title', 'جداول التمرين')
@section('content')
<div class="page-head"><div><h1>جداول التمرين</h1><div class="sub">برنامج تمرين خاص لكل مشترك</div></div>
    <a href="{{ route('admin.workout-plans.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> جدول جديد</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>الجدول</th><th>المشترك</th><th>الكابتن</th><th>الأيام</th><th>الحالة</th></tr></thead><tbody>
    @forelse($plans as $p)
        <tr onclick="location='{{ route('admin.workout-plans.show', $p) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $p->title }}<div class="small text-muted fw-normal">{{ $p->goal }}</div></td>
            <td>{{ $p->member->name }}</td><td>{{ $p->trainer?->name ?? '—' }}</td><td>{{ $p->days_count }}</td>
            <td><span class="badge-soft {{ $p->active ? 'success' : 'secondary' }}">{{ $p->active ? 'فعّال' : 'متوقف' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="5"><div class="empty"><i class="bi bi-clipboard2-pulse"></i>لا توجد جداول</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $plans->links() }}</div>
@endsection
