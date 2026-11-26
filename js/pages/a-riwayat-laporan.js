/* a-riwayat-laporan — interaksi dari ekspor Google Stitch */
(function () {
      const links = document.querySelectorAll('aside nav a[data-path]');
      links.forEach(link => {
        if (link.getAttribute('data-path') === 'riwayat-laporan') {
          link.className = 'flex items-center gap-space-sm px-space-md py-space-sm rounded-lg bg-primary-container text-surface font-body-strong text-body-strong shadow-sm transition-colors';
        } else {
          link.className = 'flex items-center gap-space-sm px-space-md py-space-sm rounded-lg text-on-surface-variant font-body-strong text-body-strong hover:bg-surface-muted hover:text-on-surface transition-colors';
        }
      });
    })();

function openDetailModal(code, item, time, oldStatus, newStatus, officer, notes) {
      const modal = document.getElementById('detailModal');
      const container = document.getElementById('modalContainer');
      
      document.getElementById('modalCode').innerText = code;
      document.getElementById('modalItem').innerText = item;
      document.getElementById('modalTime').innerText = time;
      document.getElementById('modalOfficer').innerText = officer;
      document.getElementById('modalNotes').innerText = notes;

      const oldBadge = document.getElementById('modalOldBadge');
      const newBadge = document.getElementById('modalNewBadge');
      
      oldBadge.innerText = oldStatus;
      newBadge.innerText = newStatus;

      function getBadgeStyle(status) {
        switch(status) {
          case 'Menunggu': return 'bg-status-waiting-bg text-status-waiting-text';
          case 'Diverifikasi': return 'bg-status-verified-bg text-status-verified-text';
          case 'Diproses': return 'bg-status-processing-bg text-status-processing-text';
          case 'Selesai': return 'bg-status-completed-bg text-status-completed-text';
          case 'Ditolak': return 'bg-status-error-bg text-status-error-text';
          default: return 'bg-surface-muted text-text-secondary';
        }
      }

      oldBadge.className = 'px-2.5 py-1 rounded text-caption font-semibold ' + getBadgeStyle(oldStatus);
      newBadge.className = 'px-2.5 py-1 rounded text-caption font-semibold ' + getBadgeStyle(newStatus);

      modal.classList.remove('hidden');
      setTimeout(() => {
        modal.classList.remove('opacity-0');
        container.classList.remove('scale-95');
        container.classList.add('scale-100');
      }, 10);
    }

    function closeDetailModal() {
      const modal = document.getElementById('detailModal');
      const container = document.getElementById('modalContainer');
      modal.classList.add('opacity-0');
      container.classList.remove('scale-100');
      container.classList.add('scale-95');
      setTimeout(() => {
        modal.classList.add('hidden');
      }, 200);
    }

    document.getElementById('detailModal').addEventListener('click', function (e) {
      if (e.target === this) {
        closeDetailModal();
      }
    });

    const exportBtn = document.getElementById('exportBtn');
    const toast = document.getElementById('toastNotification');
    const toastMsg = document.getElementById('toastMessage');

    exportBtn.addEventListener('click', function () {
      toastMsg.innerText = 'Log audit 524 entri diekspor ke audit_sarpras_2026.csv';
      toast.classList.remove('opacity-0', 'pointer-events-none');
      setTimeout(() => {
        toast.classList.add('opacity-0', 'pointer-events-none');
      }, 3500);
    });

    const searchInput = document.getElementById('searchAudit');
    const filterOld = document.getElementById('filterOldStatus');
    const filterNew = document.getElementById('filterNewStatus');
    const resetBtn = document.getElementById('resetFilters');

    function filterTable() {
      const query = searchInput.value.toLowerCase();
      const oldVal = filterOld.value;
      const newVal = filterNew.value;
      const rows = document.querySelectorAll('#auditTable tbody tr');

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const matchesQuery = query === '' || text.includes(query);
        const matchesOld = oldVal === '' || text.includes(oldVal.toLowerCase());
        const matchesNew = newVal === '' || text.includes(newVal.toLowerCase());

        if (matchesQuery && matchesOld && matchesNew) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    searchInput.addEventListener('input', filterTable);
    filterOld.addEventListener('change', filterTable);
    filterNew.addEventListener('change', filterTable);

    resetBtn.addEventListener('click', function () {
      searchInput.value = '';
      filterOld.value = '';
      filterNew.value = '';
      document.getElementById('filterDateRange').value = '7';
      filterTable();
    });
