/* p-dashboard — interaksi dari ekspor Google Stitch */
// Hubungkan tombol hamburger di shell header ke drawer menu
  (function m_initDashboardDrawer() {
    const hamburgerBtn = document.querySelector('header button[aria-label="Buka Menu Sidebar"]');
    const drawer = document.getElementById('m-drawer-menu');
    const drawerPanel = document.getElementById('m-drawer-panel');
    const drawerBackdrop = document.getElementById('m-drawer-backdrop');
    const closeBtn = document.getElementById('m-close-drawer');

    function m_openDrawer() {
      if (!drawer || !drawerPanel) return;
      drawer.classList.remove('pointer-events-none', 'opacity-0');
      drawer.classList.add('pointer-events-auto', 'opacity-100');
      drawerPanel.classList.remove('-translate-x-full');
      drawerPanel.classList.add('translate-x-0');
      drawer.setAttribute('aria-hidden', 'false');
    }

    function m_closeDrawer() {
      if (!drawer || !drawerPanel) return;
      drawerPanel.classList.remove('translate-x-0');
      drawerPanel.classList.add('-translate-x-full');
      drawer.classList.remove('opacity-100');
      drawer.classList.add('opacity-0');
      setTimeout(() => {
        drawer.classList.add('pointer-events-none');
        drawer.classList.remove('pointer-events-auto');
        drawer.setAttribute('aria-hidden', 'true');
      }, 300);
    }

    if (hamburgerBtn) {
      hamburgerBtn.addEventListener('click', m_openDrawer);
    }
    if (closeBtn) {
      closeBtn.addEventListener('click', m_closeDrawer);
    }
    if (drawerBackdrop) {
      drawerBackdrop.addEventListener('click', m_closeDrawer);
    }

    // Set Dashboard as active in bottom nav
    const navItems = document.querySelectorAll('nav[data-active-classes] a');
    navItems.forEach(item => {
      if (item.getAttribute('data-path') === 'dashboard') {
        item.classList.remove('text-text-muted');
        item.classList.add('text-primary', 'font-label-md');
      }
    });
  })();
