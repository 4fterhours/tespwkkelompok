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

## B. Sedang Dikerjakan

- **CRUD Lokasi Kampus:** Backend dan integrasi UI selesai; pengujian browser masih perlu.
  - Sudah diimplementasikan:
    - READ lokasi dari database, termasuk lokasi aktif dan nonaktif.
    - CREATE lokasi baru.
    - UPDATE data lokasi.
    - DEACTIVATE dan ACTIVATE lokasi.
    - DELETE permanen dengan perlindungan foreign key.
    - Penghitungan jumlah barang aktif per lokasi.
    - Validasi duplikasi kombinasi gedung, lantai, dan ruangan.
    - CSRF, RBAC Admin, validasi server-side, PRG, dan escaping output.
    - Validasi ID dan status lokasi.
  - Pemeriksaan kode:
    - PHP lint ketiga file: berhasil.
    - Node syntax check: berhasil.
    - Git diff check: berhasil.
  - Belum diuji melalui browser:
    - READ dan tampilan tabel.
    - CREATE dan validasi duplikasi.
    - UPDATE.
    - DEACTIVATE dan ACTIVATE serta dialog konfirmasi.
    - DELETE lokasi tanpa relasi.
    - Perlindungan FK untuk lokasi yang mempunyai barang atau laporan.
    - CSRF dan RBAC.

## C. Belum Dikerjakan

### Modul Mahasiswa
- [ ] Integrasi data real (`ReportModel`, `FacilityItemModel`) pada halaman mahasiswa (menggantikan `facilities.js`).
- [ ] Integrasi `Uploader` untuk foto bukti laporan.
- [ ] Dashboard statistik dinamis.

### Modul Petugas
- [ ] Verifikasi laporan (Menunggu → Diverifikasi/Ditolak).
- [ ] Update status laporan (Diproses/Selesai).
- [ ] Manajemen barang fasilitas (`FacilityItemModel`).
- [ ] Assign petugas.

### Modul Admin
- [ ] Manajemen pengguna (mahasiswa & petugas).
- [ ] Manajemen laporan menyeluruh.
- [ ] Dashboard Admin dinamis.
- [ ] Halaman pemantauan Data Barang Admin.

### Infrastruktur & Pengujian
- [ ] Endpoint JSON API (`/api`).
- [ ] Pengujian End-to-End.

## D. Roadmap Pengembangan

1. CRUD Lokasi.
2. Manajemen pengguna.
3. Manajemen laporan.
4. Dashboard Admin dinamis.
5. Halaman pemantauan Data Barang Admin.
