# Halaman Petugas

Halaman antarmuka role **Petugas** sudah tersedia dan setiap file diawali `Auth::guard(['Petugas'])`. Identitas pengguna aktif dikirim ke JavaScript melalui `Auth::userScript()` sebelum `assets/js/app.js` dimuat.

| File | Keterangan |
|---|---|
| `dashboard.php` | Ringkasan laporan masuk dan data barang |
| `data-barang.php` | Daftar barang/fasilitas yang dikelola |
| `tambah-barang.php` | Form tambah barang |
| `edit-barang.php` | Form ubah barang |
| `daftar-laporan.php` | Seluruh laporan yang masuk |
| `detail-laporan.php` | Verifikasi, penolakan, dan pembaruan status |
| `profil.php` | Profil petugas |

## Konvensi

1. Aset dimuat dari `../../assets/css/style.css` dan `../../assets/js/app.js`.
2. Seluruh tautan internal memakai ekstensi `.php`.
3. Tautan keluar menuju `../auth/logout.php` agar sesi dihancurkan di server.
4. Interaksi tabel, filter, dialog konfirmasi, dan validasi form memakai `assets/js/app.js`; pengolahan data ke backend menyusul pada fase API.
