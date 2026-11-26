# Gambar

`design.md` memuat 23 URL foto Google Stitch (`lh3.googleusercontent.com`) yang
masih dirujuk langsung oleh halaman agar tampilan tetap sama seperti desain.

`photo-placeholder.svg` adalah aset lokal fallback. `js/main.js` mengganti
gambar dengan file ini jika URL eksternal gagal dimuat, sehingga halaman tidak
menampilkan ikon gambar rusak saat dijalankan tanpa internet.
