/* Penilaian kualitas barang (skala 1-5) — frontend dummy, tanpa backend.
   Kualitas adalah atribut tersendiri dan tidak menggantikan kondisi barang.
   Label: 5 Sangat Baik, 4 Baik, 3 Cukup, 2 Kurang, 1 Buruk.
   Desktop/mobile memakai input paralel; nilai keduanya tetap disinkronkan. */
(function () {
  'use strict';

  var LABELS = { 5: 'Sangat Baik', 4: 'Baik', 3: 'Cukup', 2: 'Kurang', 1: 'Buruk' };

  function init() {
    var groups = Array.prototype.slice.call(document.querySelectorAll('[data-quality-input]'));

    function render(group, value) {
      var current = group.querySelector('[data-quality-current]');
      var options = group.querySelectorAll('.quality-option');
      var input = group.querySelector('input[name="kualitas"][value="' + value + '"]');
      if (input) input.checked = true;
      options.forEach(function (opt) {
        opt.classList.toggle('is-selected', !!input && opt.contains(input));
      });
      if (current && LABELS[value]) {
        current.textContent = value + ' · ' + LABELS[value];
      }
    }

    groups.forEach(function (group) {
      group.addEventListener('change', function (event) {
        var input = event.target;
        if (!input.matches('input[name="kualitas"]:checked')) return;
        groups.forEach(function (peer) { render(peer, input.value); });
      });

      var checked = group.querySelector('input[name="kualitas"]:checked');
      if (checked) render(group, checked.value);
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
