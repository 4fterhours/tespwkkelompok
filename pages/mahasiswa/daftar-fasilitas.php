<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar Fasilitas | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="fasilitas" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Mahasiswa</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item active" href="daftar-fasilitas.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Daftar Fasilitas</a>
<a class="nav-item" href="buat-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">add_circle</span>Buat Laporan</a>
<a class="nav-item" href="riwayat-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">history</span>Riwayat Laporan</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Mahasiswa / Daftar Fasilitas</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">A</span>
      <div class="user-meta"><span class="t-label-md">Aulia Rahma</span><span class="t-caption muted">Mahasiswa</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Daftar Fasilitas</h1><p class="secondary">Jelajahi barang terdaftar dan laporkan jika ada kerusakan.</p></div>
      
    </div>
<div data-filter-scope class="stack">
<div class="filters"><div class="searchbox"><span class="material-symbols-rounded " aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari nama barang atau kode inventaris" aria-label="Cari nama barang atau kode inventaris"></div><div class="chips"><button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button><button type="button" class="chip" data-chip="Elektronik" aria-pressed="false">Elektronik</button><button type="button" class="chip" data-chip="Perabot" aria-pressed="false">Perabot</button><button type="button" class="chip" data-chip="Sanitasi" aria-pressed="false">Sanitasi</button><button type="button" class="chip" data-chip="Jaringan" aria-pressed="false">Jaringan</button></div></div>
<div class="fac-grid"><article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">ac_unit</span></span><div><h3 class="t-headline-sm">AC Split 2 PK</h3><div class="t-caption muted">AC-001 · Elektronik</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung A, Ruang 101</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=AC-001"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">ac_unit</span></span><div><h3 class="t-headline-sm">AC Split 2 PK</h3><div class="t-caption muted">AC-002 · Elektronik</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung A, Ruang 201</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=AC-002"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">videocam</span></span><div><h3 class="t-headline-sm">Proyektor Epson EB-X400</h3><div class="t-caption muted">PRO-001 · Elektronik</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung B, Ruang Seminar</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=PRO-001"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Elektronik"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">computer</span></span><div><h3 class="t-headline-sm">Komputer Laboratorium</h3><div class="t-caption muted">KOM-001 · Elektronik</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Laboratorium Komputer</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=KOM-001"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Sanitasi"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">water_drop</span></span><div><h3 class="t-headline-sm">Kran Air Wastafel Sensor</h3><div class="t-caption muted">SAN-006 · Sanitasi</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung C, Lantai 1</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=SAN-006"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Perabot"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">chair</span></span><div><h3 class="t-headline-sm">Meja Kuliah Kursi Gandeng</h3><div class="t-caption muted">PRB-014 · Perabot</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung A, Ruang 201</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=PRB-014"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article><article class="card fac-card" data-item data-cat="Jaringan"><div class="fac-head"><span class="icon-box"><span class="material-symbols-rounded " aria-hidden="true">wifi</span></span><div><h3 class="t-headline-sm">Access Point WiFi Aruba</h3><div class="t-caption muted">JAR-009 · Jaringan</div></div></div>
<div class="fac-loc"><span class="material-symbols-rounded " aria-hidden="true">location_on</span><span>Gedung B, Lantai 2</span></div>
<a class="btn btn-secondary btn-block" href="buat-laporan.php?kode=JAR-009"><span class="material-symbols-rounded " aria-hidden="true">report</span>Laporkan Kerusakan</a></article></div>
<p class="empty-row" data-empty hidden style="text-align:center;padding:32px;color:var(--text-muted)">Tidak ada barang yang cocok dengan pencarian Anda.</p>
<div class="card flush"><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>7</span> dari 48 barang</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
