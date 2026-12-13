/* ماسح QR بالكاميرا (jsQR) + إدخال يدوي/ماسح USB. يرسل الكود للسيرفر فيسجل حضور أو انصراف */
(function () {
    var cfg = window.SCAN_CFG, $ = function (id) { return document.getElementById(id); };
    var video = $('scanVideo'), canvas = document.createElement('canvas'), ctx = canvas.getContext('2d', { willReadFrequently: true });
    var stream = null, running = false, last = '', lastAt = 0, busy = false, audio = null;

    function beep(ok) {
        try {
            audio = audio || new (window.AudioContext || window.webkitAudioContext)();
            var o = audio.createOscillator(), g = audio.createGain();
            o.frequency.value = ok ? 880 : 220; g.gain.value = .08; o.connect(g); g.connect(audio.destination);
            o.start(); o.stop(audio.currentTime + (ok ? .12 : .3));
        } catch (e) {}
    }
    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

    function showResult(r) {
        var box = $('scanResult'), m = r.member, kind = r.ok ? (r.action === 'in' ? 'in' : 'out') : (r.action === 'duplicate' ? 'dup' : 'bad');
        var icon = { in: 'bi-box-arrow-in-right', out: 'bi-box-arrow-left', dup: 'bi-hourglass-split', bad: 'bi-x-octagon' }[kind];
        var html = '<div class="scan-res ' + kind + '"><div class="ico"><i class="bi ' + icon + '"></i></div><div class="flex-grow-1">' +
            '<div class="fs-5 fw-bold">' + esc(r.message) + '</div>';
        if (m) {
            html += '<div class="small opacity-75"><code>' + esc(m.code) + '</code>' + (r.time ? ' · ' + esc(r.time) : '') +
                (r.minutes != null ? ' · ' + cfg.t_stayed + ' ' + Math.floor(r.minutes / 60) + ':' + String(r.minutes % 60).padStart(2, '0') : '') + '</div>';
            if (m.ends_at) html += '<div class="small">' + cfg.t_until + ' ' + esc(m.ends_at) + ' (' + esc(m.days_left) + ' ' + cfg.t_days + ')</div>';
            html += '<div class="mt-2 d-flex gap-2 flex-wrap"><a class="btn btn-sm btn-light" href="' + esc(m.sell_url) + '"><i class="bi bi-bag-plus"></i> ' + cfg.t_sell +
                '</a><a class="btn btn-sm btn-outline-light" href="' + esc(m.profile_url) + '">' + cfg.t_profile + '</a></div>';
        }
        box.innerHTML = html + '</div></div>';
        box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function refreshLog() {
        fetch(location.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin' })
            .then(function (r) { return r.text(); })
            .then(function (h) {
                var d = new DOMParser().parseFromString(h, 'text/html'), n = d.getElementById('logWrap');
                if (n) $('logWrap').innerHTML = n.innerHTML;
            }).catch(function () {});
    }

    function send(code) {
        if (busy) return; busy = true;
        fetch(cfg.url, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': cfg.csrf },
            body: JSON.stringify({ code: code })
        }).then(function (r) { return r.json().then(function (j) { return j; }); })
          .then(function (j) { if (!j.message && j.errors) j = { ok: false, action: 'bad', message: Object.values(j.errors)[0][0] }; beep(j.ok); showResult(j); if (j.ok) refreshLog(); })
          .catch(function () { showResult({ ok: false, action: 'bad', message: cfg.t_neterr }); })
          .finally(function () { busy = false; });
    }

    function tick() {
        if (!running) return;
        if (video.readyState === video.HAVE_ENOUGH_DATA) {
            var w = video.videoWidth, h = video.videoHeight, s = Math.min(1, 640 / w);
            canvas.width = Math.round(w * s); canvas.height = Math.round(h * s);
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
            var img = ctx.getImageData(0, 0, canvas.width, canvas.height);
            var res = jsQR(img.data, img.width, img.height, { inversionAttempts: 'dontInvert' });
            if (res && res.data) {
                // نفس الكارت أمام الكاميرا = مسحة واحدة فقط؛ لازم يختفي ثانيتين قبل ما يتقرأ تاني
                var now = Date.now(), gone = now - lastAt > 2000;
                if (res.data !== last || gone) { last = res.data; send(res.data.trim()); }
                lastAt = now;
            }
        }
        setTimeout(function () { requestAnimationFrame(tick); }, 90);
    }

    function start() {
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) { $('camMsg').textContent = cfg.t_nocam; return; }
        navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' }, audio: false }).then(function (s) {
            stream = s; video.srcObject = s; video.setAttribute('playsinline', true); video.play();
            running = true; $('camWrap').classList.add('on'); $('camStart').classList.add('d-none'); $('camStop').classList.remove('d-none'); $('camMsg').textContent = '';
            tick();
        }).catch(function () { $('camMsg').textContent = cfg.t_camdenied; });
    }
    function stop() {
        running = false; if (stream) stream.getTracks().forEach(function (t) { t.stop(); }); stream = null;
        $('camWrap').classList.remove('on'); $('camStart').classList.remove('d-none'); $('camStop').classList.add('d-none');
    }

    $('camStart').onclick = start; $('camStop').onclick = stop;
    $('manualForm').addEventListener('submit', function (e) {
        e.preventDefault(); var i = $('manualCode'), v = i.value.trim();
        if (v) { send(v); i.value = ''; i.focus(); }
    });
    window.addEventListener('pagehide', stop);
})();
