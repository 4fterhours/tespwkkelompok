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
    var studentShells = document.querySelectorAll('.dashboard-mobile-adapted');
    studentShells.forEach(function (shell, index) {
      var panel = shell.querySelector('aside');
      var trigger = shell.querySelector('header button[aria-label="Menu Navigasi"]');
      if (!panel || !trigger) return;

      if (!panel.id) panel.id = 'student-navigation-drawer-' + (index + 1);
      panel.setAttribute('aria-label', 'Navigasi Mahasiswa');
      trigger.setAttribute('aria-controls', panel.id);
      trigger.setAttribute('aria-expanded', 'false');

      function closeDrawer(restoreFocus) {
        panel.classList.remove('is-open');
        document.documentElement.classList.remove('mobile-drawer-open');
        trigger.setAttribute('aria-expanded', 'false');
        if (window.innerWidth < 768) panel.setAttribute('aria-hidden', 'true');
        else panel.removeAttribute('aria-hidden');
        if (restoreFocus) trigger.focus();
      }

      function openDrawer() {
        panel.removeAttribute('aria-hidden');
        panel.classList.add('is-open');
        document.documentElement.classList.add('mobile-drawer-open');
        trigger.setAttribute('aria-expanded', 'true');
        var firstLink = panel.querySelector('nav a[href]');
        if (firstLink) firstLink.focus();
      }

      if (window.innerWidth < 768) panel.setAttribute('aria-hidden', 'true');
      trigger.addEventListener('click', function (event) {
        event.preventDefault();
        if (panel.classList.contains('is-open')) closeDrawer(false);
        else openDrawer();
      });
      panel.addEventListener('click', function (event) {
        if (event.target === panel) closeDrawer(true);
      });
      panel.querySelectorAll('nav a[href]').forEach(function (link) {
        link.addEventListener('click', function () { closeDrawer(false); });
      });
      document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && panel.classList.contains('is-open')) closeDrawer(true);
      });
    });

    window.addEventListener('resize', function () {
      if (window.innerWidth >= 768) {
        drawers.forEach(function (toggle) { toggle.checked = false; });
        studentShells.forEach(function (shell) {
          var panel = shell.querySelector('aside');
          if (!panel) return;
          panel.classList.remove('is-open');
          panel.removeAttribute('aria-hidden');
          document.documentElement.classList.remove('mobile-drawer-open');
          var trigger = shell.querySelector('header button[aria-label="Menu Navigasi"]');
          if (trigger) trigger.setAttribute('aria-expanded', 'false');
        });
      } else {
        studentShells.forEach(function (shell) {
          var panel = shell.querySelector('aside');
          if (panel && !panel.classList.contains('is-open')) panel.setAttribute('aria-hidden', 'true');
        });
      }
    });
  });
})();
