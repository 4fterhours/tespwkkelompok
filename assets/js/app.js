/* SIPERUSAK - interaksi sisi klien (terintegrasi PHP) */
(function () {
  "use strict";

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const base = document.body.dataset.base || "";

  const apiBase = base + "api/";
  const MAX_PHOTOS = 5;

  function showToast(message, type = "info") {
    let box = $(".toasts");
    if (!box) {
      box = document.createElement("div");
      box.className = "toasts";
      box.setAttribute("role", "status");
      box.setAttribute("aria-live", "polite");
      document.body.appendChild(box);
    }
    const t = document.createElement("div");
    t.className = "toast" + (type === "error" ? " error" : "");
    t.innerHTML = '<span class="material-symbols-rounded">' + (type === "error" ? "error" : "check_circle") + "</span>";
    const span = document.createElement("span");
    span.textContent = message;
    t.appendChild(span);
    box.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  }

  async function fetchJSON(url) {
    const res = await fetch(url, { credentials: "same-origin" });
    if (!res.ok) {
      let msg = "Gagal memuat data";
      try {
        const err = await res.json();
        if (err.message) msg = err.message;
      } catch (_) {}
      throw new Error(msg);
    }
    return res.json();
  }

  /* ---------- Buat Laporan: cascading dropdowns ---------- */
  if (document.body.dataset.page === "buat-laporan") {
    const jenisSel = $("#f-jenis");
    const lokasiSel = $("#f-lokasi");
    const barangSel = $("#f-barang");
    const idBarangHidden = $("#f-id-barang");
    const sumKode = $("#sum-kode");
    const sumJenis = $("#sum-jenis");
    const sumLokasi = $("#sum-lokasi");

    let currentItems = [];

    async function loadJenis() {
      try {
        const data = await fetchJSON(apiBase + "facility-types.php?active=1");
        if (data.success) {
          jenisSel.innerHTML = '<option value="">Pilih jenis fasilitas</option>';
          data.data.forEach(t => {
            const opt = document.createElement("option");
            opt.value = t.id_jenis;
            opt.textContent = t.nama_fasilitas;
            jenisSel.appendChild(opt);
          });
        } else {
          throw new Error(data.message || "Gagal memuat jenis fasilitas");
        }
      } catch (e) {
        console.error(e);
        showToast("Gagal memuat jenis fasilitas: " + e.message, "error");
        jenisSel.innerHTML = '<option value="">Gagal memuat</option>';
      }
    }

    async function loadLokasi(idJenis) {
      lokasiSel.innerHTML = '<option value="">Memuat lokasi...</option>';
      lokasiSel.disabled = true;
      try {
        const data = await fetchJSON(apiBase + "facility-items.php?id_jenis=" + idJenis + "&active=1");
        if (data.success) {
          const locations = {};
          data.data.forEach(item => {
            const key = item.id_lokasi;
            if (!locations[key]) {
              locations[key] = {
                id_lokasi: item.id_lokasi,
                gedung: item.gedung,
                lantai: item.lantai,
                nama_ruangan: item.nama_ruangan,
              };
            }
          });
          lokasiSel.innerHTML = '<option value="">Pilih lokasi</option>';
          Object.values(locations).forEach(loc => {
            const opt = document.createElement("option");
            opt.value = loc.id_lokasi;
            opt.textContent = loc.gedung + " - " + loc.nama_ruangan + " (Lantai " + loc.lantai + ")";
            lokasiSel.appendChild(opt);
          });
          lokasiSel.disabled = false;
        } else {
          throw new Error(data.message || "Gagal memuat lokasi");
        }
      } catch (e) {
        console.error(e);
        showToast("Gagal memuat lokasi: " + e.message, "error");
        lokasiSel.innerHTML = '<option value="">Gagal memuat</option>';
        lokasiSel.disabled = false;
      }
    }

    async function loadBarang(idJenis, idLokasi) {
      barangSel.innerHTML = '<option value="">Memuat barang...</option>';
      barangSel.disabled = true;
      try {
        const data = await fetchJSON(apiBase + "facility-items.php?id_jenis=" + idJenis + "&id_lokasi=" + idLokasi + "&active=1");
        if (data.success) {
          currentItems = data.data;
          barangSel.innerHTML = '<option value="">Pilih barang</option>';
          data.data.forEach(item => {
            const opt = document.createElement("option");
            opt.value = item.kode_barang;
            opt.dataset.idBarang = item.id_barang;
            opt.textContent = item.kode_barang + " \u00B7 " + item.nama_label;
            barangSel.appendChild(opt);
          });
          barangSel.disabled = false;
        } else {
          throw new Error(data.message || "Gagal memuat barang");
        }
      } catch (e) {
        console.error(e);
        showToast("Gagal memuat barang: " + e.message, "error");
        barangSel.innerHTML = '<option value="">Gagal memuat</option>';
        barangSel.disabled = false;
      }
    }

    jenisSel.addEventListener("change", () => {
      const idJenis = parseInt(jenisSel.value, 10);
      lokasiSel.innerHTML = '<option value="">Pilih lokasi</option>';
      lokasiSel.disabled = true;
      barangSel.innerHTML = '<option value="">Pilih barang</option>';
      barangSel.disabled = true;
      idBarangHidden.value = "";
      clearSummary();
      if (idJenis) loadLokasi(idJenis);
    });

    lokasiSel.addEventListener("change", () => {
      const idJenis = parseInt(jenisSel.value, 10);
      const idLokasi = parseInt(lokasiSel.value, 10);
      barangSel.innerHTML = '<option value="">Pilih barang</option>';
      barangSel.disabled = true;
      idBarangHidden.value = "";
      clearSummary();
      if (idJenis && idLokasi) loadBarang(idJenis, idLokasi);
    });

    barangSel.addEventListener("change", () => {
      const selected = barangSel.options[barangSel.selectedIndex];
      const idBarang = selected.dataset.idBarang;
      if (idBarang) {
        idBarangHidden.value = idBarang;
        const item = currentItems.find(i => String(i.id_barang) === idBarang);
        if (item) {
          sumKode.textContent = item.kode_barang;
          sumJenis.textContent = item.nama_fasilitas;
          sumLokasi.textContent = item.gedung + " - " + item.nama_ruangan + " (Lantai " + item.lantai + ")";
        }
      } else {
        idBarangHidden.value = "";
        clearSummary();
      }
    });

    function clearSummary() {
      sumKode.textContent = "-";
      sumJenis.textContent = "-";
      sumLokasi.textContent = "-";
    }

    /* Foto preview */
    const fileInput = $("input[name='photos[]']");
    const previews = $("#previews");
    if (fileInput && previews) {
      const fileRefs = new Map();
      let fileIdCounter = 0;

      function revokeAllObjectUrls() {
        $$("#previews .preview-item").forEach(el => {
          const url = el.dataset.objectUrl;
          if (url) URL.revokeObjectURL(url);
        });
      }

      function rebuildFileList() {
        const dt = new DataTransfer();
        $$("#previews .preview-item").forEach((el) => {
          const id = el.dataset.fileId;
          if (id) {
            const file = fileRefs.get(id);
            if (file) dt.items.add(file);
          }
        });
        fileInput.files = dt.files;
      }

      function renderPreviews() {
        revokeAllObjectUrls();
        previews.innerHTML = "";
        fileRefs.clear();

        const validFiles = [];
        Array.from(fileInput.files).forEach((file) => {
          if (!file.type.startsWith("image/")) return;
          if (validFiles.length >= MAX_PHOTOS) return;
          validFiles.push(file);
        });

        if (validFiles.length !== fileInput.files.length) {
          const dt = new DataTransfer();
          validFiles.forEach(f => dt.items.add(f));
          fileInput.files = dt.files;
        }

        validFiles.forEach((file) => {
          const id = String(++fileIdCounter);
          fileRefs.set(id, file);
          const url = URL.createObjectURL(file);
          const div = document.createElement("div");
          div.className = "preview-item";
          div.dataset.objectUrl = url;
          div.dataset.fileId = id;
          div.innerHTML = '<img src="' + url + '" alt="Preview"><button type="button" class="preview-remove" aria-label="Hapus"><span class="material-symbols-rounded">close</span></button>';
          div.querySelector(".preview-remove").addEventListener("click", () => {
            URL.revokeObjectURL(url);
            fileRefs.delete(id);
            div.remove();
            rebuildFileList();
          });
          previews.appendChild(div);
        });
      }

      fileInput.addEventListener("change", () => {
        if (fileInput.files.length > MAX_PHOTOS) {
          showToast("Maksimal " + MAX_PHOTOS + " foto. Silakan pilih ulang.", "error");
          fileInput.value = "";
          revokeAllObjectUrls();
          previews.innerHTML = "";
          fileRefs.clear();
          return;
        }
        renderPreviews();
      });

      /* Revoke object URLs on page unload */
      window.addEventListener("beforeunload", () => {
        revokeAllObjectUrls();
      });
    }

    loadJenis();
  }

  window.siperusakToast = showToast;

  /* ---------- Sidebar (mobile) ---------- */
  const sidebar = $(".sidebar");
  const menuBtn = $(".menu-btn");
  if (sidebar && menuBtn) {
    let scrim = null;
    const close = () => {
      sidebar.classList.remove("open");
      menuBtn.setAttribute("aria-expanded", "false");
      if (scrim) { scrim.remove(); scrim = null; }
    };
    menuBtn.addEventListener("click", () => {
      const open = sidebar.classList.toggle("open");
      menuBtn.setAttribute("aria-expanded", String(open));
      if (open) {
        scrim = document.createElement("div");
        scrim.className = "scrim";
        scrim.addEventListener("click", close);
        document.body.appendChild(scrim);
      } else close();
    });
    document.addEventListener("keydown", (e) => { if (e.key === "Escape") close(); });
  }

  /* ---------- Tampilkan / sembunyikan kata sandi ---------- */
  $$(".toggle-pass").forEach((btn) => {
    btn.addEventListener("click", () => {
      const input = btn.parentElement.querySelector("input");
      const show = input.type === "password";
      input.type = show ? "text" : "password";
      btn.querySelector(".material-symbols-rounded").textContent = show ? "visibility_off" : "visibility";
      btn.setAttribute("aria-label", show ? "Sembunyikan kata sandi" : "Tampilkan kata sandi");
    });
  });

  /* ---------- Filter pencarian dan chip ---------- */
  $$("[data-filter-scope]").forEach((scope) => {
    const search = $("[data-search]", scope);
    const chips = $$("[data-chip]", scope);
    const items = $$("[data-item]", scope);
    const empty = $("[data-empty]", scope);
    const counter = $("[data-count]", scope);
    let active = "Semua";

    function apply() {
      const q = (search ? search.value : "").trim().toLowerCase();
      let shown = 0;
      items.forEach((el) => {
        const okChip = active === "Semua" || (el.dataset.cat || "").toLowerCase() === active.toLowerCase();
        const okText = !q || el.textContent.toLowerCase().includes(q);
        const ok = okChip && okText;
        el.hidden = !ok;
        if (ok) shown++;
      });
      if (empty) empty.hidden = shown !== 0;
      if (counter) counter.textContent = shown;
    }
    chips.forEach((chip) => chip.addEventListener("click", () => {
      chips.forEach((c) => { c.classList.remove("active"); c.setAttribute("aria-pressed", "false"); });
      chip.classList.add("active");
      chip.setAttribute("aria-pressed", "true");
      active = chip.dataset.chip;
      apply();
    }));
    if (search) search.addEventListener("input", apply);
    apply();
  });

  /* ---------- Dialog konfirmasi ---------- */
  const dialog = $("#confirm-dialog");
  if (dialog) {
    const okBtn = $("[data-dialog-ok]", dialog);
    const titleEl = $("[data-dialog-title]", dialog);
    const textEl = $("[data-dialog-text]", dialog);
    let pendingForm = null;

    $("[data-dialog-cancel]", dialog).addEventListener("click", () => {
      pendingForm = null;
      dialog.close();
    });

    $$("button[data-confirm]").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        const form = btn.closest("form");
        if (!form) return;
        e.preventDefault();
        pendingForm = form;
        titleEl.textContent = btn.dataset.confirmTitle || "Konfirmasi tindakan";
        textEl.textContent = btn.dataset.confirm || "";
        if (okBtn) {
          okBtn.textContent = btn.dataset.confirmOk || "Ya, lanjutkan";
        }
        dialog.showModal();
      });
    });

    okBtn.addEventListener("click", () => {
      const form = pendingForm;
      pendingForm = null;
      dialog.close();
      if (form) form.submit();
    });
  }

  /* ---------- Bar chart ---------- */
  requestAnimationFrame(() => {
    $$(".bar-fill[data-w]").forEach((b) => { b.style.width = b.dataset.w + "%"; });
  });

  /* ---------- Validasi form sederhana ---------- */
  $$("form[data-simple], form[data-profile], form[data-password]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      /* Biarkan PHP menangani validasi/submit, cukup tambahkan feedback jika perlu */
    });
  });
})();
