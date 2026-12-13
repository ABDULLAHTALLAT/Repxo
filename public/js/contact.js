/* REPXO — contact form: builds a ready-to-send message and opens WhatsApp or the email app.
   Nothing is sent to or stored on a server. */
(function () {
  var form = document.getElementById('contactForm');
  if (!form) return;
  var err = document.getElementById('formErr');

  function build() {
    var f = form.elements, L = JSON.parse(form.getAttribute('data-labels') || '[]');
    var name = f.name.value.trim(), msg = f.message.value.trim();
    if (!name || !msg) { err.textContent = form.getAttribute('data-required'); err.hidden = false; return null; }
    err.hidden = true;
    var lines = [L[0] + ': ' + name];
    if (f.phone.value.trim()) lines.push(L[1] + ': ' + f.phone.value.trim());
    if (f.gym.value.trim()) lines.push(L[2] + ': ' + f.gym.value.trim());
    lines.push(L[3] + ': ' + f.topic.value, '', msg);
    return lines.join('\n');
  }

  form.querySelectorAll('[data-send]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var text = build();
      if (!text) return;
      if (btn.getAttribute('data-send') === 'wa') {
        window.open('https://wa.me/' + form.getAttribute('data-wa') + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
      } else {
        window.location.href = 'mailto:' + form.getAttribute('data-email') + '?subject=' + encodeURIComponent(form.getAttribute('data-subject')) + '&body=' + encodeURIComponent(text);
      }
    });
  });
})();
