/* a-tambah-pengguna — interaksi dari ekspor Google Stitch */
// Dynamic Realtime Preview Script
  const nameInput = document.getElementById('fullName');
  const idInput = document.getElementById('idNumber');
  const previewName = document.getElementById('previewName');
  const previewAvatar = document.getElementById('previewAvatar');
  const previewId = document.getElementById('previewId');
  const previewRoleBadge = document.getElementById('previewRoleBadge');
  const idBadge = document.getElementById('idBadge');
  const idHelper = document.getElementById('idHelper');

  if (nameInput) {
    nameInput.addEventListener('input', function() {
      const val = this.value.trim();
      previewName.textContent = val || 'Nama Belum Diisi';
      if (val) {
        previewAvatar.textContent = val.charAt(0).toUpperCase();
      } else {
        previewAvatar.textContent = '?';
      }
    });
  }

  if (idInput) {
    idInput.addEventListener('input', function() {
      const val = this.value.trim();
      previewId.textContent = val ? 'ID: ' + val : 'NIM / NIP: -';
    });
  }

  function validateIdNumber(el) {
    const val = el.value.replace(/\D/g, '');
    el.value = val;
    
    if (val.length === 9) {
      idBadge.classList.remove('hidden');
      idBadge.textContent = 'Format NIM Mahasiswa';
      idBadge.className = 'absolute right-3 top-2.5 px-1.5 py-0.5 rounded text-[10px] font-bold tracking-wider uppercase bg-status-verified-bg text-status-verified-text';
      idHelper.textContent = 'Valid 9-digit format untuk Nomor Induk Mahasiswa.';
    } else if (val.length === 18) {
      idBadge.classList.remove('hidden');
      idBadge.textContent = 'Format NIP Petugas';
      idBadge.className = 'absolute right-3 top-2.5 px-1.5 py-0.5 rounded text-[10px] font-bold tracking-wider uppercase bg-status-waiting-bg text-status-waiting-text';
      idHelper.textContent = 'Valid 18-digit format untuk Nomor Induk Pegawai.';
    } else {
      if (val.length > 0) {
        idBadge.classList.remove('hidden');
        idBadge.textContent = val.length + ' Digit';
        idBadge.className = 'absolute right-3 top-2.5 px-1.5 py-0.5 rounded text-[10px] font-bold tracking-wider uppercase bg-surface-muted text-text-secondary';
        idHelper.textContent = 'NIM harus 9 digit, atau NIP harus 18 digit.';
      } else {
        idBadge.classList.add('hidden');
        idHelper.textContent = 'Identitas numerik tunggal untuk sinkronisasi pangkalan data induk.';
      }
    }
  }

  function updateRoleCapabilities(role) {
    if (role === 'mahasiswa') {
      previewRoleBadge.textContent = 'Mahasiswa';
      previewRoleBadge.className = 'font-label-sm text-label-sm text-status-verified-text font-bold';
    } else {
      previewRoleBadge.textContent = 'Petugas Sarpras';
      previewRoleBadge.className = 'font-label-sm text-label-sm text-status-waiting-text font-bold';
    }
  }

  function handleFormSubmit() {
    const toast = document.getElementById('toastSuccess');
    if (toast) {
      toast.classList.remove('opacity-0', 'translate-y-12', 'pointer-events-none');
      toast.classList.add('opacity-100', 'translate-y-0');

      setTimeout(() => {
        closeToast();
      }, 4500);
    }
  }

  function closeToast() {
    const toast = document.getElementById('toastSuccess');
    if (toast) {
      toast.classList.add('opacity-0', 'translate-y-12', 'pointer-events-none');
      toast.classList.remove('opacity-100', 'translate-y-0');
    }
  }

function m_selectRole(role) {
    const studentCard = document.getElementById('m-roleCardStudent');
    const staffCard = document.getElementById('m-roleCardStaff');
    const studentRadio = document.getElementById('m-roleRadioStudent');
    const staffRadio = document.getElementById('m-roleRadioStaff');
    const identifierLabel = document.getElementById('m-identifierLabel');

    if (role === 'mahasiswa') {
      studentCard.className = 'role-card flex items-start gap-3 p-3 rounded-xl bg-status-waiting-bg/40 border-2 border-primary cursor-pointer transition-all active:scale-[0.99]';
      staffCard.className = 'role-card flex items-start gap-3 p-3 rounded-xl bg-surface-container-lowest border border-border cursor-pointer transition-all active:scale-[0.99]';
      
      studentRadio.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center flex-shrink-0 mt-0.5 bg-surface';
      studentRadio.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-primary block"></span>';

      staffRadio.className = 'w-5 h-5 rounded-full border border-outline flex items-center justify-center flex-shrink-0 mt-0.5 bg-surface';
      staffRadio.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-transparent block"></span>';

      identifierLabel.textContent = 'NIM (Nomor Induk Mahasiswa)';
    } else {
      staffCard.className = 'role-card flex items-start gap-3 p-3 rounded-xl bg-status-processing-bg/50 border-2 border-primary cursor-pointer transition-all active:scale-[0.99]';
      studentCard.className = 'role-card flex items-start gap-3 p-3 rounded-xl bg-surface-container-lowest border border-border cursor-pointer transition-all active:scale-[0.99]';

      staffRadio.className = 'w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center flex-shrink-0 mt-0.5 bg-surface';
      staffRadio.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-primary block"></span>';

      studentRadio.className = 'w-5 h-5 rounded-full border border-outline flex items-center justify-center flex-shrink-0 mt-0.5 bg-surface';
      studentRadio.innerHTML = '<span class="w-2.5 h-2.5 rounded-full bg-transparent block"></span>';

      identifierLabel.textContent = 'NIP (Nomor Induk Pegawai)';
    }
  }

  function m_setStatus(status) {
    const activeBtn = document.getElementById('m-statusActiveBtn');
    const inactiveBtn = document.getElementById('m-statusInactiveBtn');
    const statusInput = document.getElementById('m-accountStatus');

    statusInput.value = status;

    if (status === 'aktif') {
      activeBtn.className = 'h-9 rounded-md flex items-center justify-center gap-1.5 font-label-sm text-label-sm transition-all bg-surface text-primary shadow-sm font-semibold';
      inactiveBtn.className = 'h-9 rounded-md flex items-center justify-center gap-1.5 font-label-sm text-label-sm transition-all text-text-muted hover:text-on-surface';
    } else {
      inactiveBtn.className = 'h-9 rounded-md flex items-center justify-center gap-1.5 font-label-sm text-label-sm transition-all bg-surface text-error shadow-sm font-semibold';
      activeBtn.className = 'h-9 rounded-md flex items-center justify-center gap-1.5 font-label-sm text-label-sm transition-all text-text-muted hover:text-on-surface';
    }
  }

  function m_handleSubmit() {
    const saveBtn = document.getElementById('m-saveButton');
    const toast = document.getElementById('m-toastNotification');

    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Memproses Data...</span>';

    setTimeout(() => {
      saveBtn.disabled = false;
      saveBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>Tersimpan!</span>';
      
      toast.classList.remove('translate-y-24', 'opacity-0');
      toast.classList.add('translate-y-0', 'opacity-100');

      setTimeout(() => {
        toast.classList.remove('translate-y-0', 'opacity-100');
        toast.classList.add('translate-y-24', 'opacity-0');
        setTimeout(() => {
          history.back();
        }, 300);
      }, 1500);
    }, 750);
  }
