<?php
class PemasokController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $this->success($this->service->getPemasokList(), 'Data pemasok berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data pemasok: ' . $e->getMessage(), 500);
        }
    }
}
