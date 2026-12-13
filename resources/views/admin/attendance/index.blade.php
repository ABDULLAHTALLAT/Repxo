@extends('layouts.app')
@section('title', 'تسجيل الحضور')
@section('content')
<div class="page-head"><div><h1>الحضور والانصراف</h1><div class="sub">{{ $date->translatedFormat('l j F Y') }} — {{ $attendances->count() }} حضور</div></div>
    <form class="d-flex gap-2"><input type="date" name="date" value="{{ $date->format('Y-m-d') }}" class="form-control"><button class="btn btn-dark">عرض</button></form>
</div>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="checkin">
            <div class="fw-bold mb-1"><i class="bi bi-qr-code-scan"></i> مسح كود المشترك</div>
            <div class="small opacity-75 mb-3">المسح الأول = حضور · المسح الثاني = انصراف</div>

            <div id="camWrap" class="cam-wrap">
                <video id="scanVideo" muted playsinline></video>
                <div class="cam-frame"><i></i><i></i><i></i><i></i></div>
                <div class="cam-idle"><i class="bi bi-camera-video"></i></div>
            </div>
            <div id="camMsg" class="small text-lime mt-2"></div>
            <div class="d-flex gap-2 mt-2">
                <button type="button" id="camStart" class="btn btn-primary flex-grow-1"><i class="bi bi-camera"></i> تشغيل الكاميرا</button>
                <button type="button" id="camStop" class="btn btn-outline-light flex-grow-1 d-none"><i class="bi bi-stop-circle"></i> إيقاف الكاميرا</button>
            </div>

            <form id="manualForm" class="mt-3" autocomplete="off">
                <label class="small opacity-75 mb-1">أو اكتب الكود / الهاتف، أو استخدم ماسح الباركود (USB)</label>
                <div class="input-group">
                    <input id="manualCode" class="form-control" placeholder="GP-XXXXXXXX أو GYM00001 أو الهاتف" autofocus>
                    <button class="btn btn-light">تسجيل</button>
                </div>
            </form>
        </div>
        <div id="scanResult" class="mt-3"></div>
    </div>
    <div class="col-lg-7" id="logWrap">
        <div class="card"><div class="table-responsive"><table class="table align-middle">
            <thead><tr><th>المشترك</th><th>حضور</th><th>انصراف</th><th>المدة</th><th></th></tr></thead>
            <tbody>
            @forelse($attendances as $a)
                <tr>
                    <td><a class="fw-bold text-reset" href="{{ route('admin.members.show', $a->member) }}">{{ $a->member->name }}</a> <code>{{ $a->member->code }}</code>
                        <div><span class="badge-soft {{ $a->member->is_active ? 'success' : 'danger' }}">{{ $a->member->is_active ? 'ساري' : 'منتهي' }}</span></div></td>
                    <td>{{ $a->checked_in_at->format('h:i A') }}</td>
                    <td>@if($a->checked_out_at){{ $a->checked_out_at->format('h:i A') }}@else<span class="badge-soft info">داخل الصالة</span>@endif</td>
                    <td>@if($a->minutes !== null){{ intdiv($a->minutes, 60) }}:{{ str_pad($a->minutes % 60, 2, '0', STR_PAD_LEFT) }}@else — @endif</td>
                    <td class="text-end"><form method="POST" action="{{ route('admin.attendance.destroy', $a) }}" data-confirm="حذف سجل الحضور؟">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger"><i class="bi bi-x-lg"></i></button></form></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty"><i class="bi bi-door-closed"></i>لا يوجد حضور في هذا اليوم</div></td></tr>
            @endforelse
            </tbody>
        </table></div></div>
    </div>
</div>
@endsection
@push('scripts')
<script src="{{ asset('js/vendor/jsQR.js') }}"></script>
<script>
window.SCAN_CFG = {
    url: @json(route('admin.attendance.store')), csrf: @json(csrf_token()),
    t_stayed: 'مدة الزيارة', t_until: 'الاشتراك حتى', t_days: 'يوم', t_sell: 'بيع منتجات', t_profile: 'الملف',
    t_neterr: 'تعذر الاتصال بالسيرفر', t_nocam: 'الكاميرا غير مدعومة — استخدم الإدخال اليدوي', t_camdenied: 'تعذر تشغيل الكاميرا — اسمح بالوصول للكاميرا (يتطلب https أو localhost)'
};
</script>
<script src="{{ asset('js/scanner.js') }}"></script>
@endpush
