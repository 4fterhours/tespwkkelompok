<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);
$namaDepan = preg_split('/\s+/u', trim((string) ($currentUser['nama'] ?? '')))[0] ?? 'Mahasiswa';

$pageTitle = 'Dashboard';
$activeMenu = 'dashboard';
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
<body data-page="dashboard" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Halo, <?= Helper::e($namaDepan) ?></h1><p class="secondary">Pantau laporan kerusakan fasilitas Anda di sini.</p></div>
      <div class="actions"><a class="btn btn-primary" href="buat-laporan.php" ><span class="material-symbols-rounded" aria-hidden="true">add_circle</span>Buat Laporan</a></div>
    </div>
    <section class="stats" aria-label="Ringkasan">
        <div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded" aria-hidden="true">assignment</span></span><span class="t-label-md secondary">Total Laporan</span></div><div class="t-display">12</div></div>
        <div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded" aria-hidden="true">hourglass_top</span></span><span class="t-label-md secondary">Laporan Menunggu</span></div><div class="t-display">2</div></div>
        <div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded" aria-hidden="true">build</span></span><span class="t-label-md secondary">Laporan Diproses</span></div><div class="t-display">3</div></div>
        <div class="card stat"><div class="stat-top"><span class="icon-box sm"><span class="material-symbols-rounded" aria-hidden="true">task_alt</span></span><span class="t-label-md secondary">Laporan Selesai</span></div><div class="t-display">7</div></div>
    </section>
    <div class="card flush">
        <div class="card-head"><h2 class="t-headline-sm">Laporan Terbaru</h2><a class="t-label-md primary-text" href="riwayat-laporan.php">Lihat semua</a></div>
        <div class="table-wrap"><table id="tbl-dashboard" class="min-w-760"><thead><tr><th scope='col'>Kode Laporan</th><th scope='col'>Barang</th><th scope='col'>Lokasi</th><th scope='col'>Tanggal</th><th scope='col'>Status</th><th scope='col'>Aksi</th></tr></thead><tbody>
        <tr data-item data-cat="Menunggu"><td>LPR-2611-007</td><td>AC-001 · AC Split 2 PK</td><td>Gedung A, Ruang 101</td><td>28 Nov 2026</td><td><span class="badge menunggu"><i></i>Menunggu</span></td><td class="actions"><div class="row"><a class="icon-btn" href="detail-laporan.php" aria-label="Lihat detail" title="Lihat detail"><span class="material-symbols-rounded" aria-hidden="true">visibility</span></a></div></td></tr>
        </tbody></table></div>
    </div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
