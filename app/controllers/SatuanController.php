<?php
class SatuanController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $this->success($this->service->getSatuanList(), 'Data satuan berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil data satuan: ' . $e->getMessage(), 500);
        }
    }
}
