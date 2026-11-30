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
<title>Detail Laporan LPR-2611-009 | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="detail" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Admin</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item active" href="manajemen-laporan.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Manajemen Laporan</a>
<a class="nav-item" href="data-mahasiswa.php"><span class="material-symbols-rounded " aria-hidden="true">school</span>Data Mahasiswa</a>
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
      <span class="crumb">Admin / Manajemen Laporan / Detail</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">D</span>
      <div class="user-meta"><span class="t-label-md">Dewi Lestari</span><span class="t-caption muted">Admin</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">LPR-2611-009</h1><p class="secondary">Access Point WiFi Aruba · Gedung B, Lantai 2</p></div>
      <div class="actions"><span class="badge diproses"><i></i>Diproses</span><a class="btn btn-secondary" href="manajemen-laporan.php" ><span class="material-symbols-rounded " aria-hidden="true">arrow_back</span>Kembali</a></div>
    </div>
<div class="split wide-side">
<div class="stack">
  <section class="card"><h2 class="t-headline-sm">Informasi Laporan</h2>
    <div class="kv-grid"><div class="kv"><div class="k">Pelapor</div><div class="v">Putri Maharani</div></div><div class="kv"><div class="k">Kode Inventaris</div><div class="v">JAR-009</div></div><div class="kv"><div class="k">Kategori</div><div class="v">Jaringan</div></div><div class="kv"><div class="k">Lokasi</div><div class="v">Gedung B, Lantai 2</div></div><div class="kv"><div class="k">Tanggal Lapor</div><div class="v">26 Nov 2026</div></div><div class="kv"><div class="k">Penanggung Jawab</div><div class="v">Rina Wulandari</div></div></div>
    <div class="kv"><div class="k">Deskripsi Kerusakan</div><div class="v">Sinyal WiFi di koridor lantai 2 hilang sejak pagi, lampu indikator access point tidak menyala.</div></div></section>
  <section class="card"><h2 class="t-headline-sm">Foto Kerusakan</h2><div class="photos"><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-1.jpg</div><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-2.jpg</div></div></section>
</div>
<section class="card"><h2 class="t-headline-sm">Riwayat Perubahan Status</h2><div class="timeline"><div class="tl-item"><span class="tl-dot menunggu"></span><div class="tl-body"><span class="badge menunggu"><i></i>Menunggu</span><p class="secondary">Laporan diterima sistem.</p><span class="t-caption muted">26 Nov 2026 · 08:10</span></div></div><div class="tl-item"><span class="tl-dot diverifikasi"></span><div class="tl-body"><span class="badge diverifikasi"><i></i>Diverifikasi</span><p class="secondary">Titik AP terkonfirmasi mati, dijadwalkan pengecekan kabel.</p><span class="t-caption muted">26 Nov 2026 · 10:30 · Rina Wulandari</span></div></div><div class="tl-item"><span class="tl-dot diproses"></span><div class="tl-body"><span class="badge diproses"><i></i>Diproses</span><p class="secondary">Penggantian perangkat access point sedang dilakukan.</p><span class="t-caption muted">27 Nov 2026 · 09:15 · Rina Wulandari</span></div></div></div></section>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
