<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard(['Petugas']);
$pageTitle = 'Data Barang';
$activeMenu = 'data-barang';
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $pageTitle ?> | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css?v=2">
</head>
<body data-page="data-barang" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Data Barang</h1><p class="secondary">Kelola identitas, lokasi penempatan, dan kondisi barang fasilitas.</p></div>
      <div class="actions"><a class="btn btn-primary" href="tambah-barang.php" ><span class="material-symbols-rounded" aria-hidden="true">add</span>Tambah Barang</a></div>
    </div>
<div data-filter-scope class="stack">
<div class="filters"><div class="searchbox"><span class="material-symbols-rounded" aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari kode atau nama barang" aria-label="Cari kode atau nama barang"></div><div class="chips"><button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button><button type="button" class="chip" data-chip="Elektronik" aria-pressed="false">Elektronik</button><button type="button" class="chip" data-chip="Perabot" aria-pressed="false">Perabot</button><button type="button" class="chip" data-chip="Sanitasi" aria-pressed="false">Sanitasi</button><button type="button" class="chip" data-chip="Jaringan" aria-pressed="false">Jaringan</button></div></div>
<div class="card flush"><div class="table-wrap"><table id="tbl-barang" style="min-width:820px"><thead><tr><th scope='col'>Kode</th><th scope='col'>Jenis Fasilitas</th><th scope='col'>Kategori</th><th scope='col'>Lokasi Penempatan</th><th scope='col'>Kondisi</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Elektronik"><td>AC-001</td><td>AC Split 2 PK</td><td>Elektronik</td><td>Gedung A, Ruang 101</td><td><span class="badge sangat-baik"><i></i>Sangat Baik</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang AC-001 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang AC-001 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Elektronik"><td>AC-002</td><td>AC Split 2 PK</td><td>Elektronik</td><td>Gedung A, Ruang 201</td><td><span class="badge buruk"><i></i>Buruk</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang AC-002 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang AC-002 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Elektronik"><td>PRO-001</td><td>Proyektor Epson EB-X400</td><td>Elektronik</td><td>Gedung B, Ruang Seminar</td><td><span class="badge buruk"><i></i>Buruk</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang PRO-001 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang PRO-001 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Elektronik"><td>KOM-001</td><td>Komputer Laboratorium</td><td>Elektronik</td><td>Laboratorium Komputer</td><td><span class="badge baik"><i></i>Baik</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang KOM-001 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang KOM-001 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Sanitasi"><td>SAN-006</td><td>Kran Air Wastafel Sensor</td><td>Sanitasi</td><td>Gedung C, Lantai 1</td><td><span class="badge sangat-baik"><i></i>Sangat Baik</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang SAN-006 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang SAN-006 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Perabot"><td>PRB-014</td><td>Meja Kuliah Kursi Gandeng</td><td>Perabot</td><td>Gedung A, Ruang 201</td><td><span class="badge cukup"><i></i>Cukup</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang PRB-014 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang PRB-014 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Jaringan"><td>JAR-009</td><td>Access Point WiFi Aruba</td><td>Jaringan</td><td>Gedung B, Lantai 2</td><td><span class="badge buruk"><i></i>Buruk</span></td><td class="actions"><div class="row"><a class="icon-btn" href="edit-barang.php" aria-label="Edit barang" title="Edit barang"><span class="material-symbols-rounded" aria-hidden="true">edit</span></a><button type="button" class="icon-btn" aria-label="Nonaktifkan barang" title="Nonaktifkan barang" data-confirm="Barang JAR-009 tidak akan muncul lagi di pilihan laporan mahasiswa." data-confirm-title="Nonaktifkan barang?" data-done="Barang JAR-009 dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="6">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>7</span> dari 48 barang</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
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
