<?php
class DashboardController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $limit = isset($_GET['limit']) ? max(1, min(50, (int) $_GET['limit'])) : 10;
            $this->success($this->service->getDashboardSummary($limit), 'Data dashboard berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data dashboard: ' . $e->getMessage(), 500);
        }
    }
}
