<?php
class StokMenipisController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $model = new GudangModel($db);
        $this->service = new GudangService($model);
    }

    public function index() {
        try {
            $kategori = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : null;
            $status = isset($_GET['status']) ? trim((string) $_GET['status']) : null;
            $result = $this->service->getStokMenipis($kategori, $status);
            $this->success($result, 'Data stok menipis berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil stok menipis: ' . $e->getMessage(), 500);
        }
    }
}
