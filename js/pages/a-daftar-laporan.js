/* a-daftar-laporan — interaksi dari ekspor Google Stitch */
document.addEventListener("DOMContentLoaded", () => {
      const links = document.querySelectorAll('aside nav a');
      links.forEach(el => {
        if (el.getAttribute('data-path') === 'daftar-laporan') {
          el.className = "flex items-center gap-space-sm px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-body-strong text-body-strong shadow-sm transition-colors";
          const icon = el.querySelector('.material-symbols-outlined');
          if (icon) icon.className = "material-symbols-outlined text-[20px] text-on-primary";
        } else {
          el.className = "flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant font-body-strong text-body-strong hover:bg-surface-muted hover:text-on-surface transition-colors";
        }
      });
    });
