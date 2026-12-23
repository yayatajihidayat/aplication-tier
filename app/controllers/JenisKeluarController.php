<?php
class JenisKeluarController extends Controller {
    private $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new JenisKeluarService(new JenisBarangKeluar($db));
    }

    public function index(): void {
        try {
            $this->success($this->service->getAll(), 'Data jenis barang keluar berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil jenis barang keluar: ' . $e->getMessage(), 500);
        }
    }

    public function show(int $id): void {
        try {
            $result = $this->service->getById($id);
            if ($result) {
                $this->success($result, 'Data jenis barang keluar ditemukan');
            } else {
                $this->error('Data jenis barang keluar tidak ditemukan', 404);
            }
        } catch (Exception $e) {
            $this->error($e->getMessage(), 500);
        }
    }
}
