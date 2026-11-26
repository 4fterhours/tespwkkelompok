/* m-buat-laporan — interaksi dari ekspor Google Stitch */
// Highlight "Buat Laporan" in app shell sidebar and update active state
    document.addEventListener("DOMContentLoaded", () => {
      const navLinks = document.querySelectorAll("aside nav a");
      navLinks.forEach((link) => {
        const path = link.getAttribute("data-path");
        if (path === "buat-laporan") {
          link.classList.remove("text-on-surface-variant");
          link.classList.add("bg-surface-muted", "text-primary-container", "font-semibold", "border-l-2", "border-primary-container", "pl-[10px]");
          const icon = link.querySelector(".material-symbols-outlined");
          if (icon) {
            icon.classList.remove("text-text-secondary");
            icon.classList.add("text-primary-container");
          }
        } else {
          link.classList.remove("bg-surface-muted", "text-primary-container", "font-semibold", "border-l-2", "border-primary-container", "pl-[10px]");
          link.classList.add("text-on-surface-variant");
        }
      });

      // Simple character counter for the textarea
      const textarea = document.getElementById("deskripsi-kerusakan");
      const charCount = document.getElementById("char-count");
      if (textarea && charCount) {
        const updateCount = () => {
          charCount.textContent = `${textarea.value.length} / 500 karakter`;
        };
        textarea.addEventListener("input", updateCount);
        updateCount();
      }

      // Simple submission visual confirmation
      const form = document.getElementById("form-laporan");
      const submitBtn = document.getElementById("btn-submit");
      if (form && submitBtn) {
        form.addEventListener("submit", (e) => {
          e.preventDefault();
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="material-symbols-outlined animate-spin text-[18px]">progress_activity</span><span>Mengirim...</span>';
          setTimeout(() => {
            alert("Laporan berhasil dikirim! Petugas pemeliharaan akan segera memverifikasi laporan Anda.");
            submitBtn.innerHTML = '<span class="material-symbols-outlined text-[18px]">check</span><span>Terkirim</span>';
            submitBtn.classList.remove("bg-primary-container");
            submitBtn.classList.add("bg-status-completed-text");
          }, 800);
        });
      }
    });
