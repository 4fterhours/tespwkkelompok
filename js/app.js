/* SIPERUSAK - interaksi sisi klien (demo tanpa backend) */
(function () {
  "use strict";

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const base = document.body.dataset.base || "";

  /* ---------- Toast ---------- */
  function toast(message, type) {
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
  window.siperusakToast = toast;

  /* Pesan yang dibawa lewat sessionStorage setelah pindah halaman */
  const flash = sessionStorage.getItem("siperusak-flash");
  if (flash) {
    sessionStorage.removeItem("siperusak-flash");
    toast(flash);
  }
  function goWithFlash(url, message) {
    sessionStorage.setItem("siperusak-flash", message);
    window.location.href = url;
  }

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
    let pending = null;
    $$("[data-confirm]").forEach((btn) => btn.addEventListener("click", () => {
      pending = btn;
      $("[data-dialog-title]", dialog).textContent = btn.dataset.confirmTitle || "Konfirmasi tindakan";
      $("[data-dialog-text]", dialog).textContent = btn.dataset.confirm;
      dialog.showModal();
    }));
    $("[data-dialog-cancel]", dialog).addEventListener("click", () => dialog.close());
    $("[data-dialog-ok]", dialog).addEventListener("click", () => {
      dialog.close();
      if (!pending) return;
      const row = pending.closest("[data-item]");
      const msg = pending.dataset.done || "Perubahan disimpan";
      if (pending.dataset.redirect) { goWithFlash(pending.dataset.redirect, msg); return; }
      if (row) {
        const pill = $(".pill", row);
        if (pill) { pill.textContent = "Nonaktif"; pill.classList.remove("aktif"); row.dataset.cat = "Nonaktif"; }
      }
      toast(msg);
    });
  }

  /* ---------- Bar chart ---------- */
  requestAnimationFrame(() => {
    $$(".bar-fill[data-w]").forEach((b) => { b.style.width = b.dataset.w + "%"; });
  });

  /* ---------- Validasi form dasar ---------- */
  function setError(field, message) {
    field.classList.add("has-error");
    let err = $(".field-error", field);
    if (!err) { err = document.createElement("div"); err.className = "field-error"; field.appendChild(err); }
    err.textContent = message;
  }
  function clearErrors(form) { $$(".field.has-error", form).forEach((f) => f.classList.remove("has-error")); }
  function fieldOf(input) { return input.closest(".field"); }
  function requireValue(input, message) {
    if (!input.value.trim()) { setError(fieldOf(input), message); return false; }
    return true;
  }
  document.addEventListener("input", (e) => {
    const f = e.target.closest && e.target.closest(".field.has-error");
    if (f) f.classList.remove("has-error");
  });
  document.addEventListener("change", (e) => {
    const f = e.target.closest && e.target.closest(".field.has-error");
    if (f) f.classList.remove("has-error");
  });

  const page = document.body.dataset.page;

  /* ---------- Masuk ---------- */
  if (page === "login") {
    const form = $("#login-form");
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      const email = form.elements.email, pass = form.elements.password;
      let ok = true;
      if (!requireValue(email, "Email kampus wajib diisi.")) ok = false;
      else if (!/^\S+@\S+\.\S+$/.test(email.value)) { setError(fieldOf(email), "Format email belum benar."); ok = false; }
      if (!requireValue(pass, "Kata sandi wajib diisi.")) ok = false;
      else if (pass.value.length < 8) { setError(fieldOf(pass), "Kata sandi minimal 8 karakter."); ok = false; }
      if (!ok) { toast("Periksa kembali isian Anda.", "error"); return; }
      const v = email.value.trim().toLowerCase();
      const target = v.startsWith("admin") ? "admin/dashboard.html" : v.startsWith("petugas") ? "petugas/dashboard.html" : "mahasiswa/dashboard.html";
      goWithFlash(base + target, "Berhasil masuk. Selamat datang kembali.");
    });
  }

  /* ---------- Daftar mahasiswa ---------- */
  if (page === "register") {
    const form = $("#register-form");
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      const f = form.elements;
      let ok = true;
      if (!requireValue(f.nama, "Nama lengkap wajib diisi.")) ok = false;
      if (!requireValue(f.nim, "NIM wajib diisi.")) ok = false;
      else if (!/^\d{8,12}$/.test(f.nim.value.trim())) { setError(fieldOf(f.nim), "NIM berupa 8 sampai 12 angka."); ok = false; }
      if (!requireValue(f.email, "Email mahasiswa wajib diisi.")) ok = false;
      else if (!/^\S+@\S+\.\S+$/.test(f.email.value)) { setError(fieldOf(f.email), "Format email belum benar."); ok = false; }
      if (!requireValue(f.telepon, "Nomor telepon wajib diisi.")) ok = false;
      else if (!/^[0-9+\-\s]{9,16}$/.test(f.telepon.value.trim())) { setError(fieldOf(f.telepon), "Nomor telepon belum benar."); ok = false; }
      if (!requireValue(f.password, "Kata sandi wajib diisi.")) ok = false;
      else if (f.password.value.length < 8) { setError(fieldOf(f.password), "Kata sandi minimal 8 karakter."); ok = false; }
      if (f.konfirmasi.value !== f.password.value) { setError(fieldOf(f.konfirmasi), "Konfirmasi tidak sama dengan kata sandi."); ok = false; }
      if (!f.aktif.checked) { toast("Centang pernyataan mahasiswa aktif untuk melanjutkan.", "error"); ok = false; }
      if (!ok) return;
      goWithFlash(base + "login.html", "Akun berhasil dibuat. Silakan masuk.");
    });
  }

  /* ---------- Buat laporan ---------- */
  if (page === "buat-laporan") {
    const form = $("#report-form");
    const jenis = form.elements.jenis, barang = form.elements.barang;
    const sumKode = $("#sum-kode"), sumJenis = $("#sum-jenis"), sumLokasi = $("#sum-lokasi");
    const allOptions = $$("option[data-jenis]", barang);

    function filterBarang() {
      const j = jenis.value;
      barang.value = "";
      allOptions.forEach((o) => { o.hidden = !!j && o.dataset.jenis !== j; o.disabled = !!j && o.dataset.jenis !== j; });
      updateSummary();
    }
    function updateSummary() {
      const o = barang.selectedOptions[0];
      if (o && o.value) {
        sumKode.textContent = o.value;
        sumJenis.textContent = o.dataset.nama;
        sumLokasi.textContent = o.dataset.lokasi;
        form.elements.lokasi.value = o.dataset.lokasi;
      } else { sumKode.textContent = sumJenis.textContent = sumLokasi.textContent = "-"; }
    }
    jenis.addEventListener("change", filterBarang);
    barang.addEventListener("change", updateSummary);
    const preset = new URLSearchParams(window.location.search).get("kode");
    const presetOpt = allOptions.find((o) => o.value === preset);
    if (presetOpt) { jenis.value = presetOpt.dataset.jenis; filterBarang(); barang.value = presetOpt.value; updateSummary(); }

    const drop = $(".dropzone", form), fileInput = $("input[type=file]", form), previews = $("#previews");
    function showFiles(files) {
      previews.innerHTML = "";
      Array.from(files).slice(0, 3).forEach((file) => {
        if (!/^image\/(jpeg|png)$/.test(file.type)) { toast(file.name + " bukan JPG atau PNG.", "error"); return; }
        if (file.size > 5 * 1024 * 1024) { toast(file.name + " lebih dari 5 MB.", "error"); return; }
        const img = document.createElement("img");
        img.alt = "Pratinjau " + file.name;
        img.src = URL.createObjectURL(file);
        previews.appendChild(img);
      });
    }
    fileInput.addEventListener("change", () => showFiles(fileInput.files));
    ["dragenter", "dragover"].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add("drag"); }));
    ["dragleave", "drop"].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.remove("drag"); }));
    drop.addEventListener("drop", (e) => { fileInput.files = e.dataTransfer.files; showFiles(e.dataTransfer.files); });
    drop.addEventListener("keydown", (e) => { if (e.key === "Enter" || e.key === " ") { e.preventDefault(); fileInput.click(); } });

    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      let ok = true;
      if (!jenis.value) { setError(fieldOf(jenis), "Pilih jenis fasilitas."); ok = false; }
      if (!barang.value) { setError(fieldOf(barang), "Pilih barang yang rusak."); ok = false; }
      if (form.elements.deskripsi.value.trim().length < 15) { setError(fieldOf(form.elements.deskripsi), "Jelaskan kerusakan minimal 15 karakter."); ok = false; }
      if (!ok) { toast("Lengkapi formulir terlebih dahulu.", "error"); return; }
      goWithFlash("riwayat.html", "Laporan terkirim. Status awal: Menunggu.");
    });
  }

  /* ---------- Form barang (tambah dan edit) ---------- */
  if (page === "form-barang") {
    const form = $("#item-form");
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      const f = form.elements;
      let ok = true;
      if (!f.jenis.value) { setError(fieldOf(f.jenis), "Pilih jenis fasilitas."); ok = false; }
      if (!f.lokasi.value) { setError(fieldOf(f.lokasi), "Pilih lokasi penempatan."); ok = false; }
      if (!requireValue(f.kode, "Kode inventaris wajib diisi.")) ok = false;
      if (!requireValue(f.nama, "Nama barang wajib diisi.")) ok = false;
      if (!f.kondisi.value) { setError(fieldOf(f.kondisi), "Pilih kondisi barang."); ok = false; }
      if (!ok) { toast("Lengkapi formulir terlebih dahulu.", "error"); return; }
      goWithFlash("data-barang.html", form.dataset.done);
    });
  }

  /* ---------- Formulir sederhana (kategori, lokasi) ---------- */
  $$("form[data-simple]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      let ok = true;
      $$("[required]", form).forEach((input) => {
        if (!input.value.trim()) { setError(fieldOf(input), "Kolom ini wajib diisi."); ok = false; }
      });
      if (!ok) { toast("Lengkapi formulir terlebih dahulu.", "error"); return; }
      toast(form.dataset.done || "Data disimpan");
      form.reset();
    });
  });

  /* ---------- Tindak lanjut laporan (petugas) ---------- */
  if (page === "petugas-detail") {
    const form = $("#followup-form");
    const status = form.elements.status, note = form.elements.catatan;
    const headBadge = $("#head-badge"), tl = $("#timeline");
    const dotClass = { Menunggu: "menunggu", Diverifikasi: "diverifikasi", Diproses: "diproses", Selesai: "selesai", Ditolak: "ditolak" };

    function addStep(label, text) {
      const now = new Date();
      const stamp = now.toLocaleDateString("id-ID", { day: "numeric", month: "short", year: "numeric" }) + " · " +
        now.toLocaleTimeString("id-ID", { hour: "2-digit", minute: "2-digit" }).replace(".", ":") + " · Budi Santoso";
      const item = document.createElement("div");
      item.className = "tl-item";
      item.innerHTML = '<span class="tl-dot ' + dotClass[label] + '"></span><div class="tl-body"><span class="badge ' +
        dotClass[label] + '"><i></i>' + label + '</span><p class="secondary"></p><span class="t-caption muted">' + stamp + "</span></div>";
      $("p", item).textContent = text;
      tl.appendChild(item);
    }
    function save(label) {
      clearErrors(form);
      if (label === "Ditolak" && !note.value.trim()) {
        setError(fieldOf(note), "Tulis alasan penolakan agar mahasiswa memahami keputusan ini.");
        toast("Alasan penolakan wajib diisi.", "error");
        return;
      }
      status.value = label;
      headBadge.className = "badge " + dotClass[label];
      headBadge.innerHTML = "<i></i>" + label;
      addStep(label, note.value.trim() || "Status diperbarui menjadi " + label + ".");
      note.value = "";
      toast("Status laporan diperbarui menjadi " + label + ".");
    }
    form.addEventListener("submit", (e) => { e.preventDefault(); save(status.value); });
    $("#btn-verify").addEventListener("click", () => save("Diverifikasi"));
    $("#btn-reject").addEventListener("click", () => save("Ditolak"));
  }

  /* ---------- Profil ---------- */
  $$("form[data-profile]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      let ok = true;
      $$("[required]", form).forEach((input) => { if (!requireValue(input, "Kolom ini wajib diisi.")) ok = false; });
      if (!ok) { toast("Lengkapi isian yang wajib.", "error"); return; }
      toast("Profil berhasil diperbarui.");
    });
  });
  $$("form[data-password]").forEach((form) => {
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      clearErrors(form);
      const f = form.elements;
      let ok = true;
      if (!requireValue(f.lama, "Masukkan kata sandi lama.")) ok = false;
      if (!requireValue(f.baru, "Masukkan kata sandi baru.")) ok = false;
      else if (f.baru.value.length < 8) { setError(fieldOf(f.baru), "Kata sandi minimal 8 karakter."); ok = false; }
      if (f.konfirmasi.value !== f.baru.value) { setError(fieldOf(f.konfirmasi), "Konfirmasi tidak sama dengan kata sandi baru."); ok = false; }
      if (!ok) { toast("Periksa kembali isian Anda.", "error"); return; }
      toast("Kata sandi berhasil diperbarui.");
      form.reset();
    });
  });

  /* ---------- Keluar ---------- */
  $$("[data-logout]").forEach((a) => a.addEventListener("click", (e) => {
    e.preventDefault();
    goWithFlash(base + "login.html", "Anda sudah keluar.");
  }));
})();
