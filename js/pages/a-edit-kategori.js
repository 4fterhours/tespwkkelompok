/* a-edit-kategori — interaksi dari ekspor Google Stitch */
function updateCharCount(textarea) {
      const currentLength = textarea.value.length;
      const maxLength = textarea.getAttribute('maxlength') || 250;
      const counterElement = document.getElementById('char-counter');
      if (counterElement) {
        counterElement.textContent = `${currentLength}/${maxLength} karakter`;
      }
    }

    function handleStatusChange(status) {
      const cardAktif = document.getElementById('card-status-aktif');
      const cardNonaktif = document.getElementById('card-status-nonaktif');
      const badgeStatus = document.getElementById('badge-status-kategori');

      if (status === 'aktif') {
        cardAktif.className = "relative flex items-start gap-3 p-4 rounded-xl border-2 border-secondary bg-surface-container-low/60 cursor-pointer transition-all hover:bg-surface-muted select-none";
        cardNonaktif.className = "relative flex items-start gap-3 p-4 rounded-xl border border-border bg-surface cursor-pointer transition-all hover:bg-surface-muted select-none";
        
        badgeStatus.className = "px-2.5 py-1 rounded-full bg-status-completed-bg text-status-completed-text border border-status-completed-border font-label-sm text-label-sm flex items-center gap-1.5";
        badgeStatus.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-completed-text"></span> Aktif';
      } else {
        cardAktif.className = "relative flex items-start gap-3 p-4 rounded-xl border border-border bg-surface cursor-pointer transition-all hover:bg-surface-muted select-none";
        cardNonaktif.className = "relative flex items-start gap-3 p-4 rounded-xl border-2 border-secondary bg-surface-container-low/60 cursor-pointer transition-all hover:bg-surface-muted select-none";
        
        badgeStatus.className = "px-2.5 py-1 rounded-full bg-status-error-bg text-status-error-text border border-status-error-border font-label-sm text-label-sm flex items-center gap-1.5";
        badgeStatus.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-error-text"></span> Nonaktif';
      }
    }

    function triggerDeactivateModal() {
      const radioNonaktif = document.querySelector('input[name="status_kategori"][value="nonaktif"]');
      if (radioNonaktif) {
        radioNonaktif.checked = true;
        handleStatusChange('nonaktif');
        showToast('Kategori beralih status ke Nonaktif. Tekan Simpan untuk menyetujui.', false);
      }
    }

    function handleFormSubmit() {
      const btn = document.getElementById('btn-simpan');
      const originalText = btn.innerHTML;
      btn.disabled = true;
      btn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span> Menyimpan...';

      setTimeout(() => {
        btn.disabled = false;
        btn.innerHTML = originalText;
        showToast('Perubahan kategori Sanitasi (#CAT-03) berhasil disimpan ke sistem.');
      }, 700);
    }

    function showToast(message, isSuccess = true) {
      const toast = document.getElementById('toast-notification');
      const toastText = document.getElementById('toast-text');
      const toastIcon = document.getElementById('toast-icon');

      if (toast && toastText && toastIcon) {
        toastText.textContent = message;
        toastIcon.textContent = isSuccess ? 'check_circle' : 'info';
        toastIcon.className = isSuccess ? 'material-symbols-outlined text-status-completed-text text-[20px]' : 'material-symbols-outlined text-status-waiting-text text-[20px]';

        toast.classList.remove('translate-y-20', 'opacity-0', 'pointer-events-none');
        toast.classList.add('translate-y-0', 'opacity-100');

        setTimeout(() => {
          toast.classList.remove('translate-y-0', 'opacity-100');
          toast.classList.add('translate-y-20', 'opacity-0', 'pointer-events-none');
        }, 3200);
      }
    }

function m_updateStatusCard(selected) {
    const activeLabel = document.getElementById('m-label-active');
    const inactiveLabel = document.getElementById('m-label-inactive');
    const indActive = document.getElementById('m-radio-indicator-active');
    const indInactive = document.getElementById('m-radio-indicator-inactive');

    if (selected === 'active') {
      activeLabel.classList.remove('opacity-70');
      inactiveLabel.classList.add('opacity-70');
      indActive.className = 'w-4 h-4 rounded-full bg-primary flex items-center justify-center';
      indActive.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-white"></span>';
      indInactive.className = 'w-4 h-4 rounded-full bg-surface-container-high flex items-center justify-center';
      indInactive.innerHTML = '';
    } else {
      inactiveLabel.classList.remove('opacity-70');
      activeLabel.classList.add('opacity-70');
      indInactive.className = 'w-4 h-4 rounded-full bg-primary flex items-center justify-center';
      indInactive.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-white"></span>';
      indActive.className = 'w-4 h-4 rounded-full bg-surface-container-high flex items-center justify-center';
      indActive.innerHTML = '';
    }
  }

  function m_toggleCategoryStatusModal() {
    const modal = document.getElementById('m-safety-modal');
    modal.classList.toggle('hidden');
  }

  function m_confirmDeactivation() {
    const inactiveRadio = document.querySelector('input[name="status"][value="inactive"]');
    if (inactiveRadio) {
      inactiveRadio.checked = true;
      m_updateStatusCard('inactive');
    }
    m_toggleCategoryStatusModal();
  }
