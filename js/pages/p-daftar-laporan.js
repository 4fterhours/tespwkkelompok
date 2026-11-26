/* Daftar Laporan Petugas — interaksi ringan dari desain design(1).md. */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', fn);
    else fn();
  }

  ready(function () {
    document.querySelectorAll('[data-action="print"]').forEach(function (btn) {
      btn.addEventListener('click', function () { window.print(); });
    });

    document.querySelectorAll('.layout-variant').forEach(function (scope) {
      var items = Array.prototype.slice.call(scope.querySelectorAll('[data-report-item]'));
      if (!items.length) return;
      var search = scope.querySelector('input[type="text"], input[type="search"]');
      var selects = scope.querySelectorAll('select[data-filter]');
      var chips = scope.querySelectorAll('[data-filter-status]');
      var statusSelect = scope.querySelector('select[data-filter="status"]');
      var prioritySelect = scope.querySelector('select[data-filter="priority"]');

      function itemText(item) { return (item.textContent || '').replace(/\s+/g, ' ').toLowerCase(); }

      function apply() {
        var query = search ? search.value.trim().toLowerCase() : '';
        var status = statusSelect ? statusSelect.value.toLowerCase() : '';
        var priority = prioritySelect ? prioritySelect.value.toLowerCase() : '';
        items.forEach(function (item) {
          var text = itemText(item);
          var ok = (!query || text.indexOf(query) !== -1) &&
                   (!status || text.indexOf(status) !== -1) &&
                   (!priority || (priority === 'tinggi' ? text.indexOf('tinggi') !== -1 :
                                  priority === 'sedang' ? text.indexOf('sedang') !== -1 :
                                  text.indexOf('rendah') !== -1));
          item.style.display = ok ? '' : 'none';
        });
      }

      if (search) search.addEventListener('input', apply);
      selects.forEach(function (sel) { sel.addEventListener('change', apply); });
      chips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          var value = chip.getAttribute('data-filter-status');
          if (statusSelect) statusSelect.value = value === 'all' ? '' : value.toLowerCase();
          apply();
        });
      });
      scope.querySelectorAll('[data-action="reset"]').forEach(function (btn) {
        btn.addEventListener('click', function () {
          if (search) search.value = '';
          selects.forEach(function (sel) { sel.value = ''; });
          apply();
        });
      });
    });
  });
})();
