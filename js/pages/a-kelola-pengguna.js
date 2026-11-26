/* a-kelola-pengguna — interaksi dari ekspor Google Stitch */
function openDeactivateModal(name, identifier, role) {
      const modal = document.getElementById('deactivateModalOverlay');
      const nameElem = document.getElementById('modalUserName');
      const idElem = document.getElementById('modalUserIdentifier');
      
      if (nameElem && idElem) {
        nameElem.textContent = name;
        idElem.textContent = (role === 'Petugas' ? 'NIP: ' : 'NIM: ') + identifier + ' - ' + role;
      }
      
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    }

    function closeDeactivateModal() {
      const modal = document.getElementById('deactivateModalOverlay');
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }

    function confirmDeactivation() {
      const name = document.getElementById('modalUserName').textContent;
      closeDeactivateModal();
      
      // Temporary toast-like feedback
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-6 right-6 bg-status-completed-bg text-status-completed-text px-space-md py-space-sm rounded-lg shadow-xl z-50 flex items-center gap-2 text-body-strong animate-in fade-in slide-in-from-bottom-4';
      toast.innerHTML = '<span class="material-symbols-outlined text-[20px]">check_circle</span><span>Akun ' + name + ' berhasil dinonaktifkan.</span>';
      document.body.appendChild(toast);
      
      setTimeout(() => {
        toast.remove();
      }, 3500);
    }

    // Search filter micro-interaction
    document.getElementById('userSearchInput')?.addEventListener('input', function(e) {
      const term = e.target.value.toLowerCase();
      const rows = document.querySelectorAll('tbody tr');
      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
      });
    });

    // Close modal on Escape
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeDeactivateModal();
      }
    });

function m_openDeactivateModal(name, id, role) {
      const sheet = document.getElementById('m-deactivate-sheet');
      const nameEl = document.getElementById('m-modal-user-name');
      const idEl = document.getElementById('m-modal-user-id');
      const roleEl = document.getElementById('m-modal-user-role');
      const avatarEl = document.getElementById('m-modal-user-avatar');

      nameEl.textContent = name;
      idEl.textContent = id;
      roleEl.textContent = role;
      
      // Initials for modal avatar
      const initials = name.split(' ').map(n => n[0]).slice(0, 2).join('');
      avatarEl.textContent = initials;

      sheet.classList.remove('pointer-events-none', 'opacity-0');
      sheet.classList.add('pointer-events-auto', 'opacity-100');
      
      const sheetCard = sheet.querySelector('.transform');
      sheetCard.classList.remove('translate-y-full');
      sheetCard.classList.add('translate-y-0');
    }

    function m_closeDeactivateModal() {
      const sheet = document.getElementById('m-deactivate-sheet');
      const sheetCard = sheet.querySelector('.transform');
      
      sheetCard.classList.add('translate-y-full');
      sheetCard.classList.remove('translate-y-0');

      setTimeout(() => {
        sheet.classList.add('pointer-events-none', 'opacity-0');
        sheet.classList.remove('pointer-events-auto', 'opacity-100');
      }, 200);
    }

    function m_confirmDeactivation() {
      m_closeDeactivateModal();
    }
