/* a-data-barang — interaksi dari ekspor Google Stitch */
(function activateSidebar() {
      const links = document.querySelectorAll('aside nav a');
      links.forEach(link => {
        if (link.getAttribute('data-path') === 'data-barang') {
          link.className = 'flex items-center gap-space-sm px-space-md py-space-sm rounded-lg bg-primary-container text-on-primary font-body-strong text-body-strong shadow-sm transition-colors';
          const icon = link.querySelector('.material-symbols-outlined');
          if (icon) icon.className = 'material-symbols-outlined text-[20px] text-on-primary';
        } else {
          link.classList.remove('bg-surface-muted', 'text-primary', 'bg-primary-container', 'text-on-primary');
        }
      });
      const breadcrumb = document.querySelector('header .text-text-secondary');
      if (breadcrumb) {
        breadcrumb.innerHTML = `
          <span class="font-label-md text-label-md text-text-muted">Portal Admin</span>
          <span class="material-symbols-outlined text-[16px] text-text-muted">chevron_right</span>
          <span class="font-body-strong text-body-strong text-on-surface">Data Barang</span>
        `;
      }
    })();

function triggerToast(message) {
      const toast = document.getElementById('toastNotification');
      const toastMsg = document.getElementById('toastMessage');
      if (!toast || !toastMsg) return;
      toastMsg.innerText = message;
      toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
      toast.classList.add('translate-y-0', 'opacity-100');
      setTimeout(() => {
        toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
        toast.classList.remove('translate-y-0', 'opacity-100');
      }, 3000);
    }

    const searchInput = document.getElementById('tableSearchInput');
    const categorySelect = document.getElementById('filterCategory');
    const locationSelect = document.getElementById('filterLocation');
    const conditionSelect = document.getElementById('filterCondition');
    const statusSelect = document.getElementById('filterStatus');
    const tableBody = document.getElementById('tableBody');
    const noResults = document.getElementById('noResultsNotice');

    function applyFilters() {
      const query = (searchInput.value || '').toLowerCase().trim();
      const cat = categorySelect.value;
      const loc = locationSelect.value;
      const cond = conditionSelect.value;
      const stat = statusSelect.value;

      const rows = tableBody.querySelectorAll('tr');
      let visibleCount = 0;

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const matchesQuery = !query || text.includes(query);
        const matchesCat = cat === 'all' || text.includes(cat.toLowerCase());
        const matchesLoc = loc === 'all' || text.includes(loc.toLowerCase());
        const matchesCond = cond === 'all' || text.includes(cond.toLowerCase());
        const matchesStat = stat === 'all' || text.includes(stat.toLowerCase());

        if (matchesQuery && matchesCat && matchesLoc && matchesCond && matchesStat) {
          row.style.display = '';
          visibleCount++;
        } else {
          row.style.display = 'none';
        }
      });

      if (visibleCount === 0) {
        noResults.classList.remove('hidden');
      } else {
        noResults.classList.add('hidden');
      }
    }

    function resetFilters() {
      searchInput.value = '';
      categorySelect.value = 'all';
      locationSelect.value = 'all';
      conditionSelect.value = 'all';
      statusSelect.value = 'all';
      applyFilters();
      triggerToast('Penyaring berhasil direset ke pengaturan awal.');
    }

    [searchInput, categorySelect, locationSelect, conditionSelect, statusSelect].forEach(el => {
      if (el) {
        el.addEventListener('input', applyFilters);
        el.addEventListener('change', applyFilters);
      }
    });
