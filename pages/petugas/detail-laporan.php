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
<title>Detail Laporan LPR-2611-012 | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="petugas-detail" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Petugas</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="data-barang.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Data Barang</a>
<a class="nav-item active" href="daftar-laporan.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Daftar Laporan</a>
<a class="nav-item" href="profil.php"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Petugas / Daftar Laporan / Detail</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">B</span>
      <div class="user-meta"><span class="t-label-md">Budi Santoso</span><span class="t-caption muted">Petugas</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">LPR-2611-012</h1><p class="secondary">AC Split 2 PK · Gedung A, Ruang 201</p></div>
      <div class="actions"><span id="head-badge" class="badge menunggu"><i></i>Menunggu</span><a class="btn btn-secondary" href="daftar-laporan.php" ><span class="material-symbols-rounded " aria-hidden="true">arrow_back</span>Kembali</a></div>
    </div>
<div class="split wide-side">
<div class="stack">
  <section class="card"><h2 class="t-headline-sm">Informasi Laporan</h2>
    <div class="kv-grid"><div class="kv"><div class="k">Pelapor</div><div class="v">Rizky Ananda</div></div><div class="kv"><div class="k">NIM</div><div class="v">2411102014</div></div><div class="kv"><div class="k">Tanggal Lapor</div><div class="v">29 Nov 2026</div></div><div class="kv"><div class="k">Kode Inventaris</div><div class="v">AC-002</div></div><div class="kv"><div class="k">Lokasi</div><div class="v">Gedung A, Ruang 201</div></div><div class="kv"><div class="k">Kondisi Barang Saat Ini</div><div class="v">Rusak</div></div></div>
    <div class="kv"><div class="k">Deskripsi Kerusakan</div><div class="v">AC menyala tetapi tidak mengeluarkan udara dingin dan terdengar bunyi berdengung dari unit dalam ruangan.</div></div></section>
  <section class="card"><h2 class="t-headline-sm">Foto Kerusakan</h2><div class="photos"><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-1.jpg</div><div class="photo"><span class="material-symbols-rounded " aria-hidden="true">image</span>foto-2.jpg</div></div></section>
</div>
<div class="stack">
  <form class="card" id="followup-form" novalidate>
    <h2 class="t-headline-sm">Tindak Lanjut</h2>
    <div class="field"><label for="f-status">Ubah Status</label><select class="select" id="f-status" name="status"><option value="">Pilih status</option><option value="Menunggu" selected>Menunggu</option><option value="Diverifikasi">Diverifikasi</option><option value="Diproses">Diproses</option><option value="Selesai">Selesai</option><option value="Ditolak">Ditolak</option></select></div>
    <div class="field"><label for="f-catatan">Catatan Penanganan</label>
<textarea class="textarea" id="f-catatan" name="catatan" rows="3" placeholder="Tulis catatan perkembangan atau alasan penolakan..."></textarea></div>
    <div class="field"><label for="f-kondisi">Kondisi Barang</label><select class="select" id="f-kondisi" name="kondisi"><option value="">Pilih salah satu</option><option value="Baik">Baik</option><option value="Rusak" selected>Rusak</option><option value="Dalam Perbaikan">Dalam Perbaikan</option></select></div>
    <button class="btn btn-primary btn-block" type="submit"><span class="material-symbols-rounded " aria-hidden="true">save</span>Simpan Pembaruan</button>
    <button class="btn btn-primary btn-block" type="button" id="btn-verify"><span class="material-symbols-rounded " aria-hidden="true">verified</span>Verifikasi Laporan</button>
    <button class="btn btn-danger btn-block" type="button" id="btn-reject"><span class="material-symbols-rounded " aria-hidden="true">cancel</span>Tolak Laporan</button>
  </form>
  <section class="card"><h2 class="t-headline-sm">Riwayat Status</h2><div class="timeline" id="timeline"><div class="tl-item"><span class="tl-dot menunggu"></span><div class="tl-body"><span class="badge menunggu"><i></i>Menunggu</span><p class="secondary">Laporan diterima sistem.</p><span class="t-caption muted">29 Nov 2026 · 13:42</span></div></div></div></section>
</div>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
