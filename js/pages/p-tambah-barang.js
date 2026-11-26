/* p-tambah-barang — interaksi dari ekspor Google Stitch */
function updateConditionVisuals(radioInput) {
      document.querySelectorAll('.condition-card').forEach(card => {
        card.classList.remove('bg-surface', 'shadow-sm');
        card.classList.add('bg-surface-muted/50');
        const icon = card.querySelector('.radio-check-icon');
        if (icon) {
          icon.textContent = 'radio_button_unchecked';
          icon.classList.remove('text-primary-container');
          icon.classList.add('text-text-muted', 'opacity-30');
        }
      });

      const parentCard = radioInput.closest('.condition-card');
      if (parentCard) {
        parentCard.classList.remove('bg-surface-muted/50');
        parentCard.classList.add('bg-surface', 'shadow-sm');
        const icon = parentCard.querySelector('.radio-check-icon');
        if (icon) {
          icon.textContent = 'check_circle';
          icon.classList.add('text-primary-container');
          icon.classList.remove('text-text-muted', 'opacity-30');
        }
      }
    }

    function generateQuickCode() {
      const jenis = document.getElementById('jenis-fasilitas').value || 'UNIT';
      const lokasi = document.getElementById('lokasi-penempatan').value || 'LOC';
      const randomNum = Math.floor(10 + Math.random() * 90);
      const codeInput = document.getElementById('kode-inventaris');
      codeInput.value = jenis + '-' + lokasi.replace(/-/g, '') + '-' + randomNum;
      codeInput.focus();
    }

    function showSuccessToast() {
      const toast = document.createElement('div');
      toast.className = 'fixed bottom-6 right-6 bg-primary text-on-primary px-5 py-3 rounded-xl shadow-xl flex items-center gap-3 z-50 animate-bounce';
      toast.innerHTML = '<span class="material-symbols-outlined text-[20px]">task_alt</span><div class="flex flex-col"><span class="font-label-md text-label-md">Barang Berhasil Didaftarkan</span><span class="font-caption text-caption text-on-primary/80">Data telah masuk ke katalog inventaris kampus.</span></div>';
      document.body.appendChild(toast);
      setTimeout(() => {
        toast.remove();
      }, 4000);
    }

function m_updateKondisiView(val) {
    const badge = document.getElementById('m-kondisi-badge');
    if (val === 'baik') {
      badge.textContent = 'Siap Pakai';
      badge.className = 'font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-status-completed-bg text-status-completed-text';
    } else if (val === 'perawatan') {
      badge.textContent = 'Butuh Servis';
      badge.className = 'font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-status-waiting-bg text-status-waiting-text';
    } else {
      badge.textContent = 'Tidak Berfungsi';
      badge.className = 'font-label-sm text-label-sm px-2 py-0.5 rounded-full bg-status-error-bg text-status-error-text';
    }
  }

  function m_handleSaveAnimation() {
    const btn = document.getElementById('m-btn-simpan');
    const text = document.getElementById('m-simpan-text');
    const icon = document.getElementById('m-simpan-icon');
    const toast = document.getElementById('m-toast-success');

    btn.disabled = true;
    icon.textContent = 'progress_activity';
    icon.classList.add('animate-spin');
    text.textContent = 'Menyimpan Unit...';

    setTimeout(() => {
      icon.classList.remove('animate-spin');
      icon.textContent = 'check';
      text.textContent = 'Tersimpan!';
      btn.classList.remove('bg-primary');
      btn.classList.add('bg-status-completed-text');

      toast.classList.remove('translate-y-8', 'opacity-0', 'pointer-events-none');
      toast.classList.add('translate-y-0', 'opacity-100');

      setTimeout(() => {
        toast.classList.add('translate-y-8', 'opacity-0', 'pointer-events-none');
        toast.classList.remove('translate-y-0', 'opacity-100');
        
        btn.disabled = false;
        icon.textContent = 'save';
        text.textContent = 'Simpan Barang';
        btn.classList.add('bg-primary');
        btn.classList.remove('bg-status-completed-text');
      }, 2500);
    }, 700);
  }
