<?php
class KategoriProdukController extends Controller {
    private GudangService $service;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->service = new GudangService(new GudangModel($db));
    }

    public function index() {
        try {
            $this->success($this->service->getKategoriProduk(), 'Data kategori produk berhasil diambil');
        } catch (Exception $e) {
            $this->error('Gagal mengambil kategori produk: ' . $e->getMessage(), 500);
        }
    }
}
