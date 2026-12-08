<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';
require_once __DIR__ . '/../../app/models/FacilityItemModel.php';

$currentUser = Auth::guard([ROLE_MAHASISWA]);

// Pilihan barang aktif beserta jenis fasilitas dan lokasinya.
$facilityItemModel = new FacilityItemModel();
$optionRows = $facilityItemModel->options();

$jenisList = [];
$lokasiList = [];
$barangOptions = [];

foreach ($optionRows as $row) {
    $jenis = (string) ($row['nama_fasilitas'] ?? '');
    $lokasi = (string) ($row['gedung'] ?? '')
        . ', Lantai ' . (string) ($row['lantai'] ?? '')
        . ', ' . (string) ($row['nama_ruangan'] ?? '');

    if ($jenis !== '' && !in_array($jenis, $jenisList, true)) {
        $jenisList[] = $jenis;
    }
    if (!in_array($lokasi, $lokasiList, true)) {
        $lokasiList[] = $lokasi;
    }

    $barangOptions[] = [
        'id'     => (int) ($row['id_barang'] ?? 0),
        'kode'   => (string) ($row['kode_barang'] ?? ''),
        'nama'   => (string) ($row['nama_label'] ?? ''),
        'jenis'  => $jenis,
        'lokasi' => $lokasi,
    ];
}

sort($lokasiList, SORT_STRING);

$pageTitle = 'Buat Laporan';
$activeMenu = 'buat-laporan';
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
    <div class="split">
      <form class="card gap-18-p-28" id="report-form" novalidate>
        <div class="field"><label for="f-jenis">Jenis Fasilitas</label><select class="select" id="f-jenis" name="jenis"><option value="">Pilih jenis fasilitas (mis. AC, Proyektor)</option><?php foreach ($jenisList as $jenis): ?><option value="<?= Helper::e($jenis) ?>"><?= Helper::e($jenis) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="f-lokasi">Lokasi Fasilitas</label><select class="select" id="f-lokasi" name="lokasi"><option value="">Terisi otomatis setelah memilih barang</option><?php foreach ($lokasiList as $lokasi): ?><option value="<?= Helper::e($lokasi) ?>"><?= Helper::e($lokasi) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="f-barang">Barang / Kode Inventaris</label><select class="select" id="f-barang" name="barang"><option value="">Pilih barang terdaftar (mis. AC-001)</option><?php foreach ($barangOptions as $barang): ?><option value="<?= Helper::e($barang['kode']) ?>" data-id="<?= $barang['id'] ?>" data-jenis="<?= Helper::e($barang['jenis']) ?>" data-nama="<?= Helper::e($barang['nama']) ?>" data-lokasi="<?= Helper::e($barang['lokasi']) ?>"><?= Helper::e($barang['kode']) ?> · <?= Helper::e($barang['nama']) ?></option><?php endforeach; ?></select></div>
        <div class="field"><label for="f-deskripsi">Deskripsi Kerusakan</label><textarea class="textarea" id="f-deskripsi" name="deskripsi" rows="5" placeholder="Jelaskan kondisi kerusakan secara jelas dan objektif..."></textarea></div>
        <div class="field"><span class="field-label">Foto Bukti Kerusakan</span>
            <label class="dropzone" tabindex="0"><span class="material-symbols-rounded" aria-hidden="true">cloud_upload</span><span class="t-body-strong">Unggah foto bukti kerusakan</span><span class="t-caption muted">Format JPG atau PNG, ukuran maksimal 5 MB</span><input type="file" accept="image/jpeg,image/png" multiple></label>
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
<script src="../../assets/js/pages/mahasiswa/buat-laporan.js"></script>
</body>
</html>
