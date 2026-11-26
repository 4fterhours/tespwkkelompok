/* a-lokasi-kampus — interaksi dari ekspor Google Stitch */
document.addEventListener('DOMContentLoaded', () => {
      // Toast / Notification helper
      const showToast = (message) => {
        let toast = document.getElementById('siperusak-toast');
        if (!toast) {
          toast = document.createElement('div');
          toast.id = 'siperusak-toast';
          toast.className = 'fixed bottom-6 right-6 z-50 bg-inverse-surface text-inverse-on-surface px-4 py-3 rounded-lg shadow-lg font-body-strong text-body-strong flex items-center gap-2 transition-all transform translate-y-2 opacity-0';
          document.body.appendChild(toast);
        }
        toast.innerHTML = `<span class="material-symbols-outlined text-[20px] text-secondary-fixed">info</span><span>${message}</span>`;
        toast.classList.remove('translate-y-2', 'opacity-0');
        setTimeout(() => {
          toast.classList.add('translate-y-2', 'opacity-0');
        }, 3000);
      };

      // Edit buttons trigger
      document.querySelectorAll('.edit-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const room = btn.getAttribute('data-room');
          const building = btn.getAttribute('data-building');
          showToast(`Membuka form penyuntingan: ${room} (${building})`);
        });
      });

      // Add Location Action
      const addBtn = document.getElementById('btn-add-location');
      if (addBtn) {
        addBtn.addEventListener('click', () => {
          showToast('Membuka modal Tambah Lokasi Baru');
        });
      }

      // Export action
      const exportBtn = document.getElementById('btn-export');
      if (exportBtn) {
        exportBtn.addEventListener('click', () => {
          showToast('Mengunduh master data lokasi (Format: XLSX)...');
        });
      }

      // Refresh action
      const refreshBtn = document.getElementById('btn-refresh');
      if (refreshBtn) {
        refreshBtn.addEventListener('click', () => {
          refreshBtn.querySelector('span').classList.add('animate-spin');
          setTimeout(() => {
            refreshBtn.querySelector('span').classList.remove('animate-spin');
            showToast('Data lokasi berhasil disinkronisasi ulang');
          }, 600);
        });
      }

      // Dynamic search filtering mock
      const searchInput = document.getElementById('location-search');
      if (searchInput) {
        searchInput.addEventListener('input', (e) => {
          const term = e.target.value.toLowerCase();
          const rows = document.querySelectorAll('#location-table tbody tr');
          rows.forEach(row => {
            const text = row.innerText.toLowerCase();
            row.style.display = text.includes(term) ? '' : 'none';
          });
        });
      }
    });

// Simple interactive filter pill switcher
  document.querySelectorAll('.filter-pill').forEach(pill => {
    pill.addEventListener('click', () => {
      document.querySelectorAll('.filter-pill').forEach(btn => {
        btn.classList.remove('bg-primary', 'text-on-primary');
        btn.classList.add('bg-surface', 'text-text-secondary');
        const badge = btn.querySelector('span:last-child');
        if (badge) {
          badge.classList.remove('bg-white/20', 'text-on-primary');
          badge.classList.add('bg-surface-muted', 'text-text-secondary');
        }
      });
      pill.classList.remove('bg-surface', 'text-text-secondary');
      pill.classList.add('bg-primary', 'text-on-primary');
      const activeBadge = pill.querySelector('span:last-child');
      if (activeBadge) {
        activeBadge.classList.remove('bg-surface-muted', 'text-text-secondary');
        activeBadge.classList.add('bg-white/20', 'text-on-primary');
      }
    });
  });
