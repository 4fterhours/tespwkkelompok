<?php
require_once __DIR__ . '/../app/config/Database.php';
require_once __DIR__ . '/../app/models/MasterDataModel.php';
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
    $onlyActive = isset($_GET['active']) && (int)$_GET['active'] === 1;
    $idKategori = isset($_GET['id_kategori']) ? (int)$_GET['id_kategori'] : null;

    $model = new MasterDataModel();
    $types = $model->allFacilityTypes($idKategori, $onlyActive);

    echo json_encode(['success' => true, 'data' => $types]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}