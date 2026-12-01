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
<title>Profil Saya | SIPERUSAK</title>
<meta name="description" content="SIPERUSAK: portal pelaporan kerusakan fasilitas kampus.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body data-page="profil" data-base="../../">
<div class="app">
<aside class="sidebar" id="sidebar" aria-label="Menu utama">
  <div class="brand">
    <span class="icon-box sm"><span class="material-symbols-rounded " aria-hidden="true">apartment</span></span>
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Petugas</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="data-barang.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Data Barang</a>
<a class="nav-item" href="daftar-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">assignment</span>Daftar Laporan</a>
<a class="nav-item active" href="profil.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Petugas / Profil</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true">B</span>
      <div class="user-meta"><span class="t-label-md">Budi Santoso</span><span class="t-caption muted">Petugas</span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Profil Saya</h1><p class="secondary">Kelola informasi akun Anda.</p></div>
      
    </div>
<div class="split profile">
<form class="card" data-profile novalidate>
  <div style="display:flex;align-items:center;gap:16px"><span class="avatar lg" aria-hidden="true">B</span><div><div class="t-headline-sm">Budi Santoso</div><div class="t-caption muted">Petugas Sarana & Prasarana</div></div></div>
  <div class="field"><label for="f-nama">Nama Lengkap</label>
<input class="input" id="f-nama" name="nama" type="text" placeholder="" value="Budi Santoso" required></div><div class="field"><label for="f-email">Email</label>
<input class="input" id="f-email" name="email" type="email" placeholder="" value="budi.santoso@kampus.ac.id" required></div><div class="field"><label for="f-telepon">Nomor Telepon / WA</label>
<input class="input" id="f-telepon" name="telepon" type="tel" placeholder="" value="0813-2000-1101" required></div>
  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button></div>
</form>
<form class="card" data-password novalidate>
  <h2 class="t-headline-sm">Ubah Kata Sandi</h2>
  <div class="field"><label for="f-lama">Kata Sandi Lama</label>
<div class="input-wrap"><input class="input" id="f-lama" name="lama" type="password" placeholder="Masukkan kata sandi lama" autocomplete="current-password">
<button type="button" class="toggle-pass" aria-label="Tampilkan kata sandi"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></button></div></div>
  <div class="field"><label for="f-baru">Kata Sandi Baru</label>
<div class="input-wrap"><input class="input" id="f-baru" name="baru" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password">
<button type="button" class="toggle-pass" aria-label="Tampilkan kata sandi"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></button></div></div>
  <div class="field"><label for="f-konfirmasi">Konfirmasi Kata Sandi Baru</label>
<div class="input-wrap"><input class="input" id="f-konfirmasi" name="konfirmasi" type="password" placeholder="Ulangi kata sandi baru" autocomplete="new-password">
<button type="button" class="toggle-pass" aria-label="Tampilkan kata sandi"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></button></div></div>
  <button class="btn btn-secondary btn-block" type="submit">Perbarui Kata Sandi</button>
</form>
</div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
