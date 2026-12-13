/* يرسم كل عنصر عليه data-qr كـ QR (مكتبة qrcode-generator داخل المشروع، بدون إنترنت) */
(function () {
    function render(el) {
        var qr = qrcode(0, 'M');
        qr.addData(el.getAttribute('data-qr'));
        qr.make();
        el.innerHTML = qr.createSvgTag({ cellSize: 8, margin: 0, scalable: true });
        var svg = el.querySelector('svg');
        if (svg) { svg.setAttribute('width', '100%'); svg.setAttribute('height', '100%'); svg.setAttribute('role', 'img'); }
    }
    function run() { document.querySelectorAll('[data-qr]').forEach(render); }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', run); else run();
})();
