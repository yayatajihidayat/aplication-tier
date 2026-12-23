<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    require_once '../app/config/Config.php';
    require_once '../app/config/Database.php';
    require_once '../app/core/Model.php';
    require_once '../app/core/Controller.php';
    require_once '../app/models/GudangModel.php';
    require_once '../app/services/GudangService.php';
    require_once '../app/controllers/DashboardController.php';
    require_once '../app/controllers/KategoriProdukController.php';
    require_once '../app/controllers/SatuanController.php';
    require_once '../app/controllers/PemasokController.php';
    require_once '../app/controllers/StokSaatIniController.php';
    require_once '../app/controllers/LaporanStokController.php';
    require_once '../app/core/App.php';

    $app = new App();
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_PRETTY_PRINT);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_PRETTY_PRINT);
}
