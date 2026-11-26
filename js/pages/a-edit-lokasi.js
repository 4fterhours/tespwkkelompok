/* a-edit-lokasi — interaksi dari ekspor Google Stitch */
function updateCharCount(textarea) {
      const currentLength = textarea.value.length;
      const maxLength = textarea.getAttribute('maxlength') || 250;
      const counterEl = document.getElementById('char-counter');
      if (counterEl) {
        counterEl.textContent = `${currentLength} / ${maxLength} karakter`;
      }
    }

    function handleSaveSuccess() {
      const toast = document.getElementById('save-toast');
      if (toast) {
        toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
        setTimeout(() => {
          toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
        }, 3500);
      }
    }

function m_selectFloor(floorName, btn) {
    document.querySelectorAll('.floor-btn').forEach(b => {
      b.classList.remove('active', 'bg-surface', 'shadow-sm', 'text-primary', 'font-bold');
      b.classList.add('text-text-secondary');
    });
    btn.classList.add('active', 'bg-surface', 'shadow-sm', 'text-primary', 'font-bold');
    btn.classList.remove('text-text-secondary');
    document.getElementById('m-selected-floor').value = floorName;
  }

  function m_updateCharCount(textarea) {
    const counter = document.getElementById('m-char-counter');
    if (counter) {
      counter.innerText = `${textarea.value.length}/250`;
    }
  }

  function m_handleSaveSuccess() {
    const btn = document.getElementById('m-btn-save');
    const toast = document.getElementById('m-save-toast');
    
    // Quick micro-interaction feedback
    btn.innerHTML = `<span class="material-symbols-outlined text-[18px] animate-spin">progress_activity</span><span>Menyimpan...</span>`;
    btn.disabled = true;

    setTimeout(() => {
      btn.innerHTML = `<span class="material-symbols-outlined text-[18px]">check</span><span>Tersimpan</span>`;
      btn.classList.remove('bg-primary-container');
      btn.classList.add('bg-status-completed-text');

      if (toast) {
        toast.classList.remove('translate-y-24', 'opacity-0');
        toast.classList.add('translate-y-0', 'opacity-100');
        setTimeout(() => {
          toast.classList.add('translate-y-24', 'opacity-0');
          toast.classList.remove('translate-y-0', 'opacity-100');
          btn.innerHTML = `<span class="material-symbols-outlined text-[18px]">save</span><span>Simpan Perubahan</span>`;
          btn.classList.add('bg-primary-container');
          btn.classList.remove('bg-status-completed-text');
          btn.disabled = false;
        }, 2200);
      }
    }, 600);
  }
