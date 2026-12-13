@extends('layouts.app')
@section('title', $exercise->name)
@section('content')
<div class="page-head"><div><h1>{{ $exercise->name }}</h1><div class="sub"><span class="badge-soft ember">{{ $exercise->muscle_label }}</span> <span class="badge-soft secondary">{{ $exercise->difficulty_label }}</span> {{ $exercise->equipment }}</div></div>
    <a href="{{ route('admin.exercises.edit', $exercise) }}" class="btn btn-light"><i class="bi bi-pencil"></i> تعديل</a></div>
<div class="row g-3">
    <div class="col-lg-7">
        @if($exercise->video_kind)
        <div class="video-box mb-3">
            @if($exercise->video_kind === 'file')<video src="{{ $exercise->video_src }}" controls playsinline></video>
            @else<iframe src="{{ $exercise->video_src }}" allowfullscreen allow="accelerometer; encrypted-media; picture-in-picture"></iframe>@endif
        </div>
        @else
        <div class="video-box mb-3"><div class="text-center"><i class="bi bi-camera-video-off fs-1"></i><div>لا يوجد فيديو أو حركة لهذا التمرين</div></div></div>
        @endif
        @if($exercise->description)<div class="card mb-3"><div class="card-body-pad">{{ $exercise->description }}</div></div>@endif
    </div>
    <div class="col-lg-5">
        <div class="card mb-3"><div class="card-head">طريقة الأداء</div><div class="card-body-pad">
            <ol class="steps-list">@forelse($exercise->steps_list as $s)<li>{{ $s }}</li>@empty<li class="text-muted">لم تتم إضافة خطوات</li>@endforelse</ol></div></div>
        @if($exercise->tips)<div class="card"><div class="card-head">نصائح</div><div class="card-body-pad">{!! nl2br(e($exercise->tips)) !!}</div></div>@endif
    </div>
</div>
@endsection
