/* m-detail-laporan — interaksi dari ekspor Google Stitch */
(function() {
      // Ensure Riwayat Laporan link is selected in sidebar as requested
      const riwayatLink = document.querySelector('aside a[data-path="riwayat-laporan"]');
      if (riwayatLink) {
        document.querySelectorAll('aside nav a').forEach(a => {
          a.classList.remove('bg-[#F1EAE3]', 'text-[#76563D]', 'font-semibold', 'border-l-2', 'border-primary-container', 'pl-[10px]');
        });
        riwayatLink.classList.add('bg-[#F1EAE3]', 'text-[#76563D]', 'font-semibold', 'border-l-2', 'border-primary-container', 'pl-[10px]');
      }

      // Update header breadcrumb to include Detail Laporan
      const breadcrumb = document.querySelector('header .flex.items-center');
      if (breadcrumb && !breadcrumb.innerHTML.includes('Detail Laporan')) {
        const spanLaporan = breadcrumb.querySelector('.text-on-surface.font-body-strong');
        if (spanLaporan && spanLaporan.textContent.includes('Riwayat Laporan')) {
          spanLaporan.classList.remove('text-on-surface', 'font-body-strong');
          spanLaporan.classList.add('text-text-secondary');
          const sep = document.createElement('span');
          sep.className = 'text-border';
          sep.textContent = '/';
          const current = document.createElement('span');
          current.className = 'text-on-surface font-body-strong text-body-strong truncate';
          current.textContent = 'Detail Laporan';
          breadcrumb.appendChild(sep);
          breadcrumb.appendChild(current);
        }
      }
    })();
