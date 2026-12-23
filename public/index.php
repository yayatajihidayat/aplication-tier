<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);

header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

try {
    require_once __DIR__ . '/../app/config/Config.php';
    require_once __DIR__ . '/../app/config/Database.php';
    require_once __DIR__ . '/../app/core/Model.php';
    require_once __DIR__ . '/../app/core/Service.php';
    require_once __DIR__ . '/../app/core/Controller.php';

    // DAO Models
    require_once __DIR__ . '/../app/models/Kategori.php';
    require_once __DIR__ . '/../app/models/Satuan.php';
    require_once __DIR__ . '/../app/models/Pemasok.php';
    require_once __DIR__ . '/../app/models/Produk.php';
    require_once __DIR__ . '/../app/models/JenisBarangKeluar.php';
    require_once __DIR__ . '/../app/models/BarangKeluar.php';
    require_once __DIR__ . '/../app/models/Dashboard.php';

    // Business Logic Services
    require_once __DIR__ . '/../app/services/KategoriService.php';
    require_once __DIR__ . '/../app/services/SatuanService.php';
    require_once __DIR__ . '/../app/services/PemasokService.php';
    require_once __DIR__ . '/../app/services/ProdukService.php';
    require_once __DIR__ . '/../app/services/JenisKeluarService.php';
    require_once __DIR__ . '/../app/services/BarangKeluarService.php';
    require_once __DIR__ . '/../app/services/DashboardService.php';

    // REST Controllers
    require_once __DIR__ . '/../app/controllers/KategoriController.php';
    require_once __DIR__ . '/../app/controllers/SatuanController.php';
    require_once __DIR__ . '/../app/controllers/PemasokController.php';
    require_once __DIR__ . '/../app/controllers/ProdukController.php';
    require_once __DIR__ . '/../app/controllers/JenisKeluarController.php';
    require_once __DIR__ . '/../app/controllers/BarangKeluarController.php';
    require_once __DIR__ . '/../app/controllers/DashboardController.php';

    require_once __DIR__ . '/../app/core/App.php';

    new App();
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
