/* a-tambah-lokasi — interaksi dari ekspor Google Stitch */
(function () {
    const inputGedung = document.getElementById('input-gedung');
    const selectLantai = document.getElementById('select-lantai');
    const inputRuangan = document.getElementById('input-ruangan');
    const inputKeterangan = document.getElementById('input-keterangan');

    const previewGedung = document.getElementById('preview-gedung');
    const previewRuangan = document.getElementById('preview-ruangan');
    const previewLantai = document.getElementById('preview-lantai');
    const previewKeteranganWrapper = document.getElementById('preview-keterangan-wrapper');
    const previewKeterangan = document.getElementById('preview-keterangan');

    const badgeGedung = document.getElementById('badge-gedung-verified');
    const charRuangan = document.getElementById('char-count-ruangan');
    const charKeterangan = document.getElementById('char-count-keterangan');

    if (inputGedung) {
      inputGedung.addEventListener('input', function (e) {
        const val = e.target.value.trim();
        if (val.length > 2) {
          previewGedung.textContent = val;
          badgeGedung.classList.remove('hidden');
          badgeGedung.classList.add('inline-flex');
        } else {
          previewGedung.textContent = 'Nama Gedung Belum Diisi';
          badgeGedung.classList.add('hidden');
          badgeGedung.classList.remove('inline-flex');
        }
      });
    }

    if (selectLantai) {
      selectLantai.addEventListener('change', function (e) {
        const val = e.target.value;
        previewLantai.textContent = val ? val : 'Lantai -';
      });
    }

    if (inputRuangan) {
      inputRuangan.addEventListener('input', function (e) {
        const val = e.target.value;
        charRuangan.textContent = val.length + '/60 karakter';
        previewRuangan.textContent = val.trim().length > 0 ? val.trim() : 'Ruangan belum ditentukan';
      });
    }

    if (inputKeterangan) {
      inputKeterangan.addEventListener('input', function (e) {
        const val = e.target.value;
        charKeterangan.textContent = val.length + '/250 karakter';
        if (val.trim().length > 0) {
          previewKeteranganWrapper.classList.remove('hidden');
          previewKeterangan.textContent = val.trim();
        } else {
          previewKeteranganWrapper.classList.add('hidden');
          previewKeterangan.textContent = '';
        }
      });
    }
  })();

function m_selectFloor(element, value) {
    document.querySelectorAll('.floor-btn').forEach(btn => {
      btn.classList.remove('bg-surface', 'text-primary', 'shadow-sm');
      btn.classList.add('text-text-secondary');
    });
    element.classList.add('bg-surface', 'text-primary', 'shadow-sm');
    element.classList.remove('text-text-secondary');
    document.getElementById('m-selected-floor').value = value;
  }

  function m_updateCount(textarea) {
    const counter = document.getElementById('m-char-count');
    const length = textarea.value.length;
    counter.textContent = length + '/200';
    if (length >= 190) {
      counter.classList.add('text-error');
      counter.classList.remove('text-text-muted');
    } else {
      counter.classList.remove('text-error');
      counter.classList.add('text-text-muted');
    }
  }

  function m_handleSave() {
    const gedung = document.getElementById('m-gedung-input').value.trim();
    const ruangan = document.getElementById('m-ruangan-input').value.trim();
    
    if (!gedung || !ruangan) {
      alert('Mohon lengkapi kolom bertanda bintang (*) sebelum menyimpan.');
      return;
    }
    
    // Smooth interaction feedback
    const btn = event.currentTarget;
    btn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[20px]">progress_activity</span> Menyimpan...';
    setTimeout(() => {
      history.back();
    }, 700);
  }
