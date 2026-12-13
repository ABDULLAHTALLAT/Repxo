@extends('layouts.app')
@section('title', 'اشتراك جديد')
@section('content')
<div class="page-head"><h1>اشتراك جديد / تجديد</h1></div>
<form method="POST" action="{{ route('admin.subscriptions.store') }}">@csrf
    <div class="card"><div class="card-body-pad"><div class="row g-3">
        <x-field name="member_id" label="المشترك" type="select" required :value="$selectedMember"
            :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->phone])->all()" />
        <div class="col-md-6">
            <label class="form-label fw-semibold">الباقة <span class="text-danger">*</span></label>
            <select name="plan_id" id="plan" class="form-select @error('plan_id') is-invalid @enderror" required>
                <option value="">— اختر —</option>
                @foreach($plans as $p)
                    <option value="{{ $p->id }}" data-price="{{ $p->price }}" data-days="{{ $p->duration_days }}" @selected(old('plan_id') == $p->id)>{{ $p->name }} — {{ number_format($p->price) }} {{ config('gym.currency') }}</option>
                @endforeach
            </select>
            @error('plan_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
        </div>
        <x-field name="starts_at" label="تاريخ البداية" type="date" :value="$start->format('Y-m-d')" required />
        <div class="col-md-6"><label class="form-label fw-semibold">تاريخ الانتهاء (تلقائي)</label><input id="end" class="form-control" disabled></div>
        <x-field name="discount" label="خصم" type="number" step="0.01" min="0" :value="0" col="col-md-4" />
        <x-field name="paid" label="المبلغ المدفوع الآن" type="number" step="0.01" min="0" col="col-md-4" />
        <x-field name="method" label="طريقة الدفع" type="select" :options="config('gym.payment_methods')" value="cash" required col="col-md-4" />
        <div class="col-12"><div class="p-3 rounded-3" style="background:var(--ember-soft)">الصافي المطلوب: <b id="net" class="fs-5">0</b> {{ config('gym.currency') }}</div></div>
        <x-field name="notes" label="ملاحظات" type="textarea" col="col-12" />
    </div></div></div>
    <div class="mt-3 d-flex gap-2"><button class="btn btn-primary px-4">حفظ الاشتراك</button><a href="{{ url()->previous() }}" class="btn btn-light">إلغاء</a></div>
</form>
@endsection
@push('scripts')
<script>
    const plan = document.getElementById('plan'), start = document.querySelector('[name=starts_at]'), end = document.getElementById('end'),
          disc = document.querySelector('[name=discount]'), paid = document.querySelector('[name=paid]'), net = document.getElementById('net');
    function calc() {
        const o = plan.selectedOptions[0];
        if (!o || !o.dataset.price) { net.textContent = 0; end.value = ''; return; }
        const price = parseFloat(o.dataset.price), d = parseFloat(disc.value || 0);
        net.textContent = Math.max(0, price - d).toLocaleString('en');
        if (start.value) { const e = new Date(start.value); e.setDate(e.getDate() + parseInt(o.dataset.days) - 1); end.value = e.toISOString().slice(0, 10); }
    }
    [plan, start, disc].forEach(el => el.addEventListener('input', calc));
    plan.addEventListener('change', () => { const o = plan.selectedOptions[0]; if (o && o.dataset.price && !paid.value) paid.placeholder = 'الصافي ' + o.dataset.price; calc(); });
    calc();
</script>
@endpush
