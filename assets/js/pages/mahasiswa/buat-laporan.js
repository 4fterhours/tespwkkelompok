// Form Buat Laporan: dropdown fasilitas dari data database (PHP).
// - Filter barang mengikuti jenis fasilitas yang dipilih.
// - Lokasi dan ringkasan barang terisi otomatis dari barang terpilih.
// - Praseleksi barang dari tautan "Laporkan" (?kode=...).
// - Pengiriman laporan belum aktif sampai integrasi Uploader foto bukti.
document.addEventListener("DOMContentLoaded", () => {
  const jenisSelect = document.getElementById("f-jenis");
  const lokasiSelect = document.getElementById("f-lokasi");
  const barangSelect = document.getElementById("f-barang");
  if (!jenisSelect || !lokasiSelect || !barangSelect) return;

  const sumKode = document.getElementById("sum-kode");
  const sumJenis = document.getElementById("sum-jenis");
  const sumLokasi = document.getElementById("sum-lokasi");

  const barangOptions = Array.from(barangSelect.options).filter(
    (opt) => opt.value !== "",
  );

  function resetSummary() {
    if (sumKode) sumKode.textContent = "-";
    if (sumJenis) sumJenis.textContent = "-";
    if (sumLokasi) sumLokasi.textContent = "-";
  }

  function applyJenisFilter() {
    const jenis = jenisSelect.value;
    barangOptions.forEach((opt) => {
      const show = jenis === "" || opt.dataset.jenis === jenis;
      opt.hidden = !show;
      opt.disabled = !show;
    });

    const selected = barangSelect.selectedOptions[0];
    if (selected && selected.disabled) {
      barangSelect.value = "";
    }
    if (barangSelect.value === "") {
      lokasiSelect.value = "";
      resetSummary();
    }
  }

  function applyBarangSelection() {
    const opt = barangSelect.selectedOptions[0];
    if (!opt || opt.value === "") {
      lokasiSelect.value = "";
      resetSummary();
      return;
    }
    lokasiSelect.value = opt.dataset.lokasi || "";
    if (sumKode) sumKode.textContent = opt.value;
    if (sumJenis) sumJenis.textContent = opt.dataset.jenis || "-";
    if (sumLokasi) sumLokasi.textContent = opt.dataset.lokasi || "-";
  }

  jenisSelect.addEventListener("change", applyJenisFilter);
  barangSelect.addEventListener("change", applyBarangSelection);

  // Praseleksi barang dari tautan "Laporkan" pada Daftar Fasilitas.
  const kode = new URLSearchParams(window.location.search).get("kode");
  if (kode) {
    const target = barangOptions.find((opt) => opt.value === kode);
    if (target) {
      jenisSelect.value = target.dataset.jenis || "";
      applyJenisFilter();
      barangSelect.value = target.value;
      applyBarangSelection();
    }
  }

  // Tombol "Kirim Laporan" dinyatakan belum aktif pada tahap ini.
  const form = document.getElementById("report-form");
  if (form) {
    form.addEventListener("submit", (event) => {
      event.preventDefault();
      if (typeof window.siperusakToast === "function") {
        window.siperusakToast(
          "Pengiriman laporan belum aktif. Integrasi unggah foto bukti menyusul.",
        );
      }
    });
  }
});
