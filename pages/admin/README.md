# Halaman Admin

Halaman antarmuka role **Admin** sudah tersedia dan setiap file diawali `Auth::guard(['Admin'])`. Identitas pengguna aktif dikirim ke JavaScript melalui `Auth::userScript()` sebelum `assets/js/app.js` dimuat.

| File | Keterangan |
|---|---|
| `dashboard.php` | Statistik laporan, jumlah mahasiswa & petugas |
| `manajemen-laporan.php` | Manajemen seluruh laporan |
| `detail-laporan.php` | Detail dan riwayat perubahan status |
| `data-mahasiswa.php` | Daftar akun mahasiswa |
| `data-petugas.php` | Daftar akun petugas |
| `kategori.php` | Pengelolaan kategori fasilitas |
| `lokasi.php` | Pengelolaan lokasi kampus |
| `profil.php` | Profil admin |

## Konvensi

1. Aset dimuat dari `../../assets/css/style.css` dan `../../assets/js/app.js`.
2. Seluruh tautan internal memakai ekstensi `.php`.
3. Tautan keluar menuju `../auth/logout.php` agar sesi dihancurkan di server.
4. Interaksi tabel, filter, dialog konfirmasi, dan validasi form memakai `assets/js/app.js`; pengolahan data ke backend menyusul pada fase API.
