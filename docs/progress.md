# Progres Pengembangan SIPERUSAK

Dokumen ini mencatat perkembangan implementasi fitur SIPERUSAK.

## A. Sudah Selesai

- **Fondasi:** Database (`schema.sql`), Autentikasi (`Auth.php`, `AuthController`), RBAC, `UserModel`.
- **UI:** 24 halaman frontend, Layout terpusat (`sidebar.php`, `topbar.php`).
- **CRUD Kategori & Jenis Fasilitas:** Backend, integrasi UI, dan pengujian browser (Lolos).
- **Keamanan:** PDO Prepared Statements, CSRF, Password hashing (bcrypt), XSS Escaping.
- **Operasi:**
  - CRUD Kategori (Store, Update, Delete Permanen, Deactivate/Activate).
  - CRUD Jenis Fasilitas (Store, Update, Delete Permanen, Deactivate/Activate).
  - Dialog konfirmasi dinamis dengan proteksi tombol (tidak mengirim form sebelum konfirmasi).
- **CRUD Lokasi Kampus:** Backend, integrasi UI, dan pengujian (Lolos).
  - Implementasi:
    - READ lokasi dari database, termasuk lokasi aktif dan nonaktif.
    - CREATE lokasi.
    - UPDATE lokasi.
    - DEACTIVATE dan ACTIVATE.
    - DELETE permanen dengan perlindungan foreign key.
    - Penghitungan barang aktif per lokasi.
    - Validasi kombinasi gedung, lantai, dan ruangan agar tidak duplikat.
    - RBAC Admin dan CSRF.
    - Validasi server-side, validasi ID, status lokasi, dan escaping output.
    - Flash message dan Post/Redirect/Get.
  - Pengujian fungsional:
    - READ: PASS.
    - CREATE: PASS.
    - Validasi duplikasi: PASS.
    - UPDATE: PASS.
    - DEACTIVATE: PASS.
    - Pembatalan dialog Nonaktifkan: PASS.
    - ACTIVATE: PASS.
    - DELETE lokasi tanpa relasi: PASS.
    - Dialog konfirmasi penghapusan: PASS.
  - Pengujian integritas dan keamanan:
    - Penghapusan lokasi yang memiliki barang ditolak: PASS.
    - Penghapusan lokasi yang memiliki laporan ditolak: PASS.
    - POST tanpa token CSRF ditolak: PASS.
    - GET halaman Admin oleh pengguna non-Admin ditolak: PASS.
    - POST controller oleh pengguna non-Admin ditolak: PASS.
- **Accordion Lokasi Kampus & Kategori Fasilitas:**
  - Implementasi tampilan accordion menggunakan native HTML `<details>` dan `<summary>` dengan styling terisolasi via CSS `.saas-accordion` (`.acc-item`, `.acc-header`, `.acc-content`, `.acc-row-item`).
  - **Hierarki Lokasi Kampus:** Gedung → Lantai → Ruangan (Ruangan tampil sebagai baris kompak beserta status, jumlah barang aktif, dan tombol aksi).
  - **Hierarki Kategori Fasilitas:** Kategori → Jenis Fasilitas (Jenis fasilitas tampil sebagai baris kompak beserta tombol aksi).
  - Accordion dalam **kondisi awal tertutup (collapsed)** ketika halaman pertama kali dimuat.
  - Sederhanakan form Jenis Fasilitas dengan menghapus input field Ikon Material Symbols (backend secara otomatis menangani ikon bawaan `build`).
  - Hapus tampilan ikon dari baris daftar Jenis Fasilitas untuk keterbacaan antarmuka yang bersih.
  - **Pengujian Browser:**
    - Lokasi Kampus: 8/8 PASS (Navigasi Gedung/Lantai/Ruangan, Status, Aksi CRUD, Kondisi awal tertutup).
    - Kategori Fasilitas: 9/9 PASS (Navigasi Kategori/Jenis Fasilitas, Status, Form Jenis Fasilitas tanpa field Ikon, Daftar tanpa Ikon, Aksi CRUD, Kondisi awal tertutup).
    - Total: **17/17 skenario PASS**, tanpa temuan.
- **Fase 2: Manajemen Pengguna (Backend & Code Review):** Selesai.
  - CREATE Mahasiswa & Petugas (`store_user`).
  - UPDATE profil Mahasiswa & Petugas (`update_user` — nama, email, NIM/NIP, no_hp; tanpa password/role/status).
  - Aktivasi & Penonaktifan akun (`activate_user`, `deactivate_user`) dengan batasan: hanya Mahasiswa/Petugas, Admin tidak bisa nonaktifkan diri sendiri.
  - Validasi ketat: `postString()` menolak array/objek, trim kondisional (password `trim=false`), UTF-8 validation (`isValidUtf8`, `utf8Strlen`), panjang kolom sesuai schema (nama 100, email 120, nim_nip 20, no_hp 20).
  - Penanganan duplikasi email & NIM/NIP via `translateDuplicate` → `RuntimeException` user-friendly.
  - Role fallback lazy: baca `role` dulu, fallback ke `nama_role` jika kosong.
  - `updateManagedProfile()` mengembalikan `bool`; controller menangkap `false` → flash error.
  - CSRF & redirect aman: `return_to` divalidasi allowlist 5 halaman sebelum CSRF check; gagal CSRF redirect aman.
- **Fase 3: Manajemen Pengguna — Integrasi Frontend (Data Mahasiswa & Data Petugas):**
  - Halaman `pages/admin/data-mahasiswa.php` & `pages/admin/data-petugas.php` terhubung ke database via `UserModel::getByRole()`.
  - Pencarian (GET `search`) & filter status (GET `status`) berfungsi; parameter divalidasi & pertahankan filter via `http_build_query` dengan callback eksplisit mempertahankan string `"0"`.
  - Form CREATE & UPDATE (inline split layout, konsisten `lokasi.php`/`kategori.php`): field lengkap, CSRF, `return_to`, hidden `role` (Mahasiswa/Petugas), password hanya CREATE.
  - Aktivasi/Nonaktifkan via form POST + CSRF + `return_to` + dialog konfirmasi (existing JS).
  - Flash message ditampilkan via `Helper::allFlash()` + escape dengan fallback tipe aman (`$rawFlashType = $flash['type'] ?? 'info'`).
  - Validasi GET: `search` string trim, `status` dalam `STATUS_AKUN_LIST`, `edit` validasi int positif + pembatasan role.
  - **Pengujian Browser (terkonfirmasi):**
    - CREATE Mahasiswa: **PASS**
    - CREATE Petugas: **PASS**
    - UPDATE Mahasiswa: **PASS**
    - UPDATE Petugas: **PASS**
    - Persistensi data setelah refresh: **PASS**
    - Flash success (CREATE/UPDATE): **PASS**
    - Flash error (validasi/duplikat): **PASS**
    - Search Mahasiswa dan Petugas: **PASS**
    - Filter status: **PASS**
    - Pencarian dengan keyword `"0"` pada Data Mahasiswa: **PASS**
    - Pencarian dengan keyword `"0"` pada Data Petugas: **PASS**
    - Keyword `"0"` tetap dipertahankan ketika filter Semua, Aktif, dan Nonaktif dipilih: **PASS**
    - Parameter search dan status tetap dipertahankan dengan benar pada URL: **PASS**
    - CSRF token valid: **PASS**
    - CSRF token palsu (`invalid-token-test`): **PASS** (ditolak, flash error, redirect aman)
    - CSRF token tidak disertakan: **PASS** (ditolak, flash error, redirect aman)
    - CSRF token kosong: **PASS** (ditolak, flash error, redirect aman)
    - CSRF token array (`csrf_token[]=array-token-test`): **PASS** (ditolak, flash error "Token CSRF tidak valid.", redirect ke daftar mahasiswa, data ID 4 tidak berubah)
    - RBAC tanpa login: **PASS** (redirect login + flash error)
    - RBAC sebagai Mahasiswa: **PASS** (redirect dashboard Mahasiswa + flash error)
    - RBAC sebagai Petugas: **PASS** (redirect dashboard Petugas + flash error)
    - Edit menggunakan ID Admin: **PASS** (pesan penolakan "Hanya akun Mahasiswa atau Petugas yang dapat dikelola.")
    - Aktivasi dan penonaktifan akun Mahasiswa/Petugas: **PASS**
  - **Rekapitulasi pengujian CSRF (seluruh skenario PASS):**
    | Skenario | Status |
    | --- | --- |
    | Token CSRF valid | PASS |
    | Token CSRF tidak valid | PASS |
    | Token CSRF tidak disertakan | PASS |
    | Token CSRF kosong | PASS |
    | Token CSRF berbentuk array | PASS |

- **Modul Mahasiswa — Fase 1: Buat Laporan (Backend & Integrasi Halaman):**
  - **F6 — Sinkronisasi preview foto dengan FileList:** Implementasi `Map`-based file reference + `DataTransfer` di `assets/js/app.js` (baris 189–246). Menghapus preview merevisi `fileInput.files` dengan benar, melepas `objectURL`, membersihkan referensi `Map`.
  - **C1 — Pembatasan akses API master data:** Tambahkan `Auth::hasRole(ROLE_MAHASISWA)` pada `api/facility-types.php`, `api/facility-items.php`, `api/locations.php`. Hanya Mahasiswa yang boleh memanggil dropdown jenis fasilitas, lokasi, dan barang.
  - **B5 — Validasi maksimal 5 foto di sisi server + penanganan error upload:** Di `MahasiswaController::storeReport()`:
    - Pre-upload scan menghitung semua file non-`NO_FILE`, menolak >5 sebelum upload dimulai.
    - Cek error `UPLOAD_ERR_*` non-OK/non-NO_FILE; cleanup file yang sudah tersimpan; flash error; redirect.
    - Token idempotensi dipertahankan saat error.
  - **MahasiswaController (`app/controllers/MahasiswaController.php`):** Implementasi `handle()` → `storeReport()` lengkap dengan:
    - Validasi CSRF, idempotensi, field wajib (id_barang, prioritas, deskripsi).
    - Upload foto via `Uploader::store()` (maks 5 MB, ekstensi JPG/PNG/WebP, nama aman).
    - Transaksi database: insert `laporan` + batch insert `foto_laporan`.
    - Cleanup file orphan jika DB gagal.
    - Flash success dengan `kode_laporan` + redirect ke riwayat; flash error + redirect kembali form.
  - **Perbaikan parameter `ReportModel::create()`:** Path foto dikirim sebagai argumen ke-2 (`create(array $data, array $photoPaths)`), bukan di dalam array data utama.
  - **Exception handling & cleanup:** Tangkap `InvalidArgumentException|RuntimeException` dari `Uploader::store()`, hapus foto tersimpan, log error tidak terduga (`Throwable`), flash user-friendly, redirect aman.
  - **Pemanggilan controller di `pages/mahasiswa/buat-laporan.php`:** Tambahkan `(new MahasiswaController())->handle()` saat `POST` sebelum render HTML (baris 10–12).

## B. Sedang Dikerjakan

*(Belum ada pekerjaan yang sedang dikerjakan.)*

## C. Belum Dikerjakan

### Modul Mahasiswa
- [ ] Integrasi data real (`ReportModel`, `FacilityItemModel`) pada halaman mahasiswa (menggantikan `facilities.js`).
- [ ] Integrasi `Uploader` untuk foto bukti laporan.
- [ ] Dashboard statistik dinamis.
- [ ] Riwayat laporan dinamis (halaman masih statis, belum terhubung ke database).

### Modul Petugas
- [ ] Verifikasi laporan (Menunggu → Diverifikasi/Ditolak).
- [ ] Update status laporan (Diproses/Selesai).
- [ ] Manajemen barang fasilitas (`FacilityItemModel`).
- [ ] Assign petugas.

### Modul Admin
- [ ] Manajemen laporan menyeluruh.
- [ ] Dashboard Admin dinamis.
- [ ] Halaman pemantauan Data Barang Admin.

### Infrastruktur & Pengujian
- [ ] Endpoint JSON API (`/api`).
- [ ] Pengujian End-to-End.

## D. Roadmap Pengembangan

1. CRUD Lokasi.
2. Manajemen pengguna (backend selesai, frontend integrasi selesai).
3. Manajemen laporan.
4. Dashboard Admin dinamis.
5. Halaman pemantauan Data Barang Admin.

## E. Status Pengujian Terkini (Modul Mahasiswa - Buat Laporan)

- **PHP syntax check:** Lolos (`php -l` pada `pages/mahasiswa/buat-laporan.php`, `app/controllers/MahasiswaController.php`, `api/*.php`).
- **JavaScript syntax check:** Lolos (`node --check assets/js/app.js`).
- **Upload foto melalui browser:** Pengguna mengonfirmasi file masuk ke folder upload.
- **Penyimpanan relasi foto dan laporan di database:** Belum diverifikasi.
- **Integrasi riwayat laporan Mahasiswa:** Belum dikerjakan, halaman masih statis.
- **Pengujian end-to-end:** Belum selesai.
