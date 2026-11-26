/* Shared behaviour for every SIPERUSAK frontend page.
   No framework, no build step: works from any XAMPP subdirectory. */
(function () {
  'use strict';

  function onReady(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  // Stitch stores human-readable photo descriptions in data-alt. Keep them as
  // accessible alt text, and fall back to a local asset if the hosted photo
  // cannot be loaded (for example on an offline XAMPP machine).
  onReady(function () {
    document.querySelectorAll('img[data-alt]').forEach(function (img) {
      if (!img.getAttribute('alt')) img.setAttribute('alt', img.getAttribute('data-alt'));
    });

    document.querySelectorAll('img[src^="https://lh3.googleusercontent.com"]').forEach(function (img) {
      function useFallback() {
        if (img.dataset.fallbackApplied) return;
        img.dataset.fallbackApplied = '1';
        img.src = relativeAsset('images/photo-placeholder.svg');
        var frame = img.closest('.photo-frame, div, figure');
        if (frame) frame.classList.add('photo-frame');
      }
      img.addEventListener('error', useFallback);
      if (img.complete && img.naturalWidth === 0) useFallback();
    });

    // Mark the navigation entry that points at the current file. Styling of the
    // active state itself stays with the original per-page Stitch scripts.
    var current = window.location.pathname.split('/').pop();
    document.querySelectorAll('a[data-path][href]').forEach(function (link) {
      var target = link.getAttribute('href').split('#')[0].split('/').pop();
      if (target === current) link.setAttribute('aria-current', 'page');
    });
  });

  function relativeAsset(file) {
    var scripts = document.querySelectorAll('script[src$="js/main.js"]');
    var base = scripts.length && scripts[0].getAttribute('src').replace(/js\/main\.js$/, '');
    return (base || '') + 'assets/' + file;
  }

  // Small public helpers used by a few of the exported page scripts.
  window.Siperusak = {
    ready: onReady,
    asset: relativeAsset
  };
})();
