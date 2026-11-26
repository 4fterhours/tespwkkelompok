/* p-edit-barang — interaksi dari ekspor Google Stitch */
// Dynamic Segmented Choice update
  function m_updateCondition(condition, element) {
    const buttons = document.querySelectorAll('.condition-btn');
    const badge = document.getElementById('m-condition-tag');
    
    buttons.forEach(btn => {
      btn.className = 'condition-btn py-2 px-1 rounded-lg flex flex-col items-center justify-center gap-1 transition-all active:scale-95 text-text-muted hover:text-on-surface';
      const icon = btn.querySelector('.material-symbols-outlined');
      if (icon) icon.style.fontVariationSettings = "'FILL' 0";
    });

    const activeIcon = element.querySelector('.material-symbols-outlined');

    if (condition === 'Baik') {
      element.className = 'condition-btn py-2 px-1 rounded-lg flex flex-col items-center justify-center gap-1 transition-all active:scale-95 bg-status-completed-bg text-status-completed-text shadow-sm font-semibold';
      if (activeIcon) activeIcon.style.fontVariationSettings = "'FILL' 1";
      badge.className = 'px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-completed-bg text-status-completed-text';
      badge.textContent = 'Baik';
    } else if (condition === 'Perlu Perawatan') {
      element.className = 'condition-btn py-2 px-1 rounded-lg flex flex-col items-center justify-center gap-1 transition-all active:scale-95 bg-status-waiting-bg text-status-waiting-text shadow-sm font-semibold';
      if (activeIcon) activeIcon.style.fontVariationSettings = "'FILL' 1";
      badge.className = 'px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text';
      badge.textContent = 'Perawatan';
    } else {
      element.className = 'condition-btn py-2 px-1 rounded-lg flex flex-col items-center justify-center gap-1 transition-all active:scale-95 bg-status-error-bg text-status-error-text shadow-sm font-semibold';
      if (activeIcon) activeIcon.style.fontVariationSettings = "'FILL' 1";
      badge.className = 'px-2 py-0.5 rounded-full font-label-sm text-label-sm bg-status-error-bg text-status-error-text';
      badge.textContent = 'Rusak';
    }
  }

  // Active / Inactive Toggle Switch
  let isActive = true;
  function m_toggleActiveStatus() {
    isActive = !isActive;
    const toggle = document.getElementById('m-active-toggle');
    const knob = document.getElementById('m-active-toggle-knob');
    const subtext = document.getElementById('m-status-subtext');

    if (isActive) {
      toggle.className = 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-primary-container transition-colors duration-200 ease-in-out focus:outline-none';
      knob.className = 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-surface shadow-sm ring-0 transition duration-200 ease-in-out translate-x-5.5 mt-0.5';
      subtext.textContent = 'Aset terdaftar dan aktif digunakan';
      toggle.setAttribute('aria-checked', 'true');
    } else {
      toggle.className = 'relative inline-flex h-6 w-11 shrink-0 cursor-pointer rounded-full bg-surface-container-highest transition-colors duration-200 ease-in-out focus:outline-none';
      knob.className = 'pointer-events-none inline-block h-5 w-5 transform rounded-full bg-surface shadow-sm ring-0 transition duration-200 ease-in-out translate-x-0.5 mt-0.5';
      subtext.textContent = 'Unit dinonaktifkan sementara';
      toggle.setAttribute('aria-checked', 'false');
    }
  }

  // Micro interaction for Save Feedback
  function m_triggerSaveAnimation() {
    const btn = document.getElementById('m-save-btn');
    const toast = document.getElementById('m-save-toast');
    const originalText = btn.innerHTML;

    btn.disabled = true;
    btn.innerHTML = `
      <span class="animate-spin material-symbols-outlined text-[18px]">progress_activity</span>
      <span>Menyimpan...</span>
    `;

    setTimeout(() => {
      btn.disabled = false;
      btn.innerHTML = originalText;
      toast.classList.remove('hidden');
      setTimeout(() => {
        toast.classList.add('hidden');
      }, 4000);
    }, 700);
  }
