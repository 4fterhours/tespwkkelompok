<?php
declare(strict_types=1);

require_once __DIR__ . '/../../app/core/Auth.php';
require_once __DIR__ . '/../../app/models/FacilityItemModel.php';
require_once __DIR__ . '/../../app/models/MasterDataModel.php';
require_once __DIR__ . '/../../app/models/UserModel.php';
require_once __DIR__ . '/../../app/controllers/AdminController.php';

$currentUser = Auth::guard(['Admin']);

$statusParam = $_GET['status'] ?? '';
$selectedStatus = is_string($statusParam) ? $statusParam : '';

if (!in_array($selectedStatus, ['', '0', '1'], true)) {
    $selectedStatus = '';
}

$filters = [
    'search'      => isset($_GET['search']) ? trim((string) $_GET['search']) : '',
    'id_kategori' => isset($_GET['kategori']) && $_GET['kategori'] !== '' ? (int) $_GET['kategori'] : 0,
    'kondisi'     => isset($_GET['kondisi']) ? (string) $_GET['kondisi'] : '',
];

$selectedCategory = $filters['id_kategori'] ?? 0;

if ($filters['id_kategori'] < 1) {
    unset($filters['id_kategori']);
}

if ($selectedStatus !== '') {
    $filters['status_aktif'] = (int) $selectedStatus;
}

$dataPage = AdminController::listItems($filters);

$pageTitle = 'Data Barang';
$activeMenu = 'data-barang';

$masterModel = new MasterDataModel();
$categoris = $masterModel->allCategories(true);

$kondisiList = KONDISI_LIST;
$statusList = [
    ''     => 'Semua',
    '1'    => 'Aktif',
    '0'    => 'Nonaktif',
];

$page = (int) $dataPage['page'];
$totalPages = $dataPage['total_pages'];
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= Helper::e($pageTitle) ?> | SIPERUSAK</title>
<meta name="description" content="Daftar semua barang fasilitas kampus untuk data pemantauan administrasi.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0&display=swap" rel="stylesheet">
<link rel="stylesheet" href="../../assets/css/style.css?v=<?= filemtime(__DIR__ . '/../../assets/css/style.css') ?>">
</head>
<body data-page="data-barang" data-base="../../">
<div class="app">
<?php require __DIR__ . '/../../app/views/layouts/sidebar.php'; ?>
<div class="main">
  <?php require __DIR__ . '/../../app/views/layouts/topbar.php'; ?>
  <main class="content">
    <div class="page-head">
      <div class="titles"><h1 class="t-display-m">Data Barang</h1><p class="secondary">Daftar semua barang fasilitas kampus untuk pemantauan administrasi.</p></div>
    </div>
    <section class="filter-card">
      <form method="GET" class="filter-grid">
        <div class="field field--search">
          <label for="search">Cari Barang</label>
          <svg viewBox="0 0 24 24" stroke="1.75" stroke-linecap="round" stroke-linejoin="round" width="18px" height="18px" xmlns="http://www.w3.org/2000/svg"><path d="M21 21l-4.35-4.35m.75-4.65a7 7 0 1 0-14 0 7 7 0 0 0 14 0Z" fill="none"/></svg>
          <input type="text" id="search" name="search" value="<?= Helper::e($filters['search']) ?>" placeholder="Kode, nama, gedung, ruangan..." maxlength="120" autocomplete="off">
        </div>
        <div class="field">
          <label for="kategori">Kategori</label>
          <div class="select-wrap">
            <select id="kategori" name="kategori">
              <option value="">Semua Kategori</option>
              <?php foreach ($categoris as $cat): ?>
              <option value="<?= (int) $cat['id_kategori'] ?>" <?= $selectedCategory == (int) $cat['id_kategori'] ? 'selected' : '' ?>><?= Helper::e($cat['nama_kategori']) ?></option>
              <?php endforeach; ?>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </div>
        </div>
        <div class="field">
          <label for="kondisi">Kondisi</label>
          <div class="select-wrap">
            <select id="kondisi" name="kondisi">
              <option value="">Semua Kondisi</option>
              <?php foreach ($kondisiList as $k): ?>
              <option value="<?= Helper::e($k) ?>" <?= ($filters['kondisi'] ?? '') == $k ? 'selected' : '' ?>><?= Helper::e($k) ?></option>
              <?php endforeach; ?>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </div>
        </div>
        <div class="field">
          <label for="status">Status</label>
          <div class="select-wrap">
            <select id="status" name="status">
              <?php foreach ($statusList as $val => $label): ?>
              <option value="<?= Helper::e($val) ?>" <?= (string) $selectedStatus == $val ? 'selected' : '' ?>><?= Helper::e($label) ?></option>
              <?php endforeach; ?>
            </select>
            <svg class="select-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </div>
        </div>
        <div class="filter-actions flex-between">
          <button type="submit" class="btn btn-primary">Terapkan Filter</button>
          <a href="?page=1" class="filter-btn" <?= ($filters['search'] === '' && $selectedCategory === 0 && $filters['kondisi'] === '' && $selectedStatus === '') ? 'data-disabled' : '' ?>>Reset</a>
        </div>
      </form>
      <div class="active-filters">
        <?php if ($filters['search'] !== '' || $selectedCategory !== 0 || $filters['kondisi'] !== '' || $selectedStatus !== ''): ?>
        <?php if ($filters['search'] !== ''): ?>
        <span class="filter-chip">Cari: <?= Helper::e($filters['search']) ?></span>
        <?php endif; ?>
        <?php if ($selectedCategory !== 0): ?>
        <?php foreach ($categoris as $cat): ?>
          <?php if ($selectedCategory == (int) $cat['id_kategori']): ?>
          <span class="filter-chip">Kategori: <?= Helper::e($cat['nama_kategori']) ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
        <?php endif; ?>
        <?php if ($filters['kondisi'] !== ''): ?>
        <span class="filter-chip">Kondisi: <?= Helper::e($filters['kondisi']) ?></span>
        <?php endif; ?>
        <?php if ($selectedStatus !== ''): ?>
        <span class="filter-chip">Status: <?= Helper::e($statusList[$selectedStatus] ?? '') ?></span>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </section>
    <section class="card flush">
      <div class="card-head">
        <h2 class="t-headline-sm">Daftar Barang</h2>
        <span class="t-label-md secondary"><?= number_format($dataPage['total'], 0, ',', '.') ?> data</span>
      </div>
      <div class="table-wrap">
        <table id="tbl-data-barang" class="min-w-960">
          <thead>
            <tr>
              <th scope="col">Kode Barang</th>
              <th scope="col">Nama Barang</th>
              <th scope="col">Kategori</th>
              <th scope="col">Jenis Fasilitas</th>
              <th scope="col">Kondisi</th>
              <th scope="col">Gedung / Ruangan</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($dataPage['items'] === []): ?>
            <tr class="empty-row" data-empty><td colspan="7">Belum ada data barang yang cocok.</td></tr>
            <?php else: ?>
            <?php foreach ($dataPage['items'] as $item):
              $isActive = (int) ($item['status_aktif'] ?? 1) === 1;
              $statusClass = $isActive ? 'aktif' : 'nonaktif';
              $statusText = $isActive ? 'Aktif' : 'Nonaktif';
            ?>
            <tr data-item>
              <td><?= Helper::e($item['kode_barang'] ?? '-') ?></td>
              <td><?= Helper::e($item['nama_label'] ?? '-') ?></td>
              <td><?= Helper::e($item['nama_kategori'] ?? '-') ?></td>
              <td><?= Helper::e($item['nama_fasilitas'] ?? '-') ?></td>
              <td><?= Helper::e($item['kondisi'] ?? '-') ?></td>
              <td>
                <?php if (!empty($item['gedung']) || !empty($item['nama_ruangan'])): ?>
                  <span class="row-text"><?= Helper::e($item['gedung'] ?? '-') ?></span>
                  <span class="row-text muted">/ <?= Helper::e($item['nama_ruangan'] ?? '-') ?></span>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td><span class="badge <?= Helper::e($statusClass) ?>"><?= Helper::e($statusText) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?php if ($totalPages > 1): ?>
      <div class="pager">
        <span class="t-caption muted">Halaman <?= $page ?> dari <?= $totalPages ?></span>
        <div class="pages">
          <?php
          $searchVal = $filters['search'] ?? '';
          $kategoriVal = $filters['id_kategori'] ?? 0;
          $kondisiVal = $filters['kondisi'] ?? '';
          $statusVal = $selectedStatus !== '' ? (string) $selectedStatus : null;

          $baseParams = [];
          if ($searchVal !== '') $baseParams['search'] = $searchVal;
          if ($kategoriVal > 0) $baseParams['kategori'] = $kategoriVal;
          if ($kondisiVal !== '') $baseParams['kondisi'] = $kondisiVal;
          if ($statusVal !== null) $baseParams['status'] = $statusVal;
          ?>
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="?page=<?= $i ?><?= $baseParams !== [] ? '&' . http_build_query($baseParams) : '' ?>" class="page-btn<?= $i == $page ? ' active' : '' ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
      </div>
      <?php endif; ?>
    </section>
  </main>
</div>
</div>
<?= Auth::userScript() ?>
<script src="../../assets/js/app.js"></script>
</body>
</html>