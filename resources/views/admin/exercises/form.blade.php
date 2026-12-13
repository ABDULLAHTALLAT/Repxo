@extends('layouts.app')
@section('title', 'تمرين')
@section('content')
<div class="page-head"><h1>{{ $exercise->exists ? 'تعديل تمرين' : 'تمرين جديد' }}</h1></div>
<form method="POST" enctype="multipart/form-data" action="{{ $exercise->exists ? route('admin.exercises.update', $exercise) : route('admin.exercises.store') }}">
    @csrf @if($exercise->exists) @method('PUT') @endif
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="name" label="اسم التمرين" :value="$exercise->name" required />
        <x-field name="muscle_group" label="العضلة المستهدفة" type="select" :options="config('gym.muscle_groups')" :value="$exercise->muscle_group" required />
        <x-field name="equipment" label="الأداة" :value="$exercise->equipment" placeholder="دامبل، بار، جهاز كابل…" />
        <x-field name="difficulty" label="المستوى" type="select" :options="config('gym.difficulty')" :value="$exercise->difficulty" required />
        <div class="col-12"><div class="video-pick">
            <div class="fw-bold mb-2"><i class="bi bi-camera-video"></i> فيديو التمرين</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold" for="f_video">رفع فيديو من الجهاز</label>
                    <input type="file" name="video" id="f_video" accept="video/mp4,video/webm,video/quicktime" class="form-control @error('video') is-invalid @enderror">
                    <div class="form-text">mp4 / webm — حتى 100 ميجا</div>
                    @error('video')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <x-field name="video_url" label="أو رابط الفيديو" type="url" :value="$exercise->video_url" hint="رابط يوتيوب (watch / youtu.be / shorts) أو رابط ملف mp4 مباشر" dir="ltr" />
            </div>
            @if($exercise->video_file)
                <div class="video-box mt-3" style="max-width:420px"><video src="{{ $exercise->video_src }}" controls playsinline></video></div>
                <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="remove_video" value="1" id="rmv"><label class="form-check-label" for="rmv">حذف الفيديو المرفوع</label></div>
            @endif
        </div></div>
        <x-field name="description" label="نبذة عن التمرين" type="textarea" :value="$exercise->description" col="col-12" />
        <x-field name="steps" label="خطوات الأداء (كل خطوة في سطر)" type="textarea" rows="6" :value="$exercise->steps" col="col-12" />
        <x-field name="tips" label="نصائح وأخطاء شائعة" type="textarea" :value="$exercise->tips" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ</button><a href="{{ route('admin.exercises.index') }}" class="btn btn-light">إلغاء</a></div>
</form>
@if($exercise->exists)
<form method="POST" action="{{ route('admin.exercises.destroy', $exercise) }}" class="mt-4" data-confirm="حذف التمرين سيحذفه من كل جداول التمرين. متأكد؟">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> حذف التمرين</button></form>
@endif
@endsection
