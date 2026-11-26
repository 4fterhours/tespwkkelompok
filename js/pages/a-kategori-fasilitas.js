/* a-kategori-fasilitas — interaksi dari ekspor Google Stitch */
function openDeactivateModal(name, code) {
      const modal = document.getElementById('modalNonaktifkan');
      const targetBadge = document.getElementById('targetKategoriBadge');
      if (modal && targetBadge) {
        targetBadge.textContent = 'Kategori: ' + name + ' (Kode: ' + code + ')';
        modal.classList.remove('hidden');
      }
    }

    function closeDeactivateModal() {
      const modal = document.getElementById('modalNonaktifkan');
      if (modal) {
        modal.classList.add('hidden');
      }
    }

    function confirmDeactivation() {
      closeDeactivateModal();
    }

(function() {
    // Interactive Tab Filtering & Real-time Search
    const searchInput = document.getElementById('m-categorySearch');
    const clearBtn = document.getElementById('m-clearSearch');
    const filterPills = document.querySelectorAll('.filter-btn');
    const cards = document.querySelectorAll('.category-card');
    const emptyState = document.getElementById('m-emptyCategoryState');
    const resetSearchBtn = document.getElementById('m-resetSearchBtn');

    let currentFilter = 'all';

    function m_applyFilters() {
      const m_query = (searchInput.value || '').toLowerCase().trim();
      let visibleCount = 0;

      cards.forEach(card => {
        const name = card.getAttribute('data-name') || '';
        const status = card.getAttribute('data-status') || '';

        const matchesStatus = currentFilter === 'all' || status === currentFilter;
        const matchesQuery = !m_query || name.includes(m_query);

        if (matchesStatus && matchesQuery) {
          card.classList.remove('hidden');
          visibleCount++;
        } else {
          card.classList.add('hidden');
        }
      });

      if (m_query.length > 0) {
        clearBtn.classList.remove('hidden');
      } else {
        clearBtn.classList.add('hidden');
      }

      if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        emptyState.classList.add('flex');
      } else {
        emptyState.classList.add('hidden');
        emptyState.classList.remove('flex');
      }
    }

    // Filter pill click listener
    filterPills.forEach(pill => {
      pill.addEventListener('click', () => {
        filterPills.forEach(p => {
          p.classList.remove('bg-primary-container', 'text-on-primary');
          p.classList.add('bg-surface', 'text-text-secondary');
          const countBadge = p.querySelector('span:last-child');
          if (countBadge) {
            countBadge.classList.remove('bg-surface-tint/60', 'text-on-primary');
            countBadge.classList.add('bg-surface-container', 'text-text-secondary');
          }
        });

        pill.classList.remove('bg-surface', 'text-text-secondary');
        pill.classList.add('bg-primary-container', 'text-on-primary');
        const activeBadge = pill.querySelector('span:last-child');
        if (activeBadge) {
          activeBadge.classList.remove('bg-surface-container', 'text-text-secondary');
          activeBadge.classList.add('bg-surface-tint/60', 'text-on-primary');
        }

        currentFilter = pill.getAttribute('data-filter');
        m_applyFilters();
      });
    });

    // Search m_query listener
    searchInput.addEventListener('input', m_applyFilters);

    clearBtn.addEventListener('click', () => {
      searchInput.value = '';
      m_applyFilters();
      searchInput.focus();
    });

    if (resetSearchBtn) {
      resetSearchBtn.addEventListener('click', () => {
        searchInput.value = '';
        currentFilter = 'all';
        filterPills[0].click();
      });
    }
  })();
