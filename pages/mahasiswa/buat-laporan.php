<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';
require_once __DIR__ . '/../../app/core/Helper.php';
require_once __DIR__ . '/../../app/controllers/MahasiswaController.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new MahasiswaController())->handle();
}

$pageTitle = 'Buat Laporan';
$activeMenu = 'buat-laporan';
$idempotencyToken = MahasiswaController::generateIdempotencyToken();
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
<body data-page="buat-laporan" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Buat Laporan Kerusakan</h1><p class="secondary">Lengkapi formulir berikut. Kode laporan dibuat otomatis oleh sistem.</p></div>
    </div>

    <?php if (Helper::hasFlash('error')): ?>
      <div class="alert alert-error" role="alert">
        <span class="material-symbols-rounded" aria-hidden="true">error</span>
        <?= Helper::e(Helper::getFlash('error')['message'] ?? '') ?>
      </div>
    <?php endif; ?>
    <?php if (Helper::hasFlash('success')): ?>
      <div class="alert alert-success" role="alert">
        <span class="material-symbols-rounded" aria-hidden="true">check_circle</span>
        <?= Helper::e(Helper::getFlash('success')['message'] ?? '') ?>
      </div>
    <?php endif; ?>

    <div class="split">
      <form class="card gap-18-p-28" id="report-form" action="" method="post" enctype="multipart/form-data" novalidate>
        <?= Helper::csrfField() ?>
        <input type="hidden" name="idempotency_token" value="<?= Helper::e($idempotencyToken) ?>">
        <input type="hidden" name="action" value="store_report">
        <input type="hidden" name="id_barang" id="f-id-barang" value="">

        <div class="field"><label for="f-jenis">Jenis Fasilitas</label><select class="select" id="f-jenis" name="jenis" required><option value="">Pilih jenis fasilitas</option></select></div>
        <div class="field"><label for="f-lokasi">Lokasi Fasilitas</label><select class="select" id="f-lokasi" name="lokasi" disabled required><option value="">Pilih jenis fasilitas terlebih dahulu</option></select></div>
        <div class="field"><label for="f-barang">Barang / Kode Inventaris</label><select class="select" id="f-barang" name="barang" disabled required><option value="">Pilih lokasi terlebih dahulu</option></select></div>

        <div class="field"><label for="f-prioritas">Prioritas</label><select class="select" id="f-prioritas" name="prioritas" required><option value="rendah">Rendah</option><option value="sedang" selected>Sedang</option><option value="tinggi">Tinggi</option></select></div>

        <div class="field"><label for="f-deskripsi">Deskripsi Kerusakan</label><textarea class="textarea" id="f-deskripsi" name="deskripsi" rows="5" required placeholder="Jelaskan kondisi kerusakan secara jelas dan objektif..."></textarea></div>
        <div class="field"><span class="field-label">Foto Bukti Kerusakan</span>
            <label class="dropzone" tabindex="0"><span class="material-symbols-rounded" aria-hidden="true">cloud_upload</span><span class="t-body-strong">Unggah foto bukti kerusakan</span><span class="t-caption muted">Format JPG, PNG, atau WebP, ukuran maksimal 5 MB</span><input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple></label>
            <div class="preview-grid" id="previews"></div>
        </div>
        <div class="form-actions"><a class="btn btn-secondary" href="dashboard.php">Batal</a><button class="btn btn-primary" type="submit"><span class="material-symbols-rounded" aria-hidden="true">send</span>Kirim Laporan</button></div>
      </form>
      <aside class="card" aria-label="Ringkasan barang">
        <h2 class="t-headline-sm">Ringkasan Barang</h2>
        <div class="stack-sm"><div class="kv"><div class="k">Kode Inventaris</div><div class="v" id="sum-kode">-</div></div><div class="kv"><div class="k">Jenis Fasilitas</div><div class="v" id="sum-jenis">-</div></div><div class="kv"><div class="k">Lokasi</div><div class="v" id="sum-lokasi">-</div></div></div>
        <div class="note waiting"><span class="material-symbols-rounded" aria-hidden="true">info</span><span>Status awal laporan adalah Menunggu hingga diverifikasi petugas.</span></div>
      </aside>
    </div>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>
