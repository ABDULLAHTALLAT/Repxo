/* REPXO — FAQ accordion: only one answer open at a time (first one open by default).
   Uses <details name="faq"> natively; this script adds the same behaviour for older browsers. */
(function () {
  document.querySelectorAll('.faq').forEach(function (group) {
    var items = group.querySelectorAll('details');
    items.forEach(function (d) {
      d.addEventListener('toggle', function () {
        if (!d.open) return;
        items.forEach(function (o) { if (o !== d && o.open) o.open = false; });
      });
    });
  });
})();
