@extends('layouts.app')
@section('title', 'تقييم الجسم')
@section('content')
<div class="page-head"><div><h1>تقييم وتحليل الجسم</h1><div class="sub">أدخل القياسات وسيتم التحليل والرسم والتوصيات تلقائيًا</div></div>
    <a href="{{ route('admin.assessments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> تقييم جديد</a></div>
<div class="card"><div class="table-responsive"><table class="table table-hover">
    <thead><tr><th>المشترك</th><th>التاريخ</th><th>الطول / الوزن</th><th>الهدف</th><th>الأخصائي</th><th></th></tr></thead><tbody>
    @forelse($assessments as $a)
        <tr onclick="location='{{ route('admin.assessments.show', $a) }}'" style="cursor:pointer">
            <td class="fw-bold">{{ $a->member->name }}</td><td>{{ $a->measured_at->format('Y/m/d') }}</td>
            <td>{{ $a->height_cm + 0 }} سم / {{ $a->weight_kg + 0 }} كجم</td>
            <td><span class="badge-soft ember">{{ \App\Services\BodyAnalyzer::GOALS[$a->goal] ?? $a->goal }}</span></td>
            <td>{{ $a->nutritionist?->name ?? '—' }}</td>
            <td class="text-end"><a class="btn btn-sm btn-primary" href="{{ route('admin.assessments.show', $a) }}">التحليل</a></td>
        </tr>
    @empty
        <tr><td colspan="6"><div class="empty"><i class="bi bi-person-bounding-box"></i>لا توجد تقييمات بعد</div></td></tr>
    @endforelse
    </tbody></table></div></div>
<div class="mt-3">{{ $assessments->links() }}</div>
@endsection
