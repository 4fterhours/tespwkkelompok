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
<title>Data Petugas | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="data-petugas" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Admin</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="manajemen-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Manajemen Laporan</a>
<a class="nav-item" href="data-mahasiswa.php"><span class="material-symbols-rounded " aria-hidden="true">school</span>Data Mahasiswa</a>
<a class="nav-item active" href="data-petugas.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">engineering</span>Data Petugas</a>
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
      <span class="crumb">Admin / Data Petugas</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">D</span>
      <div class="user-meta"><span class="t-label-md">Dewi Lestari</span><span class="t-caption muted">Admin</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Data Petugas</h1><p class="secondary">Kelola akun petugas sarana dan prasarana.</p></div>
      <div class="actions"><button class="btn btn-primary" type="button" ><span class="material-symbols-rounded " aria-hidden="true">person_add</span>Tambah Petugas</button></div>
    </div>
<div data-filter-scope class="stack">
<div class="filters"><div class="searchbox"><span class="material-symbols-rounded " aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari ID, nama, atau email" aria-label="Cari ID, nama, atau email"></div><div class="chips"><button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button><button type="button" class="chip" data-chip="Aktif" aria-pressed="false">Aktif</button><button type="button" class="chip" data-chip="Nonaktif" aria-pressed="false">Nonaktif</button></div></div>
<div class="card flush"><div class="table-wrap"><table id="tbl-petugas" style="min-width:860px"><thead><tr><th scope='col'>ID Petugas</th><th scope='col'>Nama Lengkap</th><th scope='col'>Email</th><th scope='col'>Telepon</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Aktif"><td>PTG-001</td><td>Budi Santoso</td><td>budi.santoso@kampus.ac.id</td><td>0813-2000-1101</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Budi Santoso tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Budi Santoso dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>PTG-002</td><td>Rina Wulandari</td><td>rina.wulandari@kampus.ac.id</td><td>0812-9000-2210</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Rina Wulandari tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Rina Wulandari dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>PTG-003</td><td>Hendra Gunawan</td><td>hendra.gunawan@kampus.ac.id</td><td>0821-5500-3347</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Hendra Gunawan tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Hendra Gunawan dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>PTG-004</td><td>Maya Safitri</td><td>maya.safitri@kampus.ac.id</td><td>0857-1100-4488</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Maya Safitri tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Maya Safitri dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Nonaktif"><td>PTG-005</td><td>Agus Setiawan</td><td>agus.setiawan@kampus.ac.id</td><td>0878-6600-5521</td><td><span class="pill">Nonaktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" data-edit><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Akun Agus Setiawan tidak akan bisa masuk ke sistem sampai diaktifkan kembali." data-confirm-title="Nonaktifkan akun?" data-done="Akun Agus Setiawan dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="6">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>5</span> dari 5 petugas</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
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
