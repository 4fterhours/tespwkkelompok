<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);

$pageTitle = 'Daftar Fasilitas';
$activeMenu = 'fasilitas';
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
<body data-page="fasilitas" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Daftar Fasilitas</h1><p class="secondary">Jelajahi barang terdaftar dan laporkan jika ada kerusakan.</p></div>
    </div>
    <div data-filter-scope class="stack">
        <div class="filters">
            <div class="searchbox"><span class="material-symbols-rounded" aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari nama barang atau kode inventaris" aria-label="Cari nama barang atau kode inventaris"></div>
            <div class="chips">
                <button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button>
                <button type="button" class="chip" data-chip="Elektronik" aria-pressed="false">Elektronik</button>
                <button type="button" class="chip" data-chip="Perabot" aria-pressed="false">Perabot</button>
                <button type="button" class="chip" data-chip="Sanitasi" aria-pressed="false">Sanitasi</button>
                <button type="button" class="chip" data-chip="Jaringan" aria-pressed="false">Jaringan</button>
            </div>
        </div>
        <div class="fac-grid">
            <article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded" aria-hidden="true">ac_unit</span></span><div><h3 class="t-headline-sm">AC Split 2 PK</h3><div class="t-caption muted">AC-001 · Elektronik</div></div></div><div class="fac-loc"><span class="material-symbols-rounded" aria-hidden="true">location_on</span><span>Gedung A, Ruang 101</span></div><a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=AC-001"><span class="material-symbols-rounded" aria-hidden="true">report</span>Laporkan Kerusakan</a></article>
            <article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded" aria-hidden="true">ac_unit</span></span><div><h3 class="t-headline-sm">AC Split 2 PK</h3><div class="t-caption muted">AC-002 · Elektronik</div></div></div><div class="fac-loc"><span class="material-symbols-rounded" aria-hidden="true">location_on</span><span>Gedung A, Ruang 201</span></div><a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=AC-002"><span class="material-symbols-rounded" aria-hidden="true">report</span>Laporkan Kerusakan</a></article>
            <article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded" aria-hidden="true">videocam</span></span><div><h3 class="t-headline-sm">Proyektor Epson EB-X400</h3><div class="t-caption muted">PRO-001 · Elektronik</div></div></div><div class="fac-loc"><span class="material-symbols-rounded" aria-hidden="true">location_on</span><span>Gedung B, Ruang Seminar</span></div><a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=PRO-001"><span class="material-symbols-rounded" aria-hidden="true">report</span>Laporkan Kerusakan</a></article>
        </div>
        <p class="empty-row" data-empty hidden class="text-center-py">Tidak ada barang yang cocok dengan pencarian Anda.</p>
        <div class="card flush"><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>3</span> dari 48 barang</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
    </div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
