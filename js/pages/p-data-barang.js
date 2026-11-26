/* p-data-barang — interaksi dari ekspor Google Stitch */
// Simple client-side search and multi-filtering interaction
  (function initInventoryTable() {
    const searchInput = document.getElementById('searchInput');
    const filterJenis = document.getElementById('filterJenis');
    const filterKondisi = document.getElementById('filterKondisi');
    const filterStatus = document.getElementById('filterStatus');
    const resetBtn = document.getElementById('resetFilters');
    const tableBody = document.getElementById('tableBody');

    if (!tableBody) return;
    const rows = tableBody.querySelectorAll('tr');

    function filterRows() {
      const q = (searchInput?.value || '').toLowerCase().trim();
      const jenisVal = filterJenis?.value || '';
      const kondisiVal = filterKondisi?.value || '';
      const statusVal = filterStatus?.value || '';

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const rJenis = row.getAttribute('data-jenis') || '';
        const rKondisi = row.getAttribute('data-kondisi') || '';
        const rStatus = row.getAttribute('data-status') || '';

        const matchSearch = !q || text.includes(q);
        const matchJenis = !jenisVal || rJenis === jenisVal;
        const matchKondisi = !kondisiVal || rKondisi === kondisiVal;
        const matchStatus = !statusVal || rStatus === statusVal;

        if (matchSearch && matchJenis && matchKondisi && matchStatus) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    searchInput?.addEventListener('input', filterRows);
    filterJenis?.addEventListener('change', filterRows);
    filterKondisi?.addEventListener('change', filterRows);
    filterStatus?.addEventListener('change', filterRows);

    resetBtn?.addEventListener('click', () => {
      if (searchInput) searchInput.value = '';
      if (filterJenis) filterJenis.value = '';
      if (filterKondisi) filterKondisi.value = '';
      if (filterStatus) filterStatus.value = '';
      filterRows();
    });
  })();
