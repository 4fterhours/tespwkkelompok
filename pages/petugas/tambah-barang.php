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
<title>Tambah Barang | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="form-barang" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Petugas</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item active" href="data-barang.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Data Barang</a>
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
      <span class="crumb">Petugas / Data Barang / Tambah</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">B</span>
      <div class="user-meta"><span class="t-label-md">Budi Santoso</span><span class="t-caption muted">Petugas</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Tambah Barang</h1><p class="secondary">Daftarkan barang baru agar dapat dipilih mahasiswa saat membuat laporan.</p></div>
      
    </div>
<div class="split">
<form class="card" id="item-form" data-done="Barang baru berhasil disimpan." novalidate style="gap:18px;padding:28px">
  <div class="field"><label for="f-jenis">Jenis Fasilitas</label><select class="select" id="f-jenis" name="jenis"><option value="">Pilih jenis fasilitas (AC, Proyektor, Komputer...)</option><option value="AC">AC</option><option value="Proyektor">Proyektor</option><option value="Komputer">Komputer</option><option value="Meja dan Kursi">Meja dan Kursi</option><option value="Kran Air">Kran Air</option><option value="Access Point">Access Point</option></select></div>
  <div class="field"><label for="f-lokasi">Lokasi Penempatan</label><select class="select" id="f-lokasi" name="lokasi"><option value="">Pilih gedung, lantai, dan ruangan</option><option value="Gedung A, Ruang 101">Gedung A, Ruang 101</option><option value="Gedung A, Ruang 201">Gedung A, Ruang 201</option><option value="Gedung B, Ruang Seminar">Gedung B, Ruang Seminar</option><option value="Gedung B, Lantai 2">Gedung B, Lantai 2</option><option value="Gedung C, Lantai 1">Gedung C, Lantai 1</option><option value="Laboratorium Komputer">Laboratorium Komputer</option></select></div>
  <div class="form-row"><div class="field"><label for="f-kode">Kode Inventaris</label>
<input class="input" id="f-kode" name="kode" type="text" placeholder="mis. AC-003" value=""></div><div class="field"><label for="f-nama">Nama / Identitas Barang</label>
<input class="input" id="f-nama" name="nama" type="text" placeholder="mis. AC Split 2 PK" value=""></div></div>
  <div class="field"><label for="f-kondisi">Kondisi Barang</label><select class="select" id="f-kondisi" name="kondisi"><option value="">Pilih kondisi (Baik, Rusak, Dalam Perbaikan)</option><option value="Baik">Baik</option><option value="Rusak">Rusak</option><option value="Dalam Perbaikan">Dalam Perbaikan</option></select></div>
  <div class="form-actions"><a class="btn btn-secondary" href="data-barang.php">Batal</a><button class="btn btn-primary" type="submit"><span class="material-symbols-rounded " aria-hidden="true">save</span>Simpan Barang</button></div>
</form>
<aside class="card"><h2 class="t-headline-sm">Alur Pendataan Barang</h2><div class="hint-list"><div class="hint-item"><span class="num">1</span><span>Pilih jenis fasilitas yang tersedia.</span></div><div class="hint-item"><span class="num">2</span><span>Tentukan lokasi penempatan barang.</span></div><div class="hint-item"><span class="num">3</span><span>Masukkan kode inventaris dan identitas barang.</span></div><div class="hint-item"><span class="num">4</span><span>Simpan. Barang langsung dapat dipilih mahasiswa.</span></div></div></aside>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
