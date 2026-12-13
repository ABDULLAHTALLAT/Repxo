@extends('layouts.portal')
@section('title', $day->title)
@section('content')
@if($payload->isEmpty())
    <div class="day-card text-center text-muted">لا توجد تمارين في هذا اليوم بعد.</div>
@else
<div class="d-flex justify-content-between align-items-center mb-2">
    <a href="{{ route('portal.workouts') }}" class="btn btn-sm btn-light"><i class="bi bi-arrow-right"></i> رجوع</a>
    <div class="fw-bold">{{ $day->title }}</div>
    <div class="small text-muted" id="counter"></div>
</div>
<div class="player-progress mb-3"><div id="bar"></div></div>
<div class="d-flex gap-2 overflow-auto pb-2 mb-2" id="thumbs"></div>

<div id="stage"></div>

<div class="d-flex gap-2 mt-3">
    <button class="btn btn-light flex-shrink-0" id="prev"><i class="bi bi-chevron-right"></i> السابق</button>
    <button class="btn btn-primary flex-grow-1 btn-lg" id="next"></button>
</div>

<form method="POST" action="{{ route('portal.complete', $day) }}" id="finishForm">@csrf<input type="hidden" name="duration" id="duration"></form>
@endif
@endsection

@push('scripts')
@if($payload->isNotEmpty())
<script>
(function () {
    const items = @json($payload);
    const done = new Set(); const setsDone = items.map(() => new Set());
    const startedAt = Date.now(); let i = 0, timer = null;
    const $ = id => document.getElementById(id);
    const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function videoHtml(it) {
        if (it.video_kind === 'file') return `<video src="${esc(it.video_src)}" controls playsinline loop preload="metadata"></video>`;
        return `<iframe src="${esc(it.video_src)}" allowfullscreen allow="accelerometer; encrypted-media; picture-in-picture"></iframe>`;
    }
    function mediaHtml(it) {
        if (it.video_kind) return `<div class="video-box mb-3">${videoHtml(it)}</div>`;
        return `<div class="video-box mb-3"><div class="text-center"><i class="bi bi-camera-video-off fs-1"></i><div>لا يوجد فيديو لهذا التمرين</div></div></div>`;
    }

    function render(keepScroll) {
        const it = items[i];
        clearInterval(timer);
        $('counter').textContent = `${i + 1} / ${items.length}`;
        $('bar').style.width = (done.size / items.length * 100) + '%';
        $('thumbs').innerHTML = items.map((_, k) => `<button class="ex-thumb ${k === i ? 'cur' : ''} ${done.has(k) ? 'done' : ''}" data-k="${k}">${done.has(k) ? '✓' : k + 1}</button>`).join('');
        const chips = Array.from({length: it.sets}, (_, s) => `<button class="set-chip ${setsDone[i].has(s) ? 'done' : ''}" data-s="${s}">${s + 1}</button>`).join('');
        $('stage').innerHTML = `
            ${mediaHtml(it)}
            <div class="card mb-3"><div class="card-body-pad">
                <div class="d-flex justify-content-between align-items-start">
                    <h4 class="mb-1">${esc(it.name)}</h4><span class="badge-soft ember">${esc(it.muscle)}</span>
                </div>
                ${it.equipment ? `<div class="text-muted small mb-2">${esc(it.equipment)}</div>` : ''}
                <div class="d-flex flex-wrap gap-2 my-3">
                    <span class="chip"><i class="bi bi-layers"></i> ${it.sets} مجموعات</span>
                    <span class="chip"><i class="bi bi-arrow-repeat"></i> ${esc(it.reps)} تكرار</span>
                    <span class="chip"><i class="bi bi-stopwatch"></i> راحة ${it.rest} ث</span>
                </div>
                ${it.notes ? `<div class="alert alert-warning py-2 small">${esc(it.notes)}</div>` : ''}
                <div class="fw-bold mb-2">المجموعات (اضغط عند إنهاء كل مجموعة)</div>
                <div class="d-flex flex-wrap gap-2 align-items-center">${chips}
                    <button class="btn btn-outline-primary ms-auto" id="rest"><i class="bi bi-hourglass-split"></i> <span id="restTxt">ابدأ الراحة</span></button></div>
            </div></div>
            ${it.description ? `<div class="card mb-3"><div class="card-body-pad small">${esc(it.description)}</div></div>` : ''}
            ${it.steps.length ? `<div class="card mb-3"><div class="card-head">طريقة الأداء</div><div class="card-body-pad"><ol class="steps-list">${it.steps.map(s => `<li>${esc(s)}</li>`).join('')}</ol></div></div>` : ''}
            ${it.tips ? `<div class="card mb-3"><div class="card-head">نصائح</div><div class="card-body-pad small">${esc(it.tips).replace(/\n/g, '<br>')}</div></div>` : ''}`;
        $('next').innerHTML = i === items.length - 1 ? 'تم — إنهاء التمرين <i class="bi bi-flag-fill"></i>' : 'تم — التمرين التالي <i class="bi bi-chevron-left"></i>';
        $('prev').disabled = i === 0;
        if (!keepScroll) window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    $('stage').addEventListener('click', e => {
        const c = e.target.closest('.set-chip');
        if (c) { const s = +c.dataset.s; setsDone[i].has(s) ? setsDone[i].delete(s) : setsDone[i].add(s); c.classList.toggle('done'); return; }
        if (e.target.closest('#rest')) {
            clearInterval(timer); let left = items[i].rest; const t = $('restTxt');
            const tick = () => { t.textContent = left > 0 ? `راحة… ${left} ث` : 'انتهت الراحة 💪'; if (left-- <= 0) clearInterval(timer); };
            tick(); timer = setInterval(tick, 1000);
        }
    });
    $('thumbs').addEventListener('click', e => { const b = e.target.closest('.ex-thumb'); if (b) { i = +b.dataset.k; render(); } });
    $('prev').onclick = () => { if (i > 0) { i--; render(); } };
    $('next').onclick = () => {
        done.add(i);
        if (i < items.length - 1) { i++; render(); }
        else if (done.size === items.length || confirm('لم تُكمل كل التمارين. إنهاء الآن؟')) {
            $('duration').value = Math.round((Date.now() - startedAt) / 1000);
            $('finishForm').submit();
        } else { render(); }
    };
    render();
})();
</script>
@endif
@endpush
