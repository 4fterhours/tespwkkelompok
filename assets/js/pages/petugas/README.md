# Placeholder Script Petugas

Folder ini disiapkan untuk script khusus halaman Petugas pada fase berikutnya. Antarmuka dasar sudah tersedia di `pages/petugas/` dan saat ini memakai `assets/js/app.js`.

## Rencana pengisian (fase implementasi Petugas)

| File | Keterangan |
|---|---|
| `dashboard.js` | Ringkasan laporan masuk dan data barang |
| `data-barang.js` | Daftar, tambah, dan ubah barang/fasilitas |
| `daftar-laporan.js` | Seluruh laporan yang masuk |
| `detail-laporan.js` | Verifikasi, penolakan, dan pembaruan status |
| `profil.js` | Profil petugas |

Script nantinya dimuat dari halaman PHP di `pages/petugas/` dan berkomunikasi dengan endpoint JSON di `api/` melalui `assets/js/services/api-client.js` (Fase 3).
