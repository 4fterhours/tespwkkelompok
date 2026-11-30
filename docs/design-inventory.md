# Inventaris Desain Google Stitch — SIPERUSAK

Dokumen ini adalah checklist pemisahan `design.md` (18.855 baris) dan `design(1).md` (894 baris) menjadi struktur frontend. Audit dilakukan terhadap seluruh isi kedua dokumen; tidak ada bagian yang diabaikan.

## Ringkasan audit

| Item | Jumlah |
|---|---:|
| Blok desain lengkap (`<!DOCTYPE html>`) di `design.md` | 55 |
| Blok desain lengkap di `design(1).md` (tambahan) | 2 |
| Total blok desain Google Stitch | 57 |
| Halaman implementasi unik (termasuk peran berbeda) | 32 |
| Pasangan desain desktop + mobile yang digabung jadi 1 halaman responsif | 25 |
| Desain hanya desktop (6 halaman mahasiswa + 1 variasi login) | 7 |
| File CSS utilitas hasil kompilasi (1 per varian) | 57 |
| File JavaScript spesifik halaman | 26 |
| File JavaScript bersama (`main.js`, `navigation.js`) | 2 |

Dua desain **Masuk** desktop dipertahankan sebagai dua halaman karena keduanya bukan variasi ukuran layar, melainkan dua komposisi berbeda: `login.html` (kartu auth ringkas + mobile) dan `login-institutional.html` (dua kolom dengan panel institusional). Halaman dengan fungsi sama tetapi peran berbeda (mahasiswa/petugas/admin) juga sengaja dipisah karena PRD menetapkan hak akses dan konten yang berbeda.

## Daftar halaman implementasi

| # | Halaman | File HTML | Varian desain (baris di `design.md`) | CSS | JavaScript | Status |
|---:|---|---|---|---|---|---|
| 1 | Beranda — SIPERUSAK | [`html/beranda.html`](../html/beranda.html) | Desktop: “Beranda” (baris 629); Mobile: “Beranda (Mobile)” (baris 1400) | `css/pages/beranda-desktop.css`, `css/pages/beranda-mobile.css` | — (tanpa interaksi khusus) | Selesai |
| 2 | Masuk — SIPERUSAK | [`html/login.html`](../html/login.html) | Desktop: “Masuk” (baris 2383); Mobile: “Masuk (Mobile)” (baris 2229) | `css/pages/login-desktop.css`, `css/pages/login-mobile.css` | `js/pages/login.js` | Selesai |
| 3 | Masuk — Portal Institutional | [`html/login-institutional.html`](../html/login-institutional.html) | Desktop: “Masuk (Desktop)” (baris 2657) | `css/pages/login-institutional-desktop.css` | — (tanpa interaksi khusus) | Selesai (variasi desktop alternatif) |
| 4 | Registrasi Mahasiswa — SIPERUSAK | [`html/registrasi.html`](../html/registrasi.html) | Desktop: “Daftar Mahasiswa” (baris 650); Mobile: “Daftar Mahasiswa (Mobile)” (baris 1716) | `css/pages/registrasi-desktop.css`, `css/pages/registrasi-mobile.css` | `js/pages/registrasi.js` | Selesai |
| 5 | Dashboard Mahasiswa — SIPERUSAK | [`html/mahasiswa/dashboard.html`](../html/mahasiswa/dashboard.html) | Desktop: “Dashboard Mahasiswa” (baris 2) | `css/pages/m-dashboard-desktop.css` | — (tanpa interaksi khusus) | Selesai |
| 6 | Buat Laporan — SIPERUSAK | [`html/mahasiswa/buat-laporan.html`](../html/mahasiswa/buat-laporan.html) | Desktop: “Buat Laporan” (baris 677) | `css/pages/m-buat-laporan-desktop.css` | `js/pages/m-buat-laporan.js` | Selesai |
| 7 | Daftar Fasilitas — SIPERUSAK | [`html/mahasiswa/daftar-fasilitas.html`](../html/mahasiswa/daftar-fasilitas.html) | Desktop: “Daftar Fasilitas” (baris 1018) | `css/pages/m-daftar-fasilitas-desktop.css` | `js/pages/m-daftar-fasilitas.js` | Selesai |
| 8 | Riwayat Laporan — SIPERUSAK | [`html/mahasiswa/riwayat-laporan.html`](../html/mahasiswa/riwayat-laporan.html) | Desktop: “Riwayat Laporan” (baris 221) | `css/pages/m-riwayat-laporan-desktop.css` | — (tanpa interaksi khusus) | Selesai |
| 9 | Detail Laporan — SIPERUSAK | [`html/mahasiswa/detail-laporan.html`](../html/mahasiswa/detail-laporan.html) | Desktop: “Detail Laporan” (baris 1890) | `css/pages/m-detail-laporan-desktop.css` | `js/pages/m-detail-laporan.js` | Selesai |
| 10 | Profil Mahasiswa — SIPERUSAK | [`html/mahasiswa/profil.html`](../html/mahasiswa/profil.html) | Desktop: “Profil” (baris 2536) | `css/pages/m-profil-desktop.css` | `js/pages/m-profil.js` | Selesai |
| 11 | Dashboard Petugas — SIPERUSAK | [`html/petugas/dashboard.html`](../html/petugas/dashboard.html) | Desktop: “Dashboard Petugas” (baris 2837); Mobile: “Dashboard Petugas (Mobile)” (baris 3328) | `css/pages/p-dashboard-desktop.css`, `css/pages/p-dashboard-mobile.css` | `js/pages/p-dashboard.js` | Selesai |
| 12 | Data Barang — SIPERUSAK | [`html/petugas/data-barang.html`](../html/petugas/data-barang.html) | Desktop: “Daftar Barang (Desktop)” (baris 3736); Mobile: “Daftar Barang (Mobile)” (baris 4896) | `css/pages/p-data-barang-desktop.css`, `css/pages/p-data-barang-mobile.css` | `js/pages/p-data-barang.js` | Selesai |
| 13 | Tambah Barang — SIPERUSAK | [`html/petugas/tambah-barang.html`](../html/petugas/tambah-barang.html) | Desktop: “Tambah Barang (Desktop)” (baris 4363); Mobile: “Tambah Barang (Mobile)” (baris 4677) | `css/pages/p-tambah-barang-desktop.css`, `css/pages/p-tambah-barang-mobile.css` | `js/pages/p-tambah-barang.js` | Selesai |
| 14 | Edit Barang — SIPERUSAK | [`html/petugas/edit-barang.html`](../html/petugas/edit-barang.html) | Desktop: “Edit Barang (Desktop)” (baris 5196); Mobile: “Edit Barang (Mobile)” (baris 7812) | `css/pages/p-edit-barang-desktop.css`, `css/pages/p-edit-barang-mobile.css` | `js/pages/p-edit-barang.js` | Selesai |
| 15 | Detail Laporan — SIPERUSAK | [`html/petugas/detail-laporan.html`](../html/petugas/detail-laporan.html) | Desktop: “Detail Laporan (Desktop)” (baris 5522); Mobile: “Detail Laporan (Mobile)” (baris 6124) | `css/pages/p-detail-laporan-desktop.css`, `css/pages/p-detail-laporan-mobile.css` | `js/pages/p-detail-laporan.js` | Selesai |
| 16 | Profil Petugas — SIPERUSAK | [`html/petugas/profil.html`](../html/petugas/profil.html) | Desktop: “Profil Petugas (Desktop)” (baris 6428); Mobile: “Profil Petugas (Mobile)” (baris 6720) | `css/pages/p-profil-desktop.css`, `css/pages/p-profil-mobile.css` | — (tanpa interaksi khusus) | Selesai |
| 17 | Daftar Laporan Petugas — SIPERUSAK | [`html/petugas/daftar-laporan.html`](../html/petugas/daftar-laporan.html) | Desktop: “Daftar Laporan Petugas” (`design(1).md`, baris 7); Mobile: “Daftar Laporan Petugas Mobile” (`design(1).md`, baris 498) | `css/pages/p-daftar-laporan-desktop.css`, `css/pages/p-daftar-laporan-mobile.css` | `js/pages/p-daftar-laporan.js` | Selesai (desain tambahan) |
| 18 | Dashboard Admin — SIPERUSAK | [`html/admin/dashboard.html`](../html/admin/dashboard.html) | Desktop: “Dashboard Admin (Desktop)” (baris 6929); Mobile: “Dashboard Admin (Mobile)” (baris 7438) | `css/pages/a-dashboard-desktop.css`, `css/pages/a-dashboard-mobile.css` | — (tanpa interaksi khusus) | Selesai |
| 19 | Kelola Pengguna — SIPERUSAK | [`html/admin/kelola-pengguna.html`](../html/admin/kelola-pengguna.html) | Desktop: “Daftar Pengguna Desktop” (baris 8103); Mobile: “Daftar Pengguna Mobile” (baris 9102) | `css/pages/a-kelola-pengguna-desktop.css`, `css/pages/a-kelola-pengguna-mobile.css` | `js/pages/a-kelola-pengguna.js` | Selesai |
| 20 | Tambah Pengguna — SIPERUSAK | [`html/admin/tambah-pengguna.html`](../html/admin/tambah-pengguna.html) | Desktop: “Tambah Pengguna Desktop” (baris 8697); Mobile: “Tambah Pengguna Mobile” (baris 9525) | `css/pages/a-tambah-pengguna-desktop.css`, `css/pages/a-tambah-pengguna-mobile.css` | `js/pages/a-tambah-pengguna.js` | Selesai |
| 21 | Edit Pengguna — SIPERUSAK | [`html/admin/edit-pengguna.html`](../html/admin/edit-pengguna.html) | Desktop: “Edit Pengguna Desktop” (baris 11481); Mobile: “Edit Pengguna Mobile” (baris 11851) | `css/pages/a-edit-pengguna-desktop.css`, `css/pages/a-edit-pengguna-mobile.css` | `js/pages/a-edit-pengguna.js` | Selesai |
| 22 | Kategori Fasilitas — SIPERUSAK | [`html/admin/kategori-fasilitas.html`](../html/admin/kategori-fasilitas.html) | Desktop: “Daftar Kategori Fasilitas Desktop” (baris 12121); Mobile: “Daftar Kategori Fasilitas Mobile” (baris 9781) | `css/pages/a-kategori-fasilitas-desktop.css`, `css/pages/a-kategori-fasilitas-mobile.css` | `js/pages/a-kategori-fasilitas.js` | Selesai |
| 23 | Tambah Kategori Fasilitas — SIPERUSAK | [`html/admin/tambah-kategori.html`](../html/admin/tambah-kategori.html) | Desktop: “Tambah Kategori Fasilitas Desktop” (baris 11046); Mobile: “Tambah Kategori Fasilitas Mobile” (baris 10189) | `css/pages/a-tambah-kategori-desktop.css`, `css/pages/a-tambah-kategori-mobile.css` | `js/pages/a-tambah-kategori.js` | Selesai |
| 24 | Edit Kategori Fasilitas — SIPERUSAK | [`html/admin/edit-kategori.html`](../html/admin/edit-kategori.html) | Desktop: “Edit Kategori Fasilitas Desktop” (baris 10447); Mobile: “Edit Kategori Fasilitas Mobile” (baris 10816) | `css/pages/a-edit-kategori-desktop.css`, `css/pages/a-edit-kategori-mobile.css` | `js/pages/a-edit-kategori.js` | Selesai |
| 25 | Lokasi Kampus — SIPERUSAK | [`html/admin/lokasi-kampus.html`](../html/admin/lokasi-kampus.html) | Desktop: “Daftar Lokasi Kampus Desktop” (baris 12615); Mobile: “Daftar Lokasi Kampus Mobile” (baris 13155) | `css/pages/a-lokasi-kampus-desktop.css`, `css/pages/a-lokasi-kampus-mobile.css` | `js/pages/a-lokasi-kampus.js` | Selesai |
| 26 | Tambah Lokasi Kampus — SIPERUSAK | [`html/admin/tambah-lokasi.html`](../html/admin/tambah-lokasi.html) | Desktop: “Tambah Lokasi Kampus Desktop” (baris 13736); Mobile: “Tambah Lokasi Kampus Mobile” (baris 14057) | `css/pages/a-tambah-lokasi-desktop.css`, `css/pages/a-tambah-lokasi-mobile.css` | `js/pages/a-tambah-lokasi.js` | Selesai |
| 27 | Edit Lokasi Kampus — SIPERUSAK | [`html/admin/edit-lokasi.html`](../html/admin/edit-lokasi.html) | Desktop: “Edit Lokasi Kampus Desktop” (baris 13448); Mobile: “Edit Lokasi Kampus Mobile” (baris 14240) | `css/pages/a-edit-lokasi-desktop.css`, `css/pages/a-edit-lokasi-mobile.css` | `js/pages/a-edit-lokasi.js` | Selesai |
| 28 | Data Barang — SIPERUSAK Admin | [`html/admin/data-barang.html`](../html/admin/data-barang.html) | Desktop: “Data Barang Desktop” (baris 14445); Mobile: “Data Barang Mobile” (baris 17719) | `css/pages/a-data-barang-desktop.css`, `css/pages/a-data-barang-mobile.css` | `js/pages/a-data-barang.js` | Selesai |
| 29 | Daftar Laporan — SIPERUSAK Admin | [`html/admin/daftar-laporan.html`](../html/admin/daftar-laporan.html) | Desktop: “Daftar Laporan Desktop” (baris 15134); Mobile: “Daftar Laporan Mobile” (baris 17168) | `css/pages/a-daftar-laporan-desktop.css`, `css/pages/a-daftar-laporan-mobile.css` | `js/pages/a-daftar-laporan.js` | Selesai |
| 30 | Detail Laporan — SIPERUSAK Admin | [`html/admin/detail-laporan.html`](../html/admin/detail-laporan.html) | Desktop: “Detail Laporan Desktop” (baris 15827); Mobile: “Detail Laporan Mobile” (baris 18528) | `css/pages/a-detail-laporan-desktop.css`, `css/pages/a-detail-laporan-mobile.css` | `js/pages/a-detail-laporan.js` | Selesai |
| 31 | Riwayat Laporan — SIPERUSAK Admin | [`html/admin/riwayat-laporan.html`](../html/admin/riwayat-laporan.html) | Desktop: “Riwayat Laporan Desktop” (baris 16218); Mobile: “Riwayat Laporan Mobile” (baris 18123) | `css/pages/a-riwayat-laporan-desktop.css`, `css/pages/a-riwayat-laporan-mobile.css` | `js/pages/a-riwayat-laporan.js` | Selesai |
| 32 | Profil Admin — SIPERUSAK | [`html/admin/profil.html`](../html/admin/profil.html) | Desktop: “Profil Admin Desktop” (baris 16888); Mobile: “Profil Admin Mobile” (baris 18523) | `css/pages/a-profil-desktop.css`, `css/pages/a-profil-mobile.css` | `js/pages/a-profil.js` | Selesai |

Semua halaman juga memakai `css/variables.css`, `css/global.css`, `css/components.css`, `js/main.js`, dan `js/navigation.js`.

## Cakupan per desain (55 blok)

| Baris | Nama blok `design.md` | Variasi | Halaman hasil |
|---:|---|---|---|
| 2 | Dashboard Mahasiswa | Desktop | `html/mahasiswa/dashboard.html` |
| 221 | Riwayat Laporan | Desktop | `html/mahasiswa/riwayat-laporan.html` |
| 629 | Beranda | Desktop | `html/beranda.html` |
| 650 | Daftar Mahasiswa | Desktop | `html/registrasi.html` |
| 677 | Buat Laporan | Desktop | `html/mahasiswa/buat-laporan.html` |
| 1018 | Daftar Fasilitas | Desktop | `html/mahasiswa/daftar-fasilitas.html` |
| 1400 | Beranda (Mobile) | Mobile | `html/beranda.html` |
| 1716 | Daftar Mahasiswa (Mobile) | Mobile | `html/registrasi.html` |
| 1890 | Detail Laporan | Desktop | `html/mahasiswa/detail-laporan.html` |
| 2229 | Masuk (Mobile) | Mobile | `html/login.html` |
| 2383 | Masuk | Desktop | `html/login.html` |
| 2536 | Profil | Desktop | `html/mahasiswa/profil.html` |
| 2657 | Masuk (Desktop) | Desktop | `html/login-institutional.html` |
| 2837 | Dashboard Petugas | Desktop | `html/petugas/dashboard.html` |
| 3328 | Dashboard Petugas (Mobile) | Mobile | `html/petugas/dashboard.html` |
| 3736 | Daftar Barang (Desktop) | Desktop | `html/petugas/data-barang.html` |
| 4363 | Tambah Barang (Desktop) | Desktop | `html/petugas/tambah-barang.html` |
| 4677 | Tambah Barang (Mobile) | Mobile | `html/petugas/tambah-barang.html` |
| 4896 | Daftar Barang (Mobile) | Mobile | `html/petugas/data-barang.html` |
| 5196 | Edit Barang (Desktop) | Desktop | `html/petugas/edit-barang.html` |
| 5522 | Detail Laporan (Desktop) | Desktop | `html/petugas/detail-laporan.html` |
| 6124 | Detail Laporan (Mobile) | Mobile | `html/petugas/detail-laporan.html` |
| 6428 | Profil Petugas (Desktop) | Desktop | `html/petugas/profil.html` |
| 6720 | Profil Petugas (Mobile) | Mobile | `html/petugas/profil.html` |
| 6929 | Dashboard Admin (Desktop) | Desktop | `html/admin/dashboard.html` |
| 7438 | Dashboard Admin (Mobile) | Mobile | `html/admin/dashboard.html` |
| 7812 | Edit Barang (Mobile) | Mobile | `html/petugas/edit-barang.html` |
| 8103 | Daftar Pengguna Desktop | Desktop | `html/admin/kelola-pengguna.html` |
| 8697 | Tambah Pengguna Desktop | Desktop | `html/admin/tambah-pengguna.html` |
| 9102 | Daftar Pengguna Mobile | Mobile | `html/admin/kelola-pengguna.html` |
| 9525 | Tambah Pengguna Mobile | Mobile | `html/admin/tambah-pengguna.html` |
| 9781 | Daftar Kategori Fasilitas Mobile | Mobile | `html/admin/kategori-fasilitas.html` |
| 10189 | Tambah Kategori Fasilitas Mobile | Mobile | `html/admin/tambah-kategori.html` |
| 10447 | Edit Kategori Fasilitas Desktop | Desktop | `html/admin/edit-kategori.html` |
| 10816 | Edit Kategori Fasilitas Mobile | Mobile | `html/admin/edit-kategori.html` |
| 11046 | Tambah Kategori Fasilitas Desktop | Desktop | `html/admin/tambah-kategori.html` |
| 11481 | Edit Pengguna Desktop | Desktop | `html/admin/edit-pengguna.html` |
| 11851 | Edit Pengguna Mobile | Mobile | `html/admin/edit-pengguna.html` |
| 12121 | Daftar Kategori Fasilitas Desktop | Desktop | `html/admin/kategori-fasilitas.html` |
| 12615 | Daftar Lokasi Kampus Desktop | Desktop | `html/admin/lokasi-kampus.html` |
| 13155 | Daftar Lokasi Kampus Mobile | Mobile | `html/admin/lokasi-kampus.html` |
| 13448 | Edit Lokasi Kampus Desktop | Desktop | `html/admin/edit-lokasi.html` |
| 13736 | Tambah Lokasi Kampus Desktop | Desktop | `html/admin/tambah-lokasi.html` |
| 14057 | Tambah Lokasi Kampus Mobile | Mobile | `html/admin/tambah-lokasi.html` |
| 14240 | Edit Lokasi Kampus Mobile | Mobile | `html/admin/edit-lokasi.html` |
| 14445 | Data Barang Desktop | Desktop | `html/admin/data-barang.html` |
| 15134 | Daftar Laporan Desktop | Desktop | `html/admin/daftar-laporan.html` |
| 15827 | Detail Laporan Desktop | Desktop | `html/admin/detail-laporan.html` |
| 16218 | Riwayat Laporan Desktop | Desktop | `html/admin/riwayat-laporan.html` |
| 16888 | Profil Admin Desktop | Desktop | `html/admin/profil.html` |
| 17168 | Daftar Laporan Mobile | Mobile | `html/admin/daftar-laporan.html` |
| 17719 | Data Barang Mobile | Mobile | `html/admin/data-barang.html` |
| 18123 | Riwayat Laporan Mobile | Mobile | `html/admin/riwayat-laporan.html` |
| 18523 | Profil Admin Mobile | Mobile | `html/admin/profil.html` |
| 18528 | Detail Laporan Mobile | Mobile | `html/admin/detail-laporan.html` |

| 7 (`design(1).md`) | Daftar Laporan Petugas — Desktop | Desktop | `html/petugas/daftar-laporan.html` |
| 498 (`design(1).md`) | Daftar Laporan Petugas — Mobile | Mobile | `html/petugas/daftar-laporan.html` |

## Dependensi dan aset

- **Font:** Plus Jakarta Sans dan Material Symbols Outlined melalui Google Fonts (sesuai ekspor Stitch).
- **CSS:** seluruh utilitas Tailwind dari ekspor dikompilasi menjadi CSS statis per varian; tidak ada CDN Tailwind, tidak ada proses build saat menjalankan XAMPP.
- **JavaScript:** native (ES5/ES2015), tanpa library; logika asli dari blok `<script>` dipindahkan ke `js/pages/`. Desain tambahan tidak memuat `<script>`, sehingga `js/pages/p-daftar-laporan.js` hanya berisi interaksi ringan yang ditandai di desain (pencarian, filter status/prioritas, reset, dan cetak).
- **Gambar:** 23 URL foto `lh3.googleusercontent.com` dari desain tetap dirujuk langsung; `assets/images/photo-placeholder.svg` dipakai sebagai fallback lokal bila foto tidak dapat dimuat.
- **Backend:** belum ada. Form dan tombol memakai perilaku visual dari desain, bukan pengiriman data.

## Catatan / batasan

- `design.md` tidak memuat desain **Daftar Laporan Petugas**. Desain tambahan kini tersedia di `design(1).md` dan diimplementasikan sebagai `html/petugas/daftar-laporan.html`; seluruh tautan “Daftar Laporan” pada sidebar/bottom-nav Petugas telah diarahkan ke halaman tersebut. Navigasi Admin sengaja tidak diubah.
- Sebagai kelanjutan PRD (Tahap 2), file dapat diganti `.php` tanpa mengubah struktur folder, nama kelas, atau path aset.
- Keduanya desktop dan mobile hadir dalam satu file dan dibedakan pada breakpoint 768px; tombol, kartu, tabel, dan timeline dari kedua versi tetap tersimpan di markup. Ini juga berlaku untuk desain tambahan Daftar Laporan Petugas.
- Tombol **Lihat Detail** di desain tambahan mengarah ke `html/petugas/detail-laporan.html` (halaman Petugas), bukan ke halaman Admin.

## Revisi frontend — penilaian kualitas & UI minimalis (2026-11-26)

Revisi ini mempertahankan struktur 32 halaman, pembagian role, navigasi, komponen, dan pola desktop/mobile hasil konversi Stitch. Tidak ada halaman Detail Barang terpisah; informasi kualitas ditampilkan pada daftar barang/fasilitas dan bagian fasilitas di Detail Laporan.

### Atribut kualitas barang

- Skala dummy konsisten: **5 Sangat Baik, 4 Baik, 3 Cukup, 2 Kurang, 1 Buruk**. Tampilan memakai bintang terisi + nilai dan label.
- Kolom/row Kualitas ditambahkan pada daftar Petugas dan Admin; Mahasiswa melihatnya di Daftar Fasilitas. Detail Laporan Petugas, Admin, dan Mahasiswa menampilkan kualitas fasilitas terkait.
- Form Tambah/Edit Barang menyediakan radio 1–5, nilai awal 3 (Tambah) dan 2 (Edit), label pilihan aktif, serta sinkronisasi nilai desktop/mobile.
- Kualitas tetap terpisah dari Kondisi (Baik, Rusak, Perlu Perawatan); tidak ada database/backend.
- Implementasi bersama: `js/quality.js` dan gaya di `css/components.css`.

### Penyederhanaan UI

Audit ulang mencakup seluruh halaman Beranda/auth, Dashboard ketiga role, Data Barang, Daftar/Detail Laporan, Profil, serta halaman admin pengelolaan lain. Teks instruksi/deskripsi panjang, catatan tata kelola berulang, subtitle yang mengulang judul, dan label berlebihan dipangkas atau diringkas; informasi operasional penting tetap dipertahankan.

Halaman yang menerima penyederhanaan teks: `html/beranda.html`, `html/login.html`, `html/login-institutional.html`, `html/registrasi.html`, seluruh 6 halaman `html/mahasiswa/`, seluruh 7 halaman `html/petugas/`, dan seluruh 15 halaman `html/admin/` (32 halaman total).

### Perubahan file dan validasi

- HTML: 32 halaman di `html/` untuk teks minimalis; delapan halaman terkait item/laporan juga memuat kolom, rating, atau pilihan kualitas.
- CSS: `css/components.css` menambahkan gaya rating bintang dan pilihan kualitas.
- JavaScript: `js/quality.js` baru; halaman Tambah/Edit Barang memuat skrip tersebut.
- Dokumen sumber `README.md`, `PRD.md`, `design.md`, dan `design(1).md` tidak diubah. Tidak ada halaman Detail Barang khusus.
- Validasi statis: 33 dokumen HTML (termasuk root), 60 CSS, 29 JS; pemeriksaan sintaks JS, referensi aset lokal, ID duplikat, dan batasan CDN/inline lolos.
- jsdom: 32 halaman, 163 interaksi/handler, tanpa kegagalan. Uji kualitas memverifikasi nilai dan label pada kedua varian form, sinkronisasi desktop/mobile, rating per item, serta kondisi terpisah.
- Audit navigasi membandingkan seluruh tujuan tautan lokal sebelum/sesudah; tidak ada tujuan berubah. HTTP lokal: 35 URL halaman/aset mengembalikan 200.
- Responsivitas dipertahankan melalui varian CSS desktop/mobile dan breakpoint proyek (768px), serta kontrol kualitas paralel tersinkronisasi. Uji visual browser/headless tidak dijalankan.

## Standardisasi shell dashboard — sidebar, navigasi, topbar (2026-11-26)

### Audit sebelum revisi

Audit meliputi 28 halaman dashboard (Mahasiswa 6, Petugas 7, Admin 15), semua sidebar desktop, variasi mobile yang tersedia, serta topbar dan navigasi aktif. Temuan awal:

| Komponen | Inkonsistensi yang ditemukan |
|---|---|
| Lebar sidebar desktop | Mahasiswa 230px; Petugas 256px (`w-64`) dan 260px; Admin 260px. |
| Brand/logo | Kotak mark 32px, 36px, dan 40px; Mahasiswa memakai ikon gedung sedangkan role lain memakai monogram “S”; padding area brand bervariasi. Tidak ada aset logo SIPERUSAK khusus dalam `assets/images/` (isinya hanya README dan `photo-placeholder.svg`). |
| Tombol menu | Kombinasi tinggi/padding, gap ikon-teks, radius, font 14–16px, border kiri, shadow, dan warna active berbeda. Jarak menu juga bervariasi. |
| Topbar | Tinggi memakai 64px, tetapi offset kiri 230/256/260px dan padding horizontal 16/24/32px; dekorasi shadow/blur dan alignment berbeda. |
| Mobile | Drawer Petugas dan bottom navigation berbeda antar halaman dalam ukuran, bayangan, active state, dan spacing; menu tetap berbeda sesuai role. |
| Active state | Ada halaman Profil Mahasiswa yang menandai Daftar Fasilitas; link Buat Laporan Mahasiswa belum memiliki `aria-current`. |

### Standar bersama yang diterapkan

- Token baru di `css/variables.css`: sidebar 260px, topbar/brand 64px, item menu 40px, gap menu 4px, radius menu/kontrol 8px, radius kartu 12px.
- Satu stylesheet bersama `css/components.css` mengatur semua sidebar desktop: lebar dan alignment konten 260px, border sederhana, area brand 64px, mark 36×36px, menu 40px, padding 12px, gap ikon-teks 10px, ikon 20px, font 14px, radius 8px, serta hover/focus/active yang tidak mengubah dimensi.
- Karena tidak ada file logo resmi, monogram “S” yang sudah dipakai proyek diseragamkan pada area brand Mahasiswa dan drawer mobile Petugas; wordmark dan sublabel juga diseragamkan. Tidak ada aset gambar/ikon alternatif yang dibuat.
- Semua topbar dashboard memakai tinggi 64px, offset konten 260px, padding horizontal 24px, background dan border standar. Drawer mobile mempertahankan overlay/fungsi, tetapi lebar panel dibatasi dengan standar 280px/85vw.
- Bottom navigation mobile memperoleh ukuran kontrol dan state aktif/fokus konsisten; menu/hak akses tiap role tidak digabung.
- Baseline bersama juga merapikan padding tabel, fokus kontrol, radius kartu, tombol, dan shadow dekoratif yang tidak perlu. Input, halaman, role, dummy data, dan logika tetap menggunakan HTML/CSS/JS proyek.
- Perbaikan active state Mahasiswa dilakukan tanpa mengubah tujuan tautan. Tidak ada tujuan navigasi yang diganti.

### Validasi dan batasan visual

- CSSOM/jsdom memeriksa seluruh 28 halaman desktop dan 178 link sidebar. Nilai computed CSS yang konsisten: lebar sidebar 260px; mark 36×36px; tinggi menu 40px; padding menu 0 12px; jarak ikon-teks 10px; radius 8px; font Plus Jakarta Sans 14px; gap antar menu 4px; topbar 64px dan offset kiri 260px. Setiap halaman memiliki tepat satu link aktif.
- Audit tetap mencakup konfigurasi responsif proyek (breakpoint 768px), tetapi **screenshot comparison tidak berhasil dijalankan**. Chromium headless dicoba, namun runtime sandbox tidak memiliki `libnspr4.so`, `libnss3.so`, dan `libnssutil3.so`. Karena itu tidak ada klaim verifikasi visual screenshot; ukuran desktop/mobile yang disebut di atas adalah hasil pemeriksaan computed CSS, bukan visual browser.
- Perubahan fitur rating sebelumnya tetap dipertahankan. Uji statis/jsdom, interaksi, validasi tautan/asset, serta HTTP lokal dijalankan kembali setelah perubahan ini; 36 URL halaman/aset merespons 200.
