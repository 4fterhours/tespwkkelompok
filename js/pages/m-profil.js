/* m-profil — interaksi dari ekspor Google Stitch */
(function () {
    // Dynamic navigation sync for Sidebar state if mounted in App Shell
    const activeSidebarLink = document.querySelector('aside nav a[data-path="profil"]');
    if (activeSidebarLink) {
      document.querySelectorAll('aside nav a').forEach(el => {
        el.classList.remove('bg-[#F1EAE3]', 'text-[#76563D]', 'font-semibold', 'border-l-2', 'border-primary-container', 'pl-[10px]');
        el.classList.add('text-on-surface-variant');
      });
      activeSidebarLink.classList.remove('text-on-surface-variant');
      activeSidebarLink.classList.add('bg-[#F1EAE3]', 'text-[#76563D]', 'font-semibold', 'border-l-2', 'border-primary-container', 'pl-[10px]');
    }

    // Topbar breadcrumb verification
    const breadcrumbLast = document.querySelector('header span.text-on-surface');
    if (breadcrumbLast && breadcrumbLast.textContent !== 'Profil') {
      breadcrumbLast.textContent = 'Profil';
    }
  })();
