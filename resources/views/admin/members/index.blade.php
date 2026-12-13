@extends('layouts.app')
@section('title', 'المشتركين')
@section('content')
<div class="page-head">
    <div><h1>المشتركين</h1><div class="sub">{{ $members->total() }} مشترك</div></div>
    <a href="{{ route('admin.members.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> مشترك جديد</a>
</div>
<form class="filter-bar">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="بحث بالاسم / الهاتف / الكود">
    <select name="status" class="form-select">
        <option value="">كل الحالات</option>
        <option value="active" @selected(request('status') === 'active')>اشتراك ساري</option>
        <option value="inactive" @selected(request('status') === 'inactive')>بدون اشتراك ساري</option>
    </select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="card">
    <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>المشترك</th><th>الكود</th><th>الهاتف</th><th>الاشتراك</th><th>تاريخ الانضمام</th><th></th></tr></thead>
            <tbody>
            @forelse($members as $m)
                <tr>
                    <td><div class="d-flex align-items-center gap-2"><span class="avatar">{{ mb_substr($m->name, 0, 1) }}</span><a href="{{ route('admin.members.show', $m) }}" class="fw-bold text-reset">{{ $m->name }}</a></div></td>
                    <td><code>{{ $m->code }}</code></td>
                    <td>{{ $m->phone }}</td>
                    <td>
                        @if($m->is_active)
                            <span class="badge-soft success">ساري حتى {{ $m->activeSubscriptions->max('ends_at')->format('Y/m/d') }}</span>
                        @else
                            <span class="badge-soft secondary">غير مشترك</span>
                        @endif
                    </td>
                    <td>{{ $m->joined_at->format('Y/m/d') }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.subscriptions.create', ['member_id' => $m->id]) }}" class="btn btn-sm btn-outline-primary">اشتراك</a>
                        <a href="{{ route('admin.members.edit', $m) }}" class="btn btn-sm btn-light"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty"><i class="bi bi-people"></i>لا يوجد مشتركين مطابقين</div></td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $members->links() }}</div>
@endsection
