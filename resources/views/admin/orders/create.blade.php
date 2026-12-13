@extends('layouts.app')
@section('title', 'بيع جديد')
@section('content')
<div class="page-head"><h1>بيع منتجات</h1></div>
<form method="POST" action="{{ route('admin.orders.store') }}">@csrf
    <div class="row g-3">
        <div class="col-lg-8"><div class="card"><div class="card-head">الأصناف <button type="button" class="btn btn-sm btn-light" id="addRow"><i class="bi bi-plus-lg"></i> صنف</button></div>
            <div class="card-body-pad" id="rows"></div>
        </div></div>
        <div class="col-lg-4"><div class="card"><div class="card-body-pad row g-3">
            <x-field name="member_id" label="المشترك (اختياري)" type="select" :value="request('member_id')" :options="$members->mapWithKeys(fn ($m) => [$m->id => $m->name.' — '.$m->code])->all()" col="col-12" />
            <x-field name="discount" label="خصم" type="number" step="0.01" min="0" value="0" col="col-6" />
            <x-field name="method" label="طريقة الدفع" type="select" :options="config('gym.payment_methods')" value="cash" required col="col-6" />
            <div class="col-12"><div class="p-3 rounded-3" style="background:var(--ember-soft)">الإجمالي: <b id="total" class="fs-4">0</b> {{ config('gym.currency') }}</div></div>
            <x-field name="paid" label="المدفوع (اتركه فارغًا = كامل المبلغ)" type="number" step="0.01" min="0" col="col-12" />
            <x-field name="notes" label="ملاحظات" type="textarea" rows="2" col="col-12" />
            <div class="col-12"><button class="btn btn-primary w-100">إتمام البيع</button></div>
        </div></div></div>
    </div>
</form>
@endsection
@push('scripts')
<script>
    const products = @json($products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'price' => (float) $p->price, 'stock' => $p->stock])->values());
    const rows = document.getElementById('rows'); let idx = 0;
    function addRow() {
        const i = idx++;
        const div = document.createElement('div'); div.className = 'row g-2 mb-2 align-items-center line';
        div.innerHTML = `<div class="col-7"><select name="items[${i}][product_id]" class="form-select p" required><option value="">اختر منتج</option>${products.map(p => `<option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">${p.name} — ${p.price} (متاح ${p.stock})</option>`).join('')}</select></div>
            <div class="col-3"><input type="number" min="1" value="1" name="items[${i}][quantity]" class="form-control q" required></div>
            <div class="col-2 text-end"><button type="button" class="btn btn-light text-danger rm"><i class="bi bi-trash"></i></button></div>`;
        rows.appendChild(div);
    }
    function calc() {
        let t = 0;
        rows.querySelectorAll('.line').forEach(l => { const o = l.querySelector('.p').selectedOptions[0]; if (o && o.dataset.price) t += parseFloat(o.dataset.price) * (parseInt(l.querySelector('.q').value) || 0); });
        const d = parseFloat(document.querySelector('[name=discount]').value || 0);
        document.getElementById('total').textContent = Math.max(0, t - d).toLocaleString('en');
    }
    document.getElementById('addRow').onclick = addRow;
    rows.addEventListener('input', calc); rows.addEventListener('change', calc);
    rows.addEventListener('click', e => { const b = e.target.closest('.rm'); if (b) { b.closest('.line').remove(); calc(); } });
    document.querySelector('[name=discount]').addEventListener('input', calc);
    addRow();
</script>
@endpush
