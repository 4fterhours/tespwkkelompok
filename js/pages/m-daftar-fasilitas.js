/* m-daftar-fasilitas — interaksi dari ekspor Google Stitch */
// Simple interactive filter mockup
  const searchInput = document.getElementById('searchInput');
  const categoryFilter = document.getElementById('categoryFilter');
  const locationFilter = document.getElementById('locationFilter');

  function filterTable() {
    const query = searchInput.value.toLowerCase();
    const category = categoryFilter.value.toLowerCase();
    const location = locationFilter.value.toLowerCase();
    const rows = document.querySelectorAll('tbody tr');

    rows.forEach(row => {
      const text = row.innerText.toLowerCase();
      const matchesSearch = !query || text.includes(query);
      const matchesCategory = !category || text.includes(category);
      const matchesLocation = !location || text.includes(location);

      if (matchesSearch && matchesCategory && matchesLocation) {
        row.style.display = '';
      } else {
        row.style.display = 'none';
      }
    });
  }

  if (searchInput && categoryFilter && locationFilter) {
    searchInput.addEventListener('input', filterTable);
    categoryFilter.addEventListener('change', filterTable);
    locationFilter.addEventListener('change', filterTable);
  }
