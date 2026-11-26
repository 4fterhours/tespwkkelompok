/* Shared navigation behaviour for the responsive desktop/mobile shells. */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    // The Beranda mobile export uses a CSS-only checkbox drawer. Close it after
    // the user follows one of its links, and reset it when returning to the
    // desktop breakpoint so the next mobile view starts closed.
    var drawers = document.querySelectorAll('input[type="checkbox"][id$="drawer-toggle"]');
    drawers.forEach(function (toggle) {
      toggle.parentNode.querySelectorAll('a[href]').forEach(function (link) {
        link.addEventListener('click', function () { toggle.checked = false; });
      });
    });
    window.addEventListener('resize', function () {
      if (window.innerWidth >= 768) drawers.forEach(function (toggle) { toggle.checked = false; });
    });
  });
})();
