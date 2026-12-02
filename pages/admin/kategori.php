<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard(['Admin']);
$pageTitle = 'Kategori Fasilitas';
$activeMenu = 'kategori';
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
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="kategori" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Kategori Fasilitas</h1><p class="secondary">Kelola kategori beserta jenis fasilitas di dalamnya.</p></div>
      <div class="actions"><button class="btn btn-primary" type="button" ><span class="material-symbols-rounded" aria-hidden="true">add</span>Tambah Kategori</button></div>
    </div>
<div class="split">
<div class="card flush"><div class="table-wrap"><table id="tbl-kategori" style="min-width:600px"><thead><tr><th scope='col'>Kategori</th><th scope='col'>Jenis Fasilitas</th><th scope='col'>Barang</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Aktif"><td>Elektronik</td><td>AC, Proyektor, Komputer</td><td>31</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded" aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Kategori Elektronik tidak akan tampil saat petugas menambah barang." data-confirm-title="Nonaktifkan kategori?" data-done="Kategori Elektronik dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Perabot</td><td>Meja, Kursi, Lemari</td><td>9</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded" aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Kategori Perabot tidak akan tampil saat petugas menambah barang." data-confirm-title="Nonaktifkan kategori?" data-done="Kategori Perabot dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Sanitasi</td><td>Kran, Wastafel, Toilet</td><td>5</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded" aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Kategori Sanitasi tidak akan tampil saat petugas menambah barang." data-confirm-title="Nonaktifkan kategori?" data-done="Kategori Sanitasi dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Aktif"><td>Jaringan</td><td>Access Point, Router</td><td>3</td><td><span class="pill aktif">Aktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded" aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Kategori Jaringan tidak akan tampil saat petugas menambah barang." data-confirm-title="Nonaktifkan kategori?" data-done="Kategori Jaringan dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr data-item data-cat="Nonaktif"><td>Fasilitas Lainnya</td><td>Umum</td><td>0</td><td><span class="pill">Nonaktif</span></td><td class="actions"><div class="row"><button type="button" class="icon-btn" aria-label="Edit" title="Edit" ><span class="material-symbols-rounded" aria-hidden="true">edit</span></button><button type="button" class="icon-btn" aria-label="Nonaktifkan" title="Nonaktifkan" data-confirm="Kategori Fasilitas Lainnya tidak akan tampil saat petugas menambah barang." data-confirm-title="Nonaktifkan kategori?" data-done="Kategori Fasilitas Lainnya dinonaktifkan."><span class="material-symbols-rounded" aria-hidden="true">block</span></button></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="5">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div></div>
<form class="card" data-simple data-done="Kategori baru disimpan." novalidate>
  <h2 class="t-headline-sm">Tambah Kategori</h2>
  <div class="field"><label for="f-nama">Nama Kategori</label>
<input class="input" id="f-nama" name="nama" type="text" placeholder="mis. Elektronik" value="" required></div><div class="field"><label for="f-deskripsi">Deskripsi</label>
<input class="input" id="f-deskripsi" name="deskripsi" type="text" placeholder="Keterangan singkat kategori" value=""></div>
  <div class="field"><label for="f-status">Status</label><select class="select" id="f-status" name="status"><option value="">Pilih status</option><option value="Aktif" selected>Aktif</option><option value="Nonaktif">Nonaktif</option></select></div>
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
