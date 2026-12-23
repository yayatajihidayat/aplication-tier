<?php
class LaporanStokController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $dari = isset($_GET['dari']) ? trim((string) $_GET['dari']) : null;
            $sampai = isset($_GET['sampai']) ? trim((string) $_GET['sampai']) : null;
            $this->success($this->service->getLaporanStok($dari, $sampai), 'Data laporan stok berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil laporan stok: ' . $e->getMessage(), 500);
        }
    }
}
