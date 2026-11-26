/* a-edit-pengguna — interaksi dari ekspor Google Stitch */
function confirmDeactivation() {
    if (confirm("Peringatan: Anda akan menonaktifkan akun Andi Pratama (#USR-2026-0042). Pengguna tidak akan dapat masuk ke sistem SIPERUSAK. Lanjutkan?")) {
      alert("Akun berhasil dinonaktifkan sementara.");
      // Optional toggle visual state
    }
  }

let isUserActive = true;

  function m_updateRoleVisual(role) {
    const roles = ['mahasiswa', 'dosen', 'tendik'];
    roles.forEach(r => {
      const label = document.getElementById('roleLabel-' + r);
      const iconCheck = document.getElementById('check-' + r);
      const iconContainer = label.querySelector('div');
      const textTitle = label.querySelector('span.font-label-sm');

      if (r === role) {
        label.classList.remove('bg-surface-muted', 'opacity-80');
        label.classList.add('bg-surface-container-low');
        iconContainer.classList.remove('bg-surface-container-high', 'text-text-secondary');
        iconContainer.classList.add('bg-primary-container', 'text-surface');
        textTitle.classList.remove('text-text-secondary');
        textTitle.classList.add('text-on-surface');
        iconCheck.classList.remove('text-transparent');
        iconCheck.classList.add('text-primary-container');
      } else {
        label.classList.add('bg-surface-muted', 'opacity-80');
        label.classList.remove('bg-surface-container-low');
        iconContainer.classList.add('bg-surface-container-high', 'text-text-secondary');
        iconContainer.classList.remove('bg-primary-container', 'text-surface');
        textTitle.classList.add('text-text-secondary');
        textTitle.classList.remove('text-on-surface');
        iconCheck.classList.add('text-transparent');
        iconCheck.classList.remove('text-primary-container');
      }
    });
  }

  function m_toggleAccountStatus(active) {
    isUserActive = active;
    const btnAktif = document.getElementById('m-btnStatusAktif');
    const btnNonaktif = document.getElementById('m-btnStatusNonaktif');

    if (active) {
      btnAktif.className = 'flex-1 py-2 px-3 rounded-md font-label-sm text-label-sm text-on-surface bg-surface shadow-sm flex items-center justify-center gap-1.5 transition-all';
      btnNonaktif.className = 'flex-1 py-2 px-3 rounded-md font-label-sm text-label-sm text-text-muted flex items-center justify-center gap-1.5 transition-all';
    } else {
      btnNonaktif.className = 'flex-1 py-2 px-3 rounded-md font-label-sm text-label-sm text-status-error-text bg-surface shadow-sm flex items-center justify-center gap-1.5 transition-all';
      btnAktif.className = 'flex-1 py-2 px-3 rounded-md font-label-sm text-label-sm text-text-muted flex items-center justify-center gap-1.5 transition-all';
    }
  }

  function m_confirmDeactivation() {
    m_toggleAccountStatus(false);
    m_triggerToast("Akun Andi Pratama telah disetel Nonaktif.");
  }

  function m_showFeedbackModal() {
    m_triggerToast("Profil pengguna berhasil diperbarui.");
  }

  function m_triggerToast(msg) {
    const toast = document.getElementById('m-toastFeedback');
    const msgEl = document.getElementById('m-toastMessage');
    msgEl.textContent = msg;
    toast.classList.remove('translate-y-32', 'opacity-0', 'pointer-events-none');
    toast.classList.add('translate-y-0', 'opacity-100');

    setTimeout(() => {
      m_hideToast();
    }, 3200);
  }

  function m_hideToast() {
    const toast = document.getElementById('m-toastFeedback');
    toast.classList.add('translate-y-32', 'opacity-0', 'pointer-events-none');
    toast.classList.remove('translate-y-0', 'opacity-100');
  }
