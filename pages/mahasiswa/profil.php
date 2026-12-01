<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';
require_once __DIR__ . '/../../app/controllers/ProfileController.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new ProfileController())->handle();
}

$userModel = new UserModel();
$user = $userModel->findById((int) ($currentUser['id_user'] ?? 0));

if ($user === null) {
    Auth::logout();
    Helper::flash('error', 'Data akun tidak ditemukan. Silakan masuk kembali.');
    Helper::redirect('/pages/auth/login.php');
}

$flashes = Helper::allFlash();

$nama = (string) ($user['nama'] ?? '');
$nimNip = (string) ($user['nim_nip'] ?? '');
$email = (string) ($user['email'] ?? '');
$noHp = (string) ($user['no_hp'] ?? '');
$namaRole = (string) ($user['nama_role'] ?? ROLE_MAHASISWA);
$statusAkun = (string) ($user['status_akun'] ?? STATUS_AKUN_AKTIF);
$isAktif = $statusAkun === STATUS_AKUN_AKTIF;

// Inisial avatar: "Muhammad Rafi" -> "MR".
$nameParts = preg_split('/\s+/u', trim($nama)) ?: [];
$initials = '';
foreach ($nameParts as $part) {
    if ($part === '') {
        continue;
    }
    $initials .= function_exists('mb_substr')
        ? mb_substr($part, 0, 1, 'UTF-8')
        : substr($part, 0, 1);
}
$initials = function_exists('mb_strtoupper')
    ? mb_strtoupper($initials, 'UTF-8')
    : strtoupper($initials);
$initials = function_exists('mb_substr')
    ? mb_substr($initials, 0, 2, 'UTF-8')
    : substr($initials, 0, 2);
$initials = $initials === '' ? '?' : $initials;

// Format tanggal pendaftaran dalam bahasa Indonesia.
$createdAtRaw = (string) ($user['created_at'] ?? '');
$createdAtTs = $createdAtRaw !== '' ? strtotime($createdAtRaw) : false;
$bulan = [
    1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
    5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
    9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
];
$createdAtLabel = $createdAtTs !== false
    ? date('d', $createdAtTs) . ' ' . $bulan[(int) date('n', $createdAtTs)] . ' ' . date('Y', $createdAtTs)
    : '-';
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
    <div><div class="brand-name">SIPERUSAK</div><div class="t-caption muted">Mahasiswa</div></div>
  </div>
  <nav style="display:flex;flex-direction:column;gap:4px">
<a class="nav-item" href="dashboard.php"><span class="material-symbols-rounded " aria-hidden="true">dashboard</span>Dashboard</a>
<a class="nav-item" href="daftar-fasilitas.php"><span class="material-symbols-rounded " aria-hidden="true">inventory_2</span>Daftar Fasilitas</a>
<a class="nav-item" href="buat-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">add_circle</span>Buat Laporan</a>
<a class="nav-item" href="riwayat-laporan.php"><span class="material-symbols-rounded " aria-hidden="true">history</span>Riwayat Laporan</a>
<a class="nav-item active" href="profil.php" aria-current="page"><span class="material-symbols-rounded " aria-hidden="true">person</span>Profil</a>
  </nav>
  <div class="nav-spacer"></div>
  <a class="nav-item" href="../auth/logout.php" data-logout><span class="material-symbols-rounded " aria-hidden="true">logout</span>Keluar</a>
</aside>
<div class="main">
  <header class="topbar">
    <div class="topbar-left">
      <button class="icon-btn menu-btn" type="button" aria-label="Buka menu" aria-expanded="false" aria-controls="sidebar"><span class="material-symbols-rounded " aria-hidden="true">menu</span></button>
      <span class="crumb">Mahasiswa / Profil</span>
    </div>
    <div class="userbar">
      <button class="circle-btn" type="button" aria-label="Notifikasi"><span class="material-symbols-rounded " aria-hidden="true">notifications</span></button>
      <span class="avatar" aria-hidden="true"><?= Helper::e($initials) ?></span>
      <div class="user-meta"><span class="t-label-md"><?= Helper::e($nama) ?></span><span class="t-caption muted"><?= Helper::e($nimNip) ?></span></div>
    </div>
  </header>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Profil Saya</h1><p class="secondary">Kelola informasi akun Anda.</p></div>
      
    </div>

    <?php if ($flashes !== []): ?>
      <div class="stack-sm">
        <?php foreach ($flashes as $flash): ?>
          <?php
            $flashType = in_array(($flash['type'] ?? 'info'), ['success', 'error', 'info'], true)
                ? $flash['type']
                : 'info';
            $flashStyle = match ($flashType) {
                'success' => 'background:var(--completed-bg);color:var(--completed-text);border-color:var(--completed-border)',
                'error'   => 'background:var(--error-bg);color:var(--error-text);border-color:var(--error-border)',
                default   => 'background:var(--verified-bg);color:var(--verified-text);border-color:var(--verified-border)',
            };
            $flashIcon = match ($flashType) {
                'success' => 'check_circle',
                'error'   => 'error',
                default   => 'info',
            };
          ?>
          <div class="note" role="alert" style="<?= $flashStyle ?>">
            <span class="material-symbols-rounded" aria-hidden="true"><?= $flashIcon ?></span>
            <span><?= Helper::e($flash['message'] ?? '') ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

<div class="split profile">
<form class="card" id="profile-form" method="post" action="profil.php">
  <?= Helper::csrfField() ?>
  <input type="hidden" name="action" value="update_profile">

  <div style="display:flex;align-items:center;gap:16px"><span class="avatar lg" aria-hidden="true"><?= Helper::e($initials) ?></span><div><div class="t-headline-sm"><?= Helper::e($nama) ?></div><div class="t-caption muted"><?= $isAktif ? Helper::e($namaRole) . ' aktif' : 'Akun nonaktif' ?></div></div></div>

  <div class="field"><label for="f-nama">Nama Lengkap</label>
<input class="input" id="f-nama" name="nama" type="text" placeholder="Masukkan nama lengkap" value="<?= Helper::e($nama) ?>" required maxlength="100" autocomplete="name"></div>

  <div class="field"><label for="f-nim">NIM</label>
<input class="input" id="f-nim" name="nim_nip" type="text" placeholder="" value="<?= Helper::e($nimNip) ?>" readonly aria-readonly="true"></div>

  <div class="field"><label for="f-email">Email Mahasiswa</label>
<input class="input" id="f-email" name="email" type="email" placeholder="" value="<?= Helper::e($email) ?>" required maxlength="120" autocomplete="email"></div>

  <div class="field"><label for="f-telepon">Nomor Telepon / WA</label>
<input class="input" id="f-telepon" name="no_hp" type="tel" placeholder="" value="<?= Helper::e($noHp) ?>" maxlength="20" inputmode="tel" autocomplete="tel"></div>

  <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan Perubahan</button></div>
</form>

<form class="card" id="password-form" method="post" action="profil.php">
  <?= Helper::csrfField() ?>
  <input type="hidden" name="action" value="change_password">

  <h2 class="t-headline-sm">Ubah Kata Sandi</h2>
  <div class="field"><label for="f-lama">Kata Sandi Lama</label>
<div class="input-wrap"><input class="input" id="f-lama" name="old_password" type="password" placeholder="Masukkan kata sandi lama" autocomplete="current-password" required>
<button type="button" class="toggle-pass" aria-label="Tampilkan kata sandi"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></button></div></div>

  <div class="field"><label for="f-baru">Kata Sandi Baru</label>
<div class="input-wrap"><input class="input" id="f-baru" name="new_password" type="password" placeholder="Minimal 8 karakter" autocomplete="new-password" minlength="8" required>
<button type="button" class="toggle-pass" aria-label="Tampilkan kata sandi"><span class="material-symbols-rounded " aria-hidden="true">visibility</span></button></div></div>

  <div class="field"><label for="f-konfirmasi">Konfirmasi Kata Sandi Baru</label>
<div class="input-wrap"><input class="input" id="f-konfirmasi" name="confirm_password" type="password" placeholder="Ulangi kata sandi baru" autocomplete="new-password" minlength="8" required>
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
