/* p-detail-laporan — interaksi dari ekspor Google Stitch */
const photoData = [
      {
        title: "Unit Blower AC Panasonic & Tetesan Air",
        caption: "Foto 1: Unit pendingin ruangan indoor di Ruang Kuliah A203. Terlihat tetesan air dari bagian blower bawah menuju ke meja kuliah mahasiswa.",
        alt: "Close-up photograph of an indoor wall-mounted air conditioner unit in a clean university classroom, showing visible water condensation droplets leaking from the lower plastic casing and dripping onto a wooden lecture desk below. Natural morning window lighting, institutional setting, sharp realistic details, neutral beige walls."
      },
      {
        title: "Stiker Kode Inventaris SIMBADA",
        caption: "Foto 2: Label inventaris resmi ELK-AC-A203-04 yang terpasang pada bodi unit AC Panasonic di dinding Gedung A.",
        alt: "Sharp documentary photograph of an institutional inventory barcode sticker adhered to the side casing of a Panasonic air conditioner and adjacent wall. Clear printed text shows inventory code ELK-AC-A203-04 with university institutional emblem, clean daylight, architectural utilitarian style."
      }
    ];

    function openLightbox(index) {
      const modal = document.getElementById('lightboxModal');
      const img = document.getElementById('lightboxImg');
      const title = document.getElementById('lightboxTitle');
      const caption = document.getElementById('lightboxCaption');
      
      const item = photoData[index];
      img.setAttribute('data-alt', item.alt);
      title.innerText = item.title;
      caption.innerText = item.caption;
      
      modal.classList.remove('hidden');
    }

    function closeLightbox() {
      document.getElementById('lightboxModal').classList.add('hidden');
    }

    // Toggle Rejection Form Collapsible
    function toggleRejectForm() {
      const wrap = document.getElementById('rejectFormWrapper');
      wrap.classList.toggle('hidden');
    }

    function confirmReject() {
      const reason = document.getElementById('alasanRejectSelect').value;
      if (!reason) {
        alert('Mohon pilih kategori alasan penolakan terlebih dahulu.');
        return;
      }
      alert('Laporan berhasil ditolak dan status diperbarui.');
      switchState('selesai');
    }

    function submitVerification() {
      alert('Laporan berhasil diverifikasi. Status bergeser ke tahap penjadwalan teknisi.');
      switchState('diverifikasi');
    }

    // Interactive State Switcher for demonstration
    function switchState(stateKey) {
      const states = ['menunggu', 'diverifikasi', 'diproses', 'selesai'];
      
      states.forEach(key => {
        const tab = document.getElementById('tab-' + key);
        const panel = document.getElementById('state-content-' + key);
        
        if (key === stateKey) {
          tab.classList.add('bg-surface', 'text-primary', 'font-bold', 'shadow-xs');
          tab.classList.remove('text-text-muted');
          panel.classList.remove('hidden');
          panel.classList.add('block');
        } else {
          tab.classList.remove('bg-surface', 'text-primary', 'font-bold', 'shadow-xs');
          tab.classList.add('text-text-muted');
          panel.classList.add('hidden');
          panel.classList.remove('block');
        }
      });

      const simLabel = document.getElementById('simulatorLabel');
      const statusBadge = document.getElementById('currentStatusBadge');
      
      // Update UI components dynamically depending on state
      if (stateKey === 'menunggu') {
        simLabel.innerText = 'Mode: Menunggu';
        statusBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-md font-label-sm text-label-sm bg-status-waiting-bg text-status-waiting-text shadow-sm';
        statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-waiting-text animate-pulse"></span><span>Menunggu Verifikasi</span>';
      } else if (stateKey === 'diverifikasi') {
        simLabel.innerText = 'Mode: Diverifikasi';
        statusBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-md font-label-sm text-label-sm bg-status-verified-bg text-status-verified-text shadow-sm';
        statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-verified-text"></span><span>Diverifikasi</span>';
        document.getElementById('timelineStep3').classList.remove('opacity-60');
      } else if (stateKey === 'diproses') {
        simLabel.innerText = 'Mode: Diproses';
        statusBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-md font-label-sm text-label-sm bg-status-processing-bg text-status-processing-text shadow-sm';
        statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-processing-text animate-pulse"></span><span>Sedang Dikerjakan</span>';
        document.getElementById('timelineStep3').classList.remove('opacity-60');
        document.getElementById('timelineStep4').classList.remove('opacity-60');
      } else if (stateKey === 'selesai') {
        simLabel.innerText = 'Mode: Selesai';
        statusBadge.className = 'inline-flex items-center gap-1.5 px-3 py-1 rounded-md font-label-sm text-label-sm bg-status-completed-bg text-status-completed-text shadow-sm';
        statusBadge.innerHTML = '<span class="w-1.5 h-1.5 rounded-full bg-status-completed-text"></span><span>Selesai</span>';
        document.getElementById('timelineStep3').classList.remove('opacity-60');
        document.getElementById('timelineStep4').classList.remove('opacity-60');
        document.getElementById('timelineStep5').classList.remove('opacity-60');
      }
    }

function m_toggleRejectForm() {
    const box = document.getElementById('m-rejectBox');
    if (box.classList.contains('hidden')) {
      box.classList.remove('hidden');
      box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    } else {
      box.classList.add('hidden');
    }
  }

  function m_handleVerifyAction() {
    const btn = document.getElementById('m-btnVerify');
    const toast = document.getElementById('m-statusNotification');
    const note = document.getElementById('m-verificationNote').value;
    
    btn.disabled = true;
    btn.classList.add('opacity-80');
    btn.innerHTML = '<span class="material-symbols-outlined text-[20px] animate-spin">refresh</span> Memproses...';
    
    setTimeout(() => {
      btn.innerHTML = '<span class="material-symbols-outlined text-[20px]">done_all</span> Terverifikasi!';
      btn.classList.remove('bg-primary');
      btn.classList.add('bg-status-completed-text');
      
      if (toast) {
        toast.classList.remove('hidden');
        toast.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }, 600);
  }

  function m_submitRejection() {
    const reason = document.getElementById('m-rejectReason').value;
    const preset = document.getElementById('m-rejectPreset').value;
    if (!reason && !preset) {
      alert('Silakan pilih opsi atau masukkan catatan alasan penolakan.');
      return;
    }
    alert('Laporan berhasil ditolak dan status diperbarui.');
    document.getElementById('m-rejectBox').classList.add('hidden');
  }

  function m_openPhotoModal(index) {
    // Delighted micro-interaction feedback
    const title = index === 1 ? 'Foto Bukti 1: Kebocoran Unit' : 'Foto Bukti 2: Lokasi Blower & Meja';
    console.log('Viewing preview:', title);
  }
