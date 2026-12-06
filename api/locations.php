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
    $onlyActive = !isset($_GET['active']) || (int)$_GET['active'] === 1;
    $search = isset($_GET['search']) ? trim($_GET['search']) : null;

    $model = new MasterDataModel();
    $locations = $model->allLocations($onlyActive, $search);

    echo json_encode(['success' => true, 'data' => $locations]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}