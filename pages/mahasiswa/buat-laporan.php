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
<title>Buat Laporan | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="buat-laporan" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Mahasiswa</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="daftar-fasilitas.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Daftar Fasilitas</a>
<a class="nav-item active" href="buat-laporan.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">add_circle</span>Buat Laporan</a>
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
      <span class="crumb">Mahasiswa / Buat Laporan</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">A</span>
      <div class="user-meta"><span class="t-label-md">Aulia Rahma</span><span class="t-caption muted">Mahasiswa</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Buat Laporan Kerusakan</h1><p class="secondary">Lengkapi formulir berikut. Kode laporan dibuat otomatis oleh sistem.</p></div>
      
    </div>
<div class="split">
<form class="card" id="report-form" novalidate style="gap:18px;padding:28px">
  <div class="field"><label for="f-jenis">Jenis Fasilitas</label><select class="select" id="f-jenis" name="jenis"><option value="">Pilih jenis fasilitas (mis. AC, Proyektor)</option><option value="AC Split 2 PK">AC Split 2 PK</option><option value="Proyektor Epson EB-X400">Proyektor Epson EB-X400</option><option value="Komputer Laboratorium">Komputer Laboratorium</option><option value="Meja Kuliah Kursi Gandeng">Meja Kuliah Kursi Gandeng</option><option value="Kran Air Wastafel Sensor">Kran Air Wastafel Sensor</option><option value="Access Point WiFi Aruba">Access Point WiFi Aruba</option></select></div>
  <div class="field"><label for="f-lokasi">Lokasi Fasilitas</label><select class="select" id="f-lokasi" name="lokasi"><option value="">Terisi otomatis setelah memilih barang</option><option value="Gedung A, Ruang 101">Gedung A, Ruang 101</option><option value="Gedung A, Ruang 201">Gedung A, Ruang 201</option><option value="Gedung B, Ruang Seminar">Gedung B, Ruang Seminar</option><option value="Gedung B, Lantai 2">Gedung B, Lantai 2</option><option value="Gedung C, Lantai 1">Gedung C, Lantai 1</option><option value="Laboratorium Komputer">Laboratorium Komputer</option></select></div>
  <div class="field"><label for="f-barang">Barang / Kode Inventaris</label><select class="select" id="f-barang" name="barang"><option value="">Pilih barang terdaftar (mis. AC-001)</option><option value="AC-001" data-jenis="AC Split 2 PK" data-nama="AC Split 2 PK" data-lokasi="Gedung A, Ruang 101">AC-001 · AC Split 2 PK</option><option value="AC-002" data-jenis="AC Split 2 PK" data-nama="AC Split 2 PK" data-lokasi="Gedung A, Ruang 201">AC-002 · AC Split 2 PK</option><option value="PRO-001" data-jenis="Proyektor Epson EB-X400" data-nama="Proyektor Epson EB-X400" data-lokasi="Gedung B, Ruang Seminar">PRO-001 · Proyektor Epson EB-X400</option><option value="KOM-001" data-jenis="Komputer Laboratorium" data-nama="Komputer Laboratorium" data-lokasi="Laboratorium Komputer">KOM-001 · Komputer Laboratorium</option><option value="SAN-006" data-jenis="Kran Air Wastafel Sensor" data-nama="Kran Air Wastafel Sensor" data-lokasi="Gedung C, Lantai 1">SAN-006 · Kran Air Wastafel Sensor</option><option value="PRB-014" data-jenis="Meja Kuliah Kursi Gandeng" data-nama="Meja Kuliah Kursi Gandeng" data-lokasi="Gedung A, Ruang 201">PRB-014 · Meja Kuliah Kursi Gandeng</option><option value="JAR-009" data-jenis="Access Point WiFi Aruba" data-nama="Access Point WiFi Aruba" data-lokasi="Gedung B, Lantai 2">JAR-009 · Access Point WiFi Aruba</option></select></div>
  <div class="field"><label for="f-deskripsi">Deskripsi Kerusakan</label>
<textarea class="textarea" id="f-deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan kondisi kerusakan secara jelas dan objektif..."></textarea></div>
  <div class="field"><span class="field-label">Foto Bukti Kerusakan</span>
    <label class="dropzone" tabindex="0"><span class="material-symbols-rounded " aria-hidden="true">cloud_upload</span><span class="t-body-strong">Unggah foto bukti kerusakan</span><span class="t-caption muted">Format JPG atau PNG, ukuran maksimal 5 MB</span><input type="file" accept="image/jpeg,image/png" multiple></label>
    <div class="preview-grid" id="previews"></div></div>
  <div class="form-actions"><a class="btn btn-secondary" href="dashboard.php">Batal</a><button class="btn btn-primary" type="submit"><span class="material-symbols-rounded " aria-hidden="true">send</span>Kirim Laporan</button></div>
</form>
<aside class="card" aria-label="Ringkasan barang">
  <h2 class="t-headline-sm">Ringkasan Barang</h2>
  <div class="stack-sm"><div class="kv"><div class="k">Kode Inventaris</div><div class="v" id="sum-kode">-</div></div><div class="kv"><div class="k">Jenis Fasilitas</div><div class="v" id="sum-jenis">-</div></div><div class="kv"><div class="k">Lokasi</div><div class="v" id="sum-lokasi">-</div></div></div>
  <div class="note waiting"><span class="material-symbols-rounded " aria-hidden="true">info</span><span>Status awal laporan adalah Menunggu hingga diverifikasi petugas.</span></div>
</aside>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
