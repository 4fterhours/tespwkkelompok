<?php
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/FacilityItemModel.php';
require_once __DIR__ . '/../app/core/Auth.php';
require_once __DIR__ . '/../app/config/Constants.php';

header('Content-Type: application/json');

Auth::start();

if (!Auth::check()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if (!Auth::hasRole(ROLE_MAHASISWA)) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Forbidden']);
    exit;
}

try {
    $filters = [];
    if (isset($_GET['id_jenis']) && $_GET['id_jenis'] !== '') {
        $filters['id_jenis'] = (int)$_GET['id_jenis'];
    }
    if (isset($_GET['id_lokasi']) && $_GET['id_lokasi'] !== '') {
        $filters['id_lokasi'] = (int)$_GET['id_lokasi'];
    }
    if (isset($_GET['active']) && (int)$_GET['active'] === 1) {
        $filters['status_aktif'] = 1;
    }
    if (isset($_GET['search']) && trim($_GET['search']) !== '') {
        $filters['search'] = trim($_GET['search']);
    }

    $model = new FacilityItemModel();
    $items = $model->all($filters);

    echo json_encode(['success' => true, 'data' => $items]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}