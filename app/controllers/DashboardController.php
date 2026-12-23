<?php
class DashboardController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new DashboardService(new Dashboard($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getSummary(), 'Ringkasan dashboard berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data dashboard: ' . $e->getMessage(), 500);
        }
    }
}
