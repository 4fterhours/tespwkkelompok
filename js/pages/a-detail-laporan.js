/* a-detail-laporan — interaksi dari ekspor Google Stitch */
(function () {
      const navLinks = document.querySelectorAll('aside nav a');
      navLinks.forEach(link => {
        if (link.getAttribute('data-path') === 'daftar-laporan') {
          link.className = 'flex items-center gap-space-sm px-space-md py-space-sm bg-surface-muted text-primary font-bold rounded-lg shadow-sm transition-colors';
        } else {
          link.classList.remove('bg-surface-muted', 'text-primary', 'font-bold');
        }
      });
    })();
