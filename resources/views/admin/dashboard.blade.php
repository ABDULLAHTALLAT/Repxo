@extends('layouts.app')
@section('title', 'لوحة التحكم')
@section('content')
<div class="page-head">
    <div>
        <h1>أهلًا {{ auth()->user()->name }}</h1>
        <div class="sub">ملخص نشاط الصالة اليوم وهذا الشهر</div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.members.create') }}" class="btn btn-primary"><i class="bi bi-person-plus"></i> مشترك جديد</a>
        <a href="{{ route('admin.subscriptions.create') }}" class="btn btn-outline-primary"><i class="bi bi-card-checklist"></i> اشتراك جديد</a>
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico"><i class="bi bi-people-fill"></i></div><div><div class="num">{{ $stats['active_members'] }}</div><div class="lbl">مشترك ساري من {{ $stats['members'] }}</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico green"><i class="bi bi-cash-stack"></i></div><div><div class="num">{{ number_format($stats['revenue_month']) }}</div><div class="lbl">إيرادات الشهر ({{ config('gym.currency') }})</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico steel"><i class="bi bi-door-open-fill"></i></div><div><div class="num">{{ $stats['checkins_today'] }}</div><div class="lbl">حضروا اليوم</div></div></div></div>
    <div class="col-6 col-xl-3"><div class="card stat"><div class="ico ink"><i class="bi bi-person-plus-fill"></i></div><div><div class="num">{{ $stats['new_members'] }}</div><div class="lbl">مشتركين جدد هذا الشهر</div></div></div></div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-head">الإيرادات — آخر 6 شهور</div>
            <div class="card-body-pad"><canvas id="revChart" height="110"></canvas></div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-head">حصص اليوم <a href="{{ route('admin.class-sessions.create') }}" class="btn btn-sm btn-light"><i class="bi bi-plus"></i></a></div>
                    @forelse($todayClasses as $c)
                        <a href="{{ route('admin.class-sessions.show', $c) }}" class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom text-reset">
                            <div><div class="fw-bold">{{ $c->title }}</div><div class="small text-muted">{{ $c->starts_at->format('h:i A') }} — {{ $c->trainer->name }}</div></div>
                            <span class="badge-soft ember">{{ $c->active_bookings_count }}/{{ $c->capacity }}</span>
                        </a>
                    @empty
                        <div class="empty"><i class="bi bi-calendar-x"></i>لا توجد حصص جماعية اليوم</div>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-head">الحصص الخاصة اليوم <a href="{{ route('admin.private-sessions.create') }}" class="btn btn-sm btn-light"><i class="bi bi-plus"></i></a></div>
                    @forelse($todayPrivate as $p)
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom">
                            <div><div class="fw-bold">{{ $p->member->name }}</div><div class="small text-muted">{{ $p->starts_at->format('h:i A') }} — {{ $p->trainer->name }}</div></div>
                            <span class="badge-soft {{ ['scheduled'=>'info','completed'=>'success','cancelled'=>'danger','no_show'=>'warning'][$p->status] }}">{{ $p->status_label }}</span>
                        </div>
                    @empty
                        <div class="empty"><i class="bi bi-person-video3"></i>لا توجد حصص خاصة اليوم</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-head">اشتراكات تنتهي خلال 7 أيام <a href="{{ route('admin.subscriptions.index', ['state' => 'expiring']) }}" class="small">عرض الكل</a></div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>المشترك</th><th>الباقة</th><th>ينتهي</th><th></th></tr></thead>
                    <tbody>
                    @forelse($expiring as $s)
                        <tr>
                            <td><a href="{{ route('admin.members.show', $s->member) }}" class="fw-bold text-reset">{{ $s->member->name }}</a><div class="small text-muted">{{ $s->member->phone }}</div></td>
                            <td>{{ $s->plan->name }}</td>
                            <td><span class="badge-soft {{ $s->days_left <= 2 ? 'danger' : 'warning' }}">{{ $s->days_left == 0 ? 'اليوم' : 'بعد '.$s->days_left.' يوم' }}</span></td>
                            <td class="text-end"><a href="{{ route('admin.subscriptions.create', ['member_id' => $s->member_id]) }}" class="btn btn-sm btn-primary">تجديد</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4"><div class="empty"><i class="bi bi-check2-circle"></i>لا توجد اشتراكات قاربت على الانتهاء</div></td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="checkin mb-3">
            <div class="fw-bold mb-2"><i class="bi bi-qr-code-scan"></i> تسجيل حضور سريع</div>
            <form method="POST" action="{{ route('admin.attendance.store') }}" class="d-flex gap-2">
                @csrf
                <input name="code" class="form-control" placeholder="كود المشترك أو رقم الهاتف" required>
                <button class="btn btn-primary">دخول</button>
            </form>
        </div>

        <div class="card mb-3">
            <div class="card-head">أنشط الكباتن هذا الشهر <a href="{{ route('admin.trainers.index') }}" class="small">التقرير</a></div>
            @forelse($topTrainers as $t)
                <a href="{{ route('admin.trainers.show', $t) }}" class="d-flex align-items-center gap-3 px-3 py-2 border-bottom text-reset">
                    <span class="avatar ember">{{ mb_substr($t->name, 0, 1) }}</span>
                    <div class="flex-grow-1">
                        <div class="fw-bold">{{ $t->name }}</div>
                        <div class="small text-muted">{{ $t->stats['classes_done'] }} جماعية · {{ $t->stats['private_done'] }} برايفت ({{ $t->stats['private_members'] }} مشترك)</div>
                    </div>
                    <span class="badge-soft ember">{{ $t->stats['total_sessions'] }}</span>
                </a>
            @empty
                <div class="empty">لا يوجد كباتن</div>
            @endforelse
        </div>

        <div class="card mb-3">
            <div class="card-head">آخر المدفوعات</div>
            @forelse($recentPayments as $p)
                <div class="d-flex justify-content-between px-3 py-2 border-bottom">
                    <div><div class="fw-bold">{{ $p->member?->name ?? 'عميل خارجي' }}</div><div class="small text-muted">{{ $p->payable_label }} · {{ $p->paid_at->diffForHumans() }}</div></div>
                    <div class="fw-bold text-success">+{{ number_format($p->amount) }}</div>
                </div>
            @empty
                <div class="empty">لا توجد مدفوعات بعد</div>
            @endforelse
        </div>

        <div class="card">
            <div class="card-head">مخزون منخفض <a href="{{ route('admin.products.index') }}" class="small">المنتجات</a></div>
            @forelse($lowStock as $p)
                <div class="d-flex justify-content-between px-3 py-2 border-bottom"><span>{{ $p->name }}</span><span class="badge-soft {{ $p->stock == 0 ? 'danger' : 'warning' }}">{{ $p->stock }}</span></div>
            @empty
                <div class="empty"><i class="bi bi-box-seam"></i>المخزون سليم</div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('revChart'), {
        type: 'bar',
        data: { labels: @json($chart['labels']), datasets: [{ label: 'الإيرادات', data: @json($chart['values']), backgroundColor: '#B8F500', borderRadius: 8, maxBarThickness: 46 }] },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#eef1f4' } }, x: { grid: { display: false } } }, font: { family: 'Inter' } }
    });
</script>
@endpush
