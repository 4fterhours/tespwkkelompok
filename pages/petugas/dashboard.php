<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard(['Petugas']);
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Petugas | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="dashboard" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Petugas</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item active" href="dashboard.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="data-barang.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Data Barang</a>
<a class="nav-item" href="daftar-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Daftar Laporan</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Petugas / Dashboard</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">B</span>
      <div class="user-meta"><span class="t-label-md">Budi Santoso</span><span class="t-caption muted">Petugas</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Dashboard Petugas</h1><p class="secondary">Ringkasan laporan masuk dan pendataan barang hari ini.</p></div>
      <div class="actions"><a class="btn btn-secondary" href="tambah-barang.php" ><span class="material-symbols-rounded " aria-hidden="true">add</span>Tambah Barang</a><a class="btn btn-primary" href="daftar-laporan.php" ><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Daftar Laporan</a></div>
    </div>
<section class="stats" aria-label="Ringkasan"><div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span></span><span class="t-label-md secondary">Total Barang</span></div><div class="t-display">48</div></div><div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">hourglass_top</span></span><span class="t-label-md secondary">Laporan Menunggu</span></div><div class="t-display">8</div></div><div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">build</span></span><span class="t-label-md secondary">Sedang Diproses</span></div><div class="t-display">5</div></div><div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">task_alt</span></span><span class="t-label-md secondary">Selesai Bulan Ini</span></div><div class="t-display">21</div></div></section><div class="card flush"><div class="card-head"><h2 class="t-headline-sm">Laporan Perlu Tindak Lanjut</h2><a class="t-label-md primary-text" href="daftar-laporan.php">Lihat semua</a></div><div class="table-wrap"><table id="tbl-dashboard" style="min-width:860px"><thead><tr><th scope='col'>Kode Laporan</th><th scope='col'>Barang</th><th scope='col'>Pelapor</th><th scope='col'>Lokasi</th><th scope='col'>Tanggal</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Menunggu"><td>LPR-2611-012</td><td>AC-002 · AC Split 2 PK</td><td>Rizky Ananda</td><td>Gedung A, Ruang 201</td><td>29 Nov 2026</td><td><span class="badge menunggu"><i></i>Menunggu</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Menunggu"><td>LPR-2611-011</td><td>PRO-001 · Proyektor Epson EB-X400</td><td>Siti Nurhaliza</td><td>Gedung B, Ruang Seminar</td><td>28 Nov 2026</td><td><span class="badge menunggu"><i></i>Menunggu</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diverifikasi"><td>LPR-2611-010</td><td>KOM-003 · Komputer Laboratorium</td><td>Dimas Prakoso</td><td>Laboratorium Komputer</td><td>27 Nov 2026</td><td><span class="badge diverifikasi"><i></i>Diverifikasi</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diproses"><td>LPR-2611-009</td><td>JAR-009 · Access Point WiFi Aruba</td><td>Putri Maharani</td><td>Gedung B, Lantai 2</td><td>26 Nov 2026</td><td><span class="badge diproses"><i></i>Diproses</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diproses"><td>LPR-2611-008</td><td>SAN-006 · Kran Air Wastafel Sensor</td><td>Aulia Rahma</td><td>Gedung C, Lantai 1</td><td>24 Nov 2026</td><td><span class="badge diproses"><i></i>Diproses</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></a></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="7">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div></div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
