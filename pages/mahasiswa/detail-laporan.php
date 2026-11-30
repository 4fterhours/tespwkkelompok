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
<title>Detail Laporan LPR-2611-004 | SIPERUSAK</title>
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
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Mahasiswa</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="daftar-fasilitas.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Daftar Fasilitas</a>
<a class="nav-item" href="buat-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">add_circle</span>Buat Laporan</a>
<a class="nav-item active" href="riwayat-laporan.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">history</span>Riwayat Laporan</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Mahasiswa / Riwayat Laporan / Detail</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">A</span>
      <div class="user-meta"><span class="t-label-md">Aulia Rahma</span><span class="t-caption muted">Mahasiswa</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">LPR-2611-004</h1><p class="secondary">Kran Air Wastafel Sensor · Gedung C, Lantai 1</p></div>
      <div class="actions"><span class="badge selesai"><i></i>Selesai</span><a class="btn btn-secondary" href="riwayat-laporan.php" ><span class="material-symbols-rounded " aria-hidden="true">arrow_back</span>Kembali</a></div>
    </div>
<div class="split wide-side">
<div class="stack">
  <section class="card"><h2 class="t-headline-sm">Informasi Barang</h2>
    <div class="kv-grid"><div class="kv"><div class="k">Kode Inventaris</div><div class="v">SAN-006</div></div><div class="kv"><div class="k">Jenis Fasilitas</div><div class="v">Kran Air Wastafel Sensor</div></div><div class="kv"><div class="k">Kategori</div><div class="v">Sanitasi</div></div><div class="kv"><div class="k">Lokasi</div><div class="v">Gedung C, Lantai 1, Toilet Pria</div></div><div class="kv"><div class="k">Tanggal Lapor</div><div class="v">12 Nov 2026</div></div><div class="kv"><div class="k">Kondisi Barang Kini</div><div class="v">Baik</div></div></div>
    <div class="kv"><div class="k">Deskripsi Kerusakan</div><div class="v">Sensor kran tidak mendeteksi tangan sehingga air tidak mengalir. Sudah dicoba beberapa kali pada hari yang sama.</div></div></section>
  <section class="card"><h2 class="t-headline-sm">Foto Kerusakan</h2><div class="photos"><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-1.jpg</div><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-2.jpg</div></div></section>
</div>
<div class="stack">
  <section class="card"><h2 class="t-headline-sm">Riwayat Status</h2><div class="timeline"><div class="tl-item"><span class="tl-dot menunggu"></span><div class="tl-body"><span class="badge menunggu"><i></i>Menunggu</span><p class="secondary">Laporan diterima sistem.</p><span class="t-caption muted">12 Nov 2026 · 08:20</span></div></div><div class="tl-item"><span class="tl-dot diverifikasi"></span><div class="tl-body"><span class="badge diverifikasi"><i></i>Diverifikasi</span><p class="secondary">Laporan valid dan dijadwalkan teknisi.</p><span class="t-caption muted">12 Nov 2026 · 10:05 · Budi Santoso</span></div></div><div class="tl-item"><span class="tl-dot diproses"></span><div class="tl-body"><span class="badge diproses"><i></i>Diproses</span><p class="secondary">Penggantian modul sensor kran.</p><span class="t-caption muted">13 Nov 2026 · 09:00 · Budi Santoso</span></div></div><div class="tl-item"><span class="tl-dot selesai"></span><div class="tl-body"><span class="badge selesai"><i></i>Selesai</span><p class="secondary">Sensor diganti dan berfungsi normal.</p><span class="t-caption muted">14 Nov 2026 · 15:30 · Budi Santoso</span></div></div></div></section>
  <section class="card" style="gap:10px"><h2 class="t-headline-sm">Catatan Petugas</h2><p class="secondary">Modul sensor diganti dengan unit baru. Mohon laporkan kembali jika masalah terulang.</p></section>
</div>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
