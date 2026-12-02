<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard(['Admin']);
$pageTitle = 'Manajemen Laporan';
$activeMenu = 'manajemen-laporan';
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
<body data-page="manajemen" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Manajemen Laporan</h1><p class="secondary">Cari, filter, dan pantau seluruh laporan beserta riwayat perubahan statusnya.</p></div>
    </div>
<div data-filter-scope class="stack">
<div class="filters"><div class="searchbox"><span class="material-symbols-rounded" aria-hidden="true">search</span><input class="input" type="search" data-search placeholder="Cari kode laporan, barang, atau pelapor" aria-label="Cari kode laporan, barang, atau pelapor"></div><div class="chips"><button type="button" class="chip active" data-chip="Semua" aria-pressed="true">Semua</button><button type="button" class="chip" data-chip="Menunggu" aria-pressed="false">Menunggu</button><button type="button" class="chip" data-chip="Diverifikasi" aria-pressed="false">Diverifikasi</button><button type="button" class="chip" data-chip="Diproses" aria-pressed="false">Diproses</button><button type="button" class="chip" data-chip="Selesai" aria-pressed="false">Selesai</button><button type="button" class="chip" data-chip="Ditolak" aria-pressed="false">Ditolak</button></div></div>
<div class="card flush"><div class="table-wrap"><table id="tbl-manajemen" style="min-width:980px"><thead><tr><th scope='col'>Kode Laporan</th><th scope='col'>Barang</th><th scope='col'>Pelapor</th><th scope='col'>Petugas</th><th scope='col'>Lokasi</th><th scope='col'>Tanggal</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
<tr data-item data-cat="Menunggu"><td>LPR-2611-012</td><td>AC-002 · AC Split 2 PK</td><td>Rizky Ananda</td><td>-</td><td>Gedung A, Ruang 201</td><td>29 Nov 2026</td><td><span class="badge menunggu"><i></i>Menunggu</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Menunggu"><td>LPR-2611-011</td><td>PRO-001 · Proyektor Epson EB-X400</td><td>Siti Nurhaliza</td><td>-</td><td>Gedung B, Ruang Seminar</td><td>28 Nov 2026</td><td><span class="badge menunggu"><i></i>Menunggu</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diverifikasi"><td>LPR-2611-010</td><td>KOM-003 · Komputer Laboratorium</td><td>Dimas Prakoso</td><td>Budi Santoso</td><td>Laboratorium Komputer</td><td>27 Nov 2026</td><td><span class="badge diverifikasi"><i></i>Diverifikasi</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diproses"><td>LPR-2611-009</td><td>JAR-009 · Access Point WiFi Aruba</td><td>Putri Maharani</td><td>Rina Wulandari</td><td>Gedung B, Lantai 2</td><td>26 Nov 2026</td><td><span class="badge diproses"><i></i>Diproses</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Diproses"><td>LPR-2611-008</td><td>SAN-006 · Kran Air Wastafel Sensor</td><td>Aulia Rahma</td><td>Budi Santoso</td><td>Gedung C, Lantai 1</td><td>24 Nov 2026</td><td><span class="badge diproses"><i></i>Diproses</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Selesai"><td>LPR-2611-004</td><td>PRB-014 · Meja Kuliah Kursi Gandeng</td><td>Dimas Prakoso</td><td>Budi Santoso</td><td>Gedung A, Ruang 201</td><td>12 Nov 2026</td><td><span class="badge selesai"><i></i>Selesai</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr data-item data-cat="Ditolak"><td>LPR-2611-003</td><td>AC-001 · AC Split 2 PK</td><td>Aulia Rahma</td><td>Rina Wulandari</td><td>Gedung A, Ruang 101</td><td>5 Nov 2026</td><td><span class="badge ditolak"><i></i>Ditolak</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
<tr class="empty-row" data-empty hidden><td colspan="8">Tidak ada data yang cocok dengan pencarian Anda.</td></tr>
</tbody></table></div><div class="pager"><span class="t-caption muted">Menampilkan <span data-count>7</span> dari 1.248 laporan</span><div class="pages"><button class="page-btn active" type="button">1</button><button class="page-btn" type="button">2</button><button class="page-btn" type="button">3</button></div></div></div>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
