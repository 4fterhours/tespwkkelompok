/* a-tambah-kategori — interaksi dari ekspor Google Stitch */
(function initKategoriForm() {
    const inputNama = document.getElementById('input-nama-kategori');
    const inputDeskripsi = document.getElementById('input-deskripsi');
    const counterNama = document.getElementById('counter-nama');
    const counterDeskripsi = document.getElementById('counter-deskripsi');
    const iconNamaSuccess = document.getElementById('icon-nama-success');
    const badgeValidNama = document.getElementById('badge-valid-nama');
    
    // Live preview elements
    const previewNama = document.getElementById('preview-nama');
    const previewDeskripsi = document.getElementById('preview-deskripsi');
    const previewBadge = document.getElementById('preview-badge');
    
    // Radio buttons & styling wrappers
    const optAktif = document.getElementById('opt-aktif');
    const optNonaktif = document.getElementById('opt-nonaktif');
    const labelOptAktif = document.getElementById('label-opt-aktif');
    const labelOptNonaktif = document.getElementById('label-opt-nonaktif');
    const dotAktif = document.getElementById('dot-aktif');
    const dotNonaktif = document.getElementById('dot-nonaktif');

    // Action buttons
    const btnBatal = document.getElementById('btn-batal');
    const btnBackHeader = document.getElementById('btn-back-header');
    const kategoriForm = document.getElementById('kategori-form');
    const toast = document.getElementById('toast-notification');
    const toastMessage = document.getElementById('toast-message');

    // 1. Live Typing on Nama Kategori
    if (inputNama) {
      inputNama.addEventListener('input', (e) => {
        const val = e.target.value;
        counterNama.textContent = `${val.length}/60`;

        if (val.trim().length > 0) {
          previewNama.textContent = val;
          previewNama.classList.remove('italic', 'text-text-muted');
          iconNamaSuccess.classList.remove('hidden');
          badgeValidNama.classList.remove('hidden');
          badgeValidNama.classList.add('flex');
        } else {
          previewNama.textContent = 'Nama Belum Diisi';
          previewNama.classList.add('italic', 'text-text-muted');
          iconNamaSuccess.classList.add('hidden');
          badgeValidNama.classList.add('hidden');
          badgeValidNama.classList.remove('flex');
        }
      });
    }

    // 2. Live Typing on Deskripsi Kategori
    if (inputDeskripsi) {
      inputDeskripsi.addEventListener('input', (e) => {
        const val = e.target.value;
        counterDeskripsi.textContent = `${val.length}/250`;

        if (val.trim().length > 0) {
          previewDeskripsi.textContent = val;
          previewDeskripsi.classList.remove('italic');
        } else {
          previewDeskripsi.textContent = 'Deskripsi kategori fasilitas akan tampil di sini saat Anda mulai mengetik formulir...';
          previewDeskripsi.classList.add('italic');
        }
      });
    }

    // 3. Status Radio Toggle Handler
    function updateRadioVisuals() {
      if (optAktif.checked) {
        // Aktif selected styling
        labelOptAktif.className = 'relative flex flex-col p-4 rounded-xl cursor-pointer transition-all bg-surface-container-low shadow-sm';
        dotAktif.className = 'w-4 h-4 rounded-full bg-primary flex items-center justify-center';
        dotAktif.querySelector('div').classList.remove('hidden');

        // Nonaktif deselected
        labelOptNonaktif.className = 'relative flex flex-col p-4 rounded-xl cursor-pointer transition-all bg-surface hover:bg-surface-muted/60 shadow-sm';
        dotNonaktif.className = 'w-4 h-4 rounded-full bg-surface-container-highest flex items-center justify-center';
        dotNonaktif.querySelector('div').classList.add('hidden');

        // Live badge
        previewBadge.textContent = 'Aktif';
        previewBadge.className = 'px-2.5 py-0.5 rounded-full bg-status-completed-bg text-status-completed-text font-label-sm text-label-sm shrink-0';
      } else {
        // Nonaktif selected styling
        labelOptNonaktif.className = 'relative flex flex-col p-4 rounded-xl cursor-pointer transition-all bg-surface-container-low shadow-sm';
        dotNonaktif.className = 'w-4 h-4 rounded-full bg-primary flex items-center justify-center';
        dotNonaktif.querySelector('div').classList.remove('hidden');

        // Aktif deselected
        labelOptAktif.className = 'relative flex flex-col p-4 rounded-xl cursor-pointer transition-all bg-surface hover:bg-surface-muted/60 shadow-sm';
        dotAktif.className = 'w-4 h-4 rounded-full bg-surface-container-highest flex items-center justify-center';
        dotAktif.querySelector('div').classList.add('hidden');

        // Live badge
        previewBadge.textContent = 'Nonaktif';
        previewBadge.className = 'px-2.5 py-0.5 rounded-full bg-status-waiting-bg text-status-waiting-text font-label-sm text-label-sm shrink-0';
      }
    }

    if (optAktif && optNonaktif) {
      optAktif.addEventListener('change', updateRadioVisuals);
      optNonaktif.addEventListener('change', updateRadioVisuals);
    }

    // 4. Toast notification helper
    function showToast(msg) {
      if (!toast) return;
      toastMessage.textContent = msg;
      toast.classList.remove('hidden', 'translate-y-4', 'opacity-0');
      toast.classList.add('flex', 'translate-y-0', 'opacity-100');

      setTimeout(() => {
        toast.classList.add('translate-y-4', 'opacity-0');
        setTimeout(() => {
          toast.classList.remove('flex');
          toast.classList.add('hidden');
        }, 300);
      }, 3500);
    }

    // 5. Submit Handler with validation
    if (kategoriForm) {
      kategoriForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const namaVal = inputNama.value.trim();
        const deskripsiVal = inputDeskripsi.value.trim();

        if (!namaVal) {
          inputNama.focus();
          showToast('Harap lengkapi nama kategori fasilitas.');
          return;
        }

        if (!deskripsiVal) {
          inputDeskripsi.focus();
          showToast('Harap masukkan deskripsi kategori.');
          return;
        }

        // Simulate save
        const statusVal = optAktif.checked ? 'Aktif' : 'Nonaktif';
        showToast(`Kategori "${namaVal}" [${statusVal}] berhasil didaftarkan ke SIPERUSAK.`);
        
        // Reset after simulated save
        setTimeout(() => {
          inputNama.value = '';
          inputDeskripsi.value = '';
          optAktif.checked = true;
          updateRadioVisuals();
          counterNama.textContent = '0/60';
          counterDeskripsi.textContent = '0/250';
          previewNama.textContent = 'Nama Belum Diisi';
          previewDeskripsi.textContent = 'Deskripsi kategori fasilitas akan tampil di sini saat Anda mulai mengetik formulir...';
          iconNamaSuccess.classList.add('hidden');
          badgeValidNama.classList.add('hidden');
          badgeValidNama.classList.remove('flex');
        }, 1200);
      });
    }

    // 6. Navigation Buttons
    const handleBack = () => {
      showToast('Kembali ke katalog kategori fasilitas...');
    };

    if (btnBatal) btnBatal.addEventListener('click', handleBack);
    if (btnBackHeader) btnBackHeader.addEventListener('click', handleBack);
  })();

function m_updateCounter(el) {
      const counter = document.getElementById('m-charCounter');
      counter.innerText = el.value.length + ' / 200';
    }

    function m_handleNameValidation(input) {
      const icon = document.getElementById('m-nameValidIcon');
      const hint = document.getElementById('m-validationHint');
      const preview = document.getElementById('m-previewCategoryName');
      const val = input.value.trim();

      if (val.length >= 3) {
        icon.classList.remove('opacity-0');
        icon.classList.add('opacity-100');
        icon.innerText = 'check_circle';
        icon.className = 'material-symbols-outlined absolute right-3 text-[20px] text-status-completed-text transition-opacity opacity-100';
        hint.style.display = 'flex';
        preview.innerText = val.length > 20 ? val.substring(0, 18) + '...' : val;
      } else {
        icon.classList.remove('opacity-0');
        icon.classList.add('opacity-100');
        icon.innerText = 'error';
        icon.className = 'material-symbols-outlined absolute right-3 text-[20px] text-error transition-opacity opacity-100';
        hint.style.display = 'none';
        preview.innerText = 'Menunggu input...';
      }
    }

    function m_setPreset(name) {
      const input = document.getElementById('m-categoryName');
      input.value = name;
      m_handleNameValidation(input);
      input.focus();
    }

    let currentStatus = 'active';
    function m_selectStatus(status) {
      currentStatus = status;
      const activeBtn = document.getElementById('m-statusActiveBtn');
      const inactiveBtn = document.getElementById('m-statusInactiveBtn');

      if (status === 'active') {
        activeBtn.className = 'h-11 flex items-center justify-center gap-2 rounded-lg bg-surface text-primary shadow-sm font-label-md text-label-md transition-all';
        inactiveBtn.className = 'h-11 flex items-center justify-center gap-2 rounded-lg bg-transparent text-text-muted font-label-md text-label-md hover:text-on-surface transition-all';
      } else {
        inactiveBtn.className = 'h-11 flex items-center justify-center gap-2 rounded-lg bg-surface text-error font-label-md text-label-md shadow-sm transition-all';
        activeBtn.className = 'h-11 flex items-center justify-center gap-2 rounded-lg bg-transparent text-text-muted font-label-md text-label-md hover:text-on-surface transition-all';
      }
    }

    function m_triggerSaveAnimation() {
      const btn = document.getElementById('m-btnSave');
      const text = document.getElementById('m-btnSaveText');
      
      btn.disabled = true;
      btn.classList.add('opacity-90');
      text.innerText = 'Menyimpan...';

      setTimeout(() => {
        text.innerText = 'Tersimpan!';
        btn.classList.remove('bg-primary');
        btn.classList.add('bg-status-completed-text');
        
        setTimeout(() => {
          window.history.back();
        }, 800);
      }, 700);
    }
