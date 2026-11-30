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
<title>Lokasi Kampus | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="lokasi" data-base="../../">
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
<a class="nav-item" href="data-petugas.php"><span class="material-symbols-rounded " aria-hidden="true">engineering</span>Data Petugas</a>
<a class="nav-item" href="kategori.php"><span class="material-symbols-rounded " aria-hidden="true">category</span>Kategori Fasilitas</a>
<a class="nav-item active" href="lokasi.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">location_on</span>Lokasi Kampus</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Admin / Lokasi Kampus</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">D</span>
      <div class="user-meta"><span class="t-label-md">Dewi Lestari</span><span class="t-caption muted">Admin</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Lokasi Kampus</h1><p class="secondary">Kelola gedung, lantai, dan ruangan penempatan barang.</p></div>
      <div class="actions"><button class="btn btn-primary" type="button" ><span class="material-symbols-rounded " aria-hidden="true">add_location_alt</span>Tambah Lokasi</button></div>
    </div>
<div class="split">
<div class="card flush"><div class="table-wrap"><table id="tbl-lokasi" style="min-width:640px"><thead><tr><th scope='col'>Gedung</th><th scope='col'>Lantai</th><th scope='col'>Nama Ruangan</th><th scope='col'>Barang</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Aktif"><td>Gedung A</td><td>1</td><td>Ruang 101</td><td>4</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung A, Ruang 101 tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Ruang 101 dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Gedung A</td><td>2</td><td>Ruang 201</td><td>6</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung A, Ruang 201 tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Ruang 201 dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Gedung B</td><td>1</td><td>Ruang Seminar</td><td>5</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung B, Ruang Seminar tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Ruang Seminar dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Gedung B</td><td>2</td><td>Koridor Lantai 2</td><td>2</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung B, Koridor Lantai 2 tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Koridor Lantai 2 dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Gedung C</td><td>1</td><td>Toilet Pria</td><td>3</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung C, Toilet Pria tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Toilet Pria dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Laboratorium</td><td>1</td><td>Laboratorium Komputer</td><td>20</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Laboratorium, Laboratorium Komputer tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Laboratorium Komputer dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Nonaktif"><td>Gedung D</td><td>1</td><td>Gudang Lama</td><td>0</td><td><span class="pill">Nonaktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded " aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Lokasi Gedung D, Gudang Lama tidak akan tampil di pilihan penempatan barang." data-confirm-title="Nonaktifkan lokasi?" data-done="Lokasi Gudang Lama dinonaktifkan."><span class="material-symbols-rounded " aria-hidden="true">block</span></button></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="6">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div></div>
<form class="card" data-simple data-done="Lokasi baru disimpan." novalidate>
  <h2 class="t-headline-sm">Tambah Lokasi</h2>
  <div class="field"><label for="f-gedung">Gedung</label><select class="select" id="f-gedung" name="gedung" required><option value="">Pilih gedung</option><option value="Gedung A">Gedung A</option><option value="Gedung B">Gedung B</option><option value="Gedung C">Gedung C</option><option value="Gedung D">Gedung D</option><option value="Laboratorium">Laboratorium</option></select></div><div class="field"><label for="f-lantai">Lantai</label>
<input class="input" id="f-lantai" name="lantai" type="text" placeholder="mis. 2" value="" required></div><div class="field"><label for="f-ruangan">Nama Ruangan</label>
<input class="input" id="f-ruangan" name="ruangan" type="text" placeholder="mis. Ruang 203" value="" required></div>
  <div class="form-actions"><button class="btn btn-secondary" type="reset">Batal</button><button class="btn btn-primary" type="submit">Simpan</button></div>
</form>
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
