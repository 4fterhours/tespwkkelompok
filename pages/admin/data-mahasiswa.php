<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard(['Admin']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Data Mahasiswa | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="data-mahasiswa" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Admin</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="manajemen-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Manajemen Laporan</a>
<a class="nav-item active" href="data-mahasiswa.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">school</span>Data Mahasiswa</a>
<a class="nav-item" href="data-petugas.php"><span class="material-symbols-rounded " aria-hidden="true">engineering</span>Data Petugas</a>
<a class="nav-item" href="kategori.php"><span class="material-symbols-rounded " aria-hidden="true">category</span>Kategori Fasilitas</a>
<a class="nav-item" href="lokasi.php"><span class="material-symbols-rounded " aria-hidden="true">location_on</span>Lokasi Kampus</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Admin / Data Mahasiswa</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">D</span>
      <div class="user-meta"><span class="t-label-md">Dewi Lestari</span><span class="t-caption muted">Admin</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Data Mahasiswa</h1><p class="secondary">Kelola akun mahasiswa pelapor.</p></div>
      <div class="actions"><button class="btn btn-primary" type="button" ><span class="material-symbols-rounded " aria-hidden="true">person_add</span>Tambah Mahasiswa</button></div>
    </div>
<div data-filter-scope class="stack">
<div class="filters"><div class="searchbox"><span class="material-symbols-rounded " aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari NIM, nama, atau email" aria-label="Cari NIM, nama, atau email"></div><div class="chips"><button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button><button type="button" class="chip" data-chip="Aktif" aria-pressed="false">Aktif</button><button type="button" class="chip" data-chip="Nonaktif" aria-pressed="false">Nonaktif</button></div></div>
<div class="card flush"><div class="table-wrap"><table id="tbl-mahasiswa" style="min-width:860px"><thead><tr><th scope='col'>NIM</th><th scope='col'>Nama Lengkap</th><th scope='col'>Email</th><th scope='col'>Telepon</th><th scope='col'>Terdaftar</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Aktif"><td>2411102001</td><td>Aulia Rahma</td><td>aulia@student.kampus.ac.id</td><td>0812-3456-7801</td><td>12 Agu 2026</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Aulia Rahma tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Aulia Rahma dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>2411102014</td><td>Rizky Ananda</td><td>rizky@student.kampus.ac.id</td><td>0813-2244-1109</td><td>12 Agu 2026</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Rizky Ananda tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Rizky Ananda dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>2411102027</td><td>Siti Nurhaliza</td><td>siti@student.kampus.ac.id</td><td>0857-9001-3321</td><td>13 Agu 2026</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Siti Nurhaliza tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Siti Nurhaliza dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>2411102033</td><td>Dimas Prakoso</td><td>dimas@student.kampus.ac.id</td><td>0821-7788-4412</td><td>14 Agu 2026</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Dimas Prakoso tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Dimas Prakoso dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>2411102045</td><td>Putri Maharani</td><td>putri@student.kampus.ac.id</td><td>0878-1201-6650</td><td>15 Agu 2026</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Putri Maharani tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Putri Maharani dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Nonaktif"><td>2311102088</td><td>Fajar Nugroho</td><td>fajar@student.kampus.ac.id</td><td>0852-3300-9821</td><td>2 Sep 2025</td><td><span class="pill">Nonaktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Fajar Nugroho tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Fajar Nugroho dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="7">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>6</span> dari 1.126 mahasiswa</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
</div>
  </main>
</div>
</div>
<dialog id="confirm-dialog" aria-labelledby="dlg-title">
  <h3 id="dlg-title" data-dialog-title>Konfirmasi tindakan</h3>
  <p data-dialog-text></p>
  <div class="form-actions">
    <button type="button" class="btn btn-secondary" data-dialog-cancel>Batal</button>
    <button type="button" class="btn btn-danger" data-dialog-ok>Ya, lanjutkan</button>
  </div>
</dialog>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
