@extends('layouts.app')
@section('title', 'مكتبة التمارين')
@section('content')
<div class="page-head"><div><h1>مكتبة التمارين</h1><div class="sub">كل تمرين له فيديو وشرح خطوة بخطوة</div></div>
    <a href="{{ route('admin.exercises.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> تمرين جديد</a></div>
<form class="filter-bar">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="اسم التمرين">
    <select name="muscle_group" class="form-select"><option value="">كل العضلات</option>@foreach(config('gym.muscle_groups') as $k => $v)<option value="{{ $k }}" @selected(request('muscle_group') === $k)>{{ $v }}</option>@endforeach</select>
    <button class="btn btn-dark">تصفية</button>
</form>
<div class="row g-3">
@forelse($exercises as $e)
    <div class="col-md-6 col-xl-4"><a href="{{ route('admin.exercises.show', $e) }}" class="card h-100 text-reset"><div class="card-body-pad">
        <div class="d-flex justify-content-between mb-2"><span class="badge-soft ember">{{ $e->muscle_label }}</span><span class="badge-soft secondary">{{ $e->difficulty_label }}</span></div>
        <h5 class="mb-1">{{ $e->name }}</h5>
        <div class="small text-muted mb-2">{{ $e->equipment ?: 'بدون أدوات' }}</div>
        <div class="small">{{ \Illuminate\Support\Str::limit($e->description, 90) }}</div>
        <div class="mt-2 small {{ $e->video_url ? 'text-success' : 'text-muted' }}"><i class="bi bi-play-circle{{ $e->video_url ? '-fill' : '' }}"></i> {{ $e->video_url ? 'فيديو متاح' : 'بدون فيديو' }}</div>
    </div></a></div>
@empty
    <div class="col-12"><div class="card"><div class="empty"><i class="bi bi-lightning-charge"></i>لا توجد تمارين</div></div></div>
@endforelse
</div>
<div class="mt-3">{{ $exercises->links() }}</div>
@endsection
