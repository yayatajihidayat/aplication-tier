<?php
class StokSaatIniController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $kategori = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : null;
            $status = isset($_GET['status']) ? trim((string) $_GET['status']) : null;
            $this->success($this->service->getStokSaatIni($kategori, $status), 'Data stok saat ini berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil stok saat ini: ' . $e->getMessage(), 500);
        }
    }

    public function create() {
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }
        try {
            $created = $this->service->createProduk($input);
            $this->success($created, 'Produk berhasil ditambahkan', 201);
        } catch (Exception $e) {
            $this->error('Gagal menambahkan produk: ' . $e->getMessage(), 500);
        }
    }

    public function update($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID tidak valid', 400);
        }
        $input = $this->getJsonInput();
        if (!$input) {
            $this->error('Data JSON tidak valid', 400);
        }
        try {
            $this->service->updateProduk((int) $id, $input);
            $this->success(null, 'Data stok produk berhasil diperbarui');
        } catch (Exception $e) {
            $this->error('Gagal memperbarui produk: ' . $e->getMessage(), 500);
        }
    }

    public function delete($id) {
        if (!$id || !is_numeric($id)) {
            $this->error('ID tidak valid', 400);
        }
        try {
            $this->service->deleteProduk((int) $id);
            $this->success(null, 'Data produk berhasil dihapus');
        } catch (Exception $e) {
            $this->error('Gagal menghapus produk: ' . $e->getMessage(), 500);
        }
    }
}
